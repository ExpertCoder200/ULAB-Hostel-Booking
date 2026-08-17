<?php
require 'config/db.php';
require 'config/auth.php';
require_student_login();

// Remove item
if (isset($_GET['remove'])) {
    $stmt = $pdo->prepare('DELETE FROM cart WHERE id = ? AND student_id = ?');
    $stmt->execute([(int)$_GET['remove'], $_SESSION['student_id']]);
    flash('success', 'Item removed from cart.');
    redirect('cart.php');
}

$stmt = $pdo->prepare('
    SELECT c.*, r.hostel_name, r.room_no, r.room_type, r.price_per_month, r.capacity, r.seats_taken, r.status
    FROM cart c JOIN rooms r ON c.room_id = r.id
    WHERE c.student_id = ?
    ORDER BY c.added_at DESC
');
$stmt->execute([$_SESSION['student_id']]);
$items = $stmt->fetchAll();

$total = 0;
foreach ($items as $it) {
    $total += $it['price_per_month'] * $it['duration_months'];
}

$pageTitle = 'My Cart';
require 'includes/header.php';
?>
<h3 class="mb-4">🛒 My Cart</h3>

<?php if (!$items): ?>
  <p class="text-muted">Your cart is empty. <a href="index.php">Browse rooms</a></p>
<?php else: ?>
  <div class="table-responsive">
    <table class="table align-middle bg-white">
      <thead>
        <tr>
          <th>Hostel / Room</th>
          <th>Type</th>
          <th>Move-in</th>
          <th>Duration</th>
          <th>Price/mo</th>
          <th>Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?php echo e($it['hostel_name']); ?> - <?php echo e($it['room_no']); ?></td>
          <td><?php echo e($it['room_type']); ?></td>
          <td><?php echo e($it['start_date']); ?></td>
          <td><?php echo (int)$it['duration_months']; ?> mo</td>
          <td>৳<?php echo number_format($it['price_per_month'],2); ?></td>
          <td>৳<?php echo number_format($it['price_per_month'] * $it['duration_months'],2); ?></td>
          <td><a href="cart.php?remove=<?php echo $it['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this item?')">Remove</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="d-flex justify-content-between align-items-center mt-4">
    <h5>Total: ৳<?php echo number_format($total, 2); ?></h5>
    <a href="checkout.php" class="btn btn-danger btn-lg">Proceed to Checkout</a>
  </div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
