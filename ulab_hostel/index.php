<?php
require 'config/db.php';
require 'config/auth.php';

$search = trim($_GET['search'] ?? '');
$type   = trim($_GET['type'] ?? '');

$sql = "SELECT * FROM rooms WHERE 1=1";
$params = [];
if ($search !== '') {
    $sql .= " AND (hostel_name LIKE ? OR room_no LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($type !== '') {
    $sql .= " AND room_type = ?";
    $params[] = $type;
}
$sql .= " ORDER BY hostel_name, room_no";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rooms = $stmt->fetchAll();

$pageTitle = 'Browse Rooms';
require 'includes/header.php';
?>
<h3 class="mb-4">Available Hostel Rooms</h3>

<form class="row g-2 mb-4" method="get">
  <div class="col-md-6">
    <input type="text" name="search" class="form-control" placeholder="Search hostel or room no..." value="<?php echo e($search); ?>">
  </div>
  <div class="col-md-4">
    <select name="type" class="form-select">
      <option value="">All Room Types</option>
      <?php foreach (['Single','Double','Triple','Dormitory'] as $t): ?>
        <option value="<?php echo $t; ?>" <?php echo $type === $t ? 'selected' : ''; ?>><?php echo $t; ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-danger w-100" type="submit">Filter</button>
  </div>
</form>

<div class="row g-4">
<?php if (!$rooms): ?>
  <p class="text-muted">No rooms found.</p>
<?php endif; ?>
<?php foreach ($rooms as $room): ?>
  <?php
    $seatsLeft = $room['capacity'] - $room['seats_taken'];
    $badgeClass = $room['status'] === 'available' ? 'badge-available' : ($room['status'] === 'full' ? 'badge-full' : 'badge-maintenance');
  ?>
  <div class="col-md-4">
    <div class="card room-card h-100 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <h5 class="card-title mb-1"><?php echo e($room['hostel_name']); ?></h5>
          <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($room['status']); ?></span>
        </div>
        <p class="text-muted mb-2">Room <?php echo e($room['room_no']); ?> · <?php echo e($room['room_type']); ?></p>
        <p class="mb-1"><strong>৳<?php echo number_format($room['price_per_month'], 2); ?></strong> / month</p>
        <p class="mb-2 small text-muted">Seats left: <?php echo max($seatsLeft, 0); ?> / <?php echo $room['capacity']; ?></p>
        <p class="card-text small"><?php echo e($room['description']); ?></p>
      </div>
      <div class="card-footer bg-white border-0 pb-3">
        <?php if ($room['status'] === 'available' && $seatsLeft > 0): ?>
          <?php if (is_student_logged_in()): ?>
            <a href="add_to_cart.php?room_id=<?php echo $room['id']; ?>" class="btn btn-danger w-100">Add to Cart</a>
          <?php else: ?>
            <a href="login.php" class="btn btn-outline-danger w-100">Login to Book</a>
          <?php endif; ?>
        <?php else: ?>
          <button class="btn btn-secondary w-100" disabled>Not Available</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>
