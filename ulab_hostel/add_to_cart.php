<?php
require 'config/db.php';
require 'config/auth.php';
require_student_login();

$room_id = (int)($_GET['room_id'] ?? $_POST['room_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ?');
$stmt->execute([$room_id]);
$room = $stmt->fetch();

if (!$room) {
    flash('error', 'Room not found.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $duration   = max(1, (int)($_POST['duration_months'] ?? 1));
    $start_date = $_POST['start_date'] ?? date('Y-m-d');

    if (strtotime($start_date) < strtotime(date('Y-m-d'))) {
        flash('error', 'Start date cannot be in the past.');
        redirect('add_to_cart.php?room_id=' . $room_id);
    }

    $seatsLeft = $room['capacity'] - $room['seats_taken'];
    if ($room['status'] !== 'available' || $seatsLeft <= 0) {
        flash('error', 'This room is no longer available.');
        redirect('index.php');
    }

    $stmt = $pdo->prepare('INSERT INTO cart (student_id, room_id, duration_months, start_date) VALUES (?,?,?,?)');
    $stmt->execute([$_SESSION['student_id'], $room_id, $duration, $start_date]);

    flash('success', 'Room added to cart.');
    redirect('cart.php');
}

$pageTitle = 'Add to Cart';
require 'includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-1"><?php echo e($room['hostel_name']); ?> - Room <?php echo e($room['room_no']); ?></h4>
        <p class="text-muted mb-3"><?php echo e($room['room_type']); ?> · ৳<?php echo number_format($room['price_per_month'],2); ?>/month</p>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Move-in Date</label>
            <input type="date" name="start_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Duration (months)</label>
            <input type="number" name="duration_months" class="form-control" min="1" max="24" value="1" required>
          </div>
          <button class="btn btn-danger w-100" type="submit">Add to Cart</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
