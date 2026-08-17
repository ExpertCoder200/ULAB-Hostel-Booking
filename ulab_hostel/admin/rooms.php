<?php
require '../config/db.php';
require '../config/auth.php';
require_admin_login();

// Delete room
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM rooms WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    flash('success', 'Room deleted.');
    redirect('rooms.php');
}

$editRoom = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editRoom = $stmt->fetch();
}

// Add or update room
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id              = (int)($_POST['id'] ?? 0);
    $hostel_name     = trim($_POST['hostel_name'] ?? '');
    $room_no         = trim($_POST['room_no'] ?? '');
    $room_type       = $_POST['room_type'] ?? 'Single';
    $capacity        = max(1, (int)($_POST['capacity'] ?? 1));
    $price           = (float)($_POST['price_per_month'] ?? 0);
    $description     = trim($_POST['description'] ?? '');
    $status          = $_POST['status'] ?? 'available';

    if (!$hostel_name || !$room_no || $price <= 0) {
        flash('error', 'Please fill all required fields correctly.');
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE rooms SET hostel_name=?, room_no=?, room_type=?, capacity=?, price_per_month=?, description=?, status=? WHERE id=?');
            $stmt->execute([$hostel_name, $room_no, $room_type, $capacity, $price, $description, $status, $id]);
            flash('success', 'Room updated.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO rooms (hostel_name, room_no, room_type, capacity, price_per_month, description, status) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([$hostel_name, $room_no, $room_type, $capacity, $price, $description, $status]);
            flash('success', 'Room added.');
        }
        redirect('rooms.php');
    }
}

$rooms = $pdo->query('SELECT * FROM rooms ORDER BY hostel_name, room_no')->fetchAll();

$isAdmin = true;
$pageTitle = 'Manage Rooms';
require '../includes/header.php';
?>
<h3 class="mb-4">Manage Rooms</h3>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h5><?php echo $editRoom ? 'Edit Room' : 'Add New Room'; ?></h5>
    <form method="post" class="row g-3">
      <input type="hidden" name="id" value="<?php echo $editRoom['id'] ?? ''; ?>">
      <div class="col-md-4">
        <label class="form-label">Hostel Name</label>
        <input type="text" name="hostel_name" class="form-control" required value="<?php echo e($editRoom['hostel_name'] ?? ''); ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Room No</label>
        <input type="text" name="room_no" class="form-control" required value="<?php echo e($editRoom['room_no'] ?? ''); ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Type</label>
        <select name="room_type" class="form-select">
          <?php foreach (['Single','Double','Triple','Dormitory'] as $t): ?>
            <option value="<?php echo $t; ?>" <?php echo (($editRoom['room_type'] ?? '') === $t) ? 'selected' : ''; ?>><?php echo $t; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Capacity</label>
        <input type="number" name="capacity" class="form-control" min="1" required value="<?php echo e($editRoom['capacity'] ?? 1); ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Price/Month</label>
        <input type="number" step="0.01" name="price_per_month" class="form-control" required value="<?php echo e($editRoom['price_per_month'] ?? ''); ?>">
      </div>
      <div class="col-md-8">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control" value="<?php echo e($editRoom['description'] ?? ''); ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <?php foreach (['available','full','maintenance'] as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo (($editRoom['status'] ?? 'available') === $s) ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-danger w-100"><?php echo $editRoom ? 'Update' : 'Add Room'; ?></button>
      </div>
    </form>
  </div>
</div>

<div class="table-responsive">
  <table class="table bg-white align-middle">
    <thead><tr><th>Hostel</th><th>Room</th><th>Type</th><th>Seats</th><th>Price</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rooms as $r): ?>
      <tr>
        <td><?php echo e($r['hostel_name']); ?></td>
        <td><?php echo e($r['room_no']); ?></td>
        <td><?php echo e($r['room_type']); ?></td>
        <td><?php echo (int)$r['seats_taken']; ?> / <?php echo (int)$r['capacity']; ?></td>
        <td>৳<?php echo number_format($r['price_per_month'],2); ?></td>
        <td><span class="badge bg-secondary"><?php echo ucfirst($r['status']); ?></span></td>
        <td>
          <a href="rooms.php?edit=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <a href="rooms.php?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this room?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>
