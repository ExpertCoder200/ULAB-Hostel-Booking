<?php
require 'config/db.php';
require 'config/auth.php';
require_student_login();

$stmt = $pdo->prepare('
    SELECT c.*, r.hostel_name, r.room_no, r.room_type, r.price_per_month, r.capacity, r.seats_taken, r.status
    FROM cart c JOIN rooms r ON c.room_id = r.id
    WHERE c.student_id = ?
');
$stmt->execute([$_SESSION['student_id']]);
$items = $stmt->fetchAll();

if (!$items) {
    flash('error', 'Your cart is empty.');
    redirect('cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    try {
        foreach ($items as $it) {
            // Re-check availability at time of checkout
            $roomStmt = $pdo->prepare('SELECT capacity, seats_taken, status FROM rooms WHERE id = ? FOR UPDATE');
            $roomStmt->execute([$it['room_id']]);
            $room = $roomStmt->fetch();

            if (!$room || $room['status'] !== 'available' || ($room['capacity'] - $room['seats_taken']) <= 0) {
                throw new Exception("Room {$it['room_no']} at {$it['hostel_name']} is no longer available.");
            }

            $start = new DateTime($it['start_date']);
            $end = (clone $start)->modify('+' . (int)$it['duration_months'] . ' months');
            $total = $it['price_per_month'] * $it['duration_months'];

            $insert = $pdo->prepare('
                INSERT INTO bookings (student_id, room_id, duration_months, start_date, end_date, total_amount, status)
                VALUES (?,?,?,?,?,?,"pending")
            ');
            $insert->execute([
                $_SESSION['student_id'],
                $it['room_id'],
                $it['duration_months'],
                $it['start_date'],
                $end->format('Y-m-d'),
                $total
            ]);
        }

        // clear cart
        $del = $pdo->prepare('DELETE FROM cart WHERE student_id = ?');
        $del->execute([$_SESSION['student_id']]);

        $pdo->commit();
        flash('success', 'Booking request(s) submitted! Awaiting admin approval.');
        redirect('my_bookings.php');
    } catch (Exception $e) {
        $pdo->rollBack();
        flash('error', $e->getMessage());
        redirect('cart.php');
    }
}

$total = 0;
foreach ($items as $it) $total += $it['price_per_month'] * $it['duration_months'];

$pageTitle = 'Checkout';
require 'includes/header.php';
?>
<h3 class="mb-4">Confirm Booking Request</h3>
<div class="card shadow-sm">
  <div class="card-body">
    <ul class="list-group list-group-flush mb-3">
      <?php foreach ($items as $it): ?>
        <li class="list-group-item d-flex justify-content-between">
          <span><?php echo e($it['hostel_name']); ?> - Room <?php echo e($it['room_no']); ?> (<?php echo (int)$it['duration_months']; ?> mo from <?php echo e($it['start_date']); ?>)</span>
          <strong>৳<?php echo number_format($it['price_per_month'] * $it['duration_months'], 2); ?></strong>
        </li>
      <?php endforeach; ?>
    </ul>
    <h5 class="text-end">Total: ৳<?php echo number_format($total, 2); ?></h5>
    <p class="text-muted small">Note: This submits a booking request. Your seat is only confirmed once the hostel admin approves it.</p>
    <form method="post">
      <button type="submit" class="btn btn-danger w-100 btn-lg">Submit Booking Request</button>
    </form>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
