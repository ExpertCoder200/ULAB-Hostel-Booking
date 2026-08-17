<?php
require 'config/db.php';
require 'config/auth.php';
require_student_login();

// Cancel a pending booking
if (isset($_GET['cancel'])) {
    $stmt = $pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id = ? AND student_id = ? AND status = 'pending'");
    $stmt->execute([(int)$_GET['cancel'], $_SESSION['student_id']]);
    flash('success', 'Booking request cancelled.');
    redirect('my_bookings.php');
}

$stmt = $pdo->prepare('
    SELECT b.*, r.hostel_name, r.room_no, r.room_type
    FROM bookings b JOIN rooms r ON b.room_id = r.id
    WHERE b.student_id = ?
    ORDER BY b.applied_at DESC
');
$stmt->execute([$_SESSION['student_id']]);
$bookings = $stmt->fetchAll();

$pageTitle = 'My Bookings';
require 'includes/header.php';

$statusBadge = [
    'pending'   => 'bg-warning text-dark',
    'approved'  => 'bg-success',
    'rejected'  => 'bg-danger',
    'cancelled' => 'bg-secondary',
];
?>
<h3 class="mb-4">My Bookings</h3>
<?php if (!$bookings): ?>
  <p class="text-muted">You have no booking requests yet. <a href="index.php">Browse rooms</a></p>
<?php else: ?>
  <div class="table-responsive">
    <table class="table bg-white align-middle">
      <thead>
        <tr>
          <th>Hostel / Room</th>
          <th>Duration</th>
          <th>Dates</th>
          <th>Total</th>
          <th>Status</th>
          <th>Admin Note</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($bookings as $b): ?>
        <tr>
          <td><?php echo e($b['hostel_name']); ?> - <?php echo e($b['room_no']); ?> (<?php echo e($b['room_type']); ?>)</td>
          <td><?php echo (int)$b['duration_months']; ?> mo</td>
          <td><?php echo e($b['start_date']); ?> → <?php echo e($b['end_date']); ?></td>
          <td>৳<?php echo number_format($b['total_amount'], 2); ?></td>
          <td><span class="badge <?php echo $statusBadge[$b['status']]; ?>"><?php echo ucfirst($b['status']); ?></span></td>
          <td class="small text-muted"><?php echo e($b['admin_note']); ?></td>
          <td>
            <?php if ($b['status'] === 'pending'): ?>
              <a href="my_bookings.php?cancel=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Cancel this request?')">Cancel</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
