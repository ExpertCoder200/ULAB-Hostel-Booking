<?php
require '../config/db.php';
require '../config/auth.php';
require_admin_login();

// Handle approve / reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['booking_id'])) {
    $bookingId = (int)$_POST['booking_id'];
    $action    = $_POST['action'];
    $note      = trim($_POST['admin_note'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ?');
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();

    if (!$booking || $booking['status'] !== 'pending') {
        flash('error', 'This booking request has already been processed.');
        redirect('bookings.php');
    }

    $pdo->beginTransaction();
    try {
        if ($action === 'approve') {
            $roomStmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ? FOR UPDATE');
            $roomStmt->execute([$booking['room_id']]);
            $room = $roomStmt->fetch();

            if (!$room || ($room['capacity'] - $room['seats_taken']) <= 0) {
                throw new Exception('Room has no seats left. Cannot approve.');
            }

            $newSeats = $room['seats_taken'] + 1;
            $newStatus = $newSeats >= $room['capacity'] ? 'full' : 'available';
            $upd = $pdo->prepare('UPDATE rooms SET seats_taken = ?, status = ? WHERE id = ?');
            $upd->execute([$newSeats, $newStatus, $room['id']]);

            $updB = $pdo->prepare("UPDATE bookings SET status='approved', admin_note=?, decision_at=NOW() WHERE id=?");
            $updB->execute([$note, $bookingId]);

            flash('success', 'Booking approved.');
        } elseif ($action === 'reject') {
            $updB = $pdo->prepare("UPDATE bookings SET status='rejected', admin_note=?, decision_at=NOW() WHERE id=?");
            $updB->execute([$note, $bookingId]);
            flash('success', 'Booking rejected.');
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        flash('error', $e->getMessage());
    }
    redirect('bookings.php');
}

$filter = $_GET['status'] ?? 'pending';
$allowed = ['pending','approved','rejected','cancelled','all'];
if (!in_array($filter, $allowed)) $filter = 'pending';

$sql = '
    SELECT b.*, s.full_name, s.student_id_card, s.phone, r.hostel_name, r.room_no, r.room_type
    FROM bookings b
    JOIN students s ON b.student_id = s.id
    JOIN rooms r ON b.room_id = r.id
';
$params = [];
if ($filter !== 'all') {
    $sql .= ' WHERE b.status = ?';
    $params[] = $filter;
}
$sql .= ' ORDER BY b.applied_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

$isAdmin = true;
$pageTitle = 'Manage Bookings';
require '../includes/header.php';
?>
<h3 class="mb-4">Booking Requests</h3>

<ul class="nav nav-pills mb-4">
  <?php foreach (['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected','cancelled'=>'Cancelled','all'=>'All'] as $key=>$label): ?>
    <li class="nav-item">
      <a class="nav-link <?php echo $filter === $key ? 'active bg-danger' : ''; ?>" href="bookings.php?status=<?php echo $key; ?>"><?php echo $label; ?></a>
    </li>
  <?php endforeach; ?>
</ul>

<?php if (!$bookings): ?>
  <p class="text-muted">No bookings found.</p>
<?php endif; ?>

<?php foreach ($bookings as $b): ?>
  <div class="card mb-3 shadow-sm">
    <div class="card-body">
      <div class="row">
        <div class="col-md-8">
          <h5 class="mb-1"><?php echo e($b['full_name']); ?> <small class="text-muted">(ID: <?php echo e($b['student_id_card']); ?>, Ph: <?php echo e($b['phone']); ?>)</small></h5>
          <p class="mb-1"><?php echo e($b['hostel_name']); ?> - Room <?php echo e($b['room_no']); ?> (<?php echo e($b['room_type']); ?>)</p>
          <p class="mb-1 small text-muted">
            <?php echo (int)$b['duration_months']; ?> months · <?php echo e($b['start_date']); ?> → <?php echo e($b['end_date']); ?>
            · Total ৳<?php echo number_format($b['total_amount'], 2); ?>
          </p>
          <span class="badge bg-secondary"><?php echo ucfirst($b['status']); ?></span>
          <?php if ($b['admin_note']): ?><span class="ms-2 small text-muted">Note: <?php echo e($b['admin_note']); ?></span><?php endif; ?>
        </div>
        <?php if ($b['status'] === 'pending'): ?>
        <div class="col-md-4">
          <form method="post" class="d-flex flex-column gap-2">
            <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
            <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="Optional note...">
            <div class="d-flex gap-2">
              <button type="submit" name="action" value="approve" class="btn btn-success btn-sm w-50">Approve</button>
              <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm w-50">Reject</button>
            </div>
          </form>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?php require '../includes/footer.php'; ?>
