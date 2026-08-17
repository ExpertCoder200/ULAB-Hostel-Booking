<?php
require '../config/db.php';
require '../config/auth.php';
require_admin_login();

$totalRooms      = $pdo->query('SELECT COUNT(*) c FROM rooms')->fetch()['c'];
$totalStudents   = $pdo->query('SELECT COUNT(*) c FROM students')->fetch()['c'];
$pendingBookings = $pdo->query("SELECT COUNT(*) c FROM bookings WHERE status='pending'")->fetch()['c'];
$approvedBookings= $pdo->query("SELECT COUNT(*) c FROM bookings WHERE status='approved'")->fetch()['c'];

$recent = $pdo->query('
    SELECT b.*, s.full_name, s.student_id_card, r.hostel_name, r.room_no
    FROM bookings b
    JOIN students s ON b.student_id = s.id
    JOIN rooms r ON b.room_id = r.id
    ORDER BY b.applied_at DESC
    LIMIT 8
')->fetchAll();

$isAdmin = true;
$pageTitle = 'Dashboard';
require '../includes/header.php';
?>
<h3 class="mb-4">Welcome, <?php echo e($_SESSION['admin_name']); ?></h3>

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card text-center shadow-sm"><div class="card-body">
      <h2><?php echo $totalRooms; ?></h2><small class="text-muted">Total Rooms</small>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card text-center shadow-sm"><div class="card-body">
      <h2><?php echo $totalStudents; ?></h2><small class="text-muted">Registered Students</small>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card text-center shadow-sm border-warning"><div class="card-body">
      <h2 class="text-warning"><?php echo $pendingBookings; ?></h2><small class="text-muted">Pending Requests</small>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card text-center shadow-sm border-success"><div class="card-body">
      <h2 class="text-success"><?php echo $approvedBookings; ?></h2><small class="text-muted">Approved Bookings</small>
    </div></div>
  </div>
</div>

<h5 class="mb-3">Recent Booking Requests</h5>
<div class="table-responsive">
  <table class="table bg-white align-middle">
    <thead><tr><th>Student</th><th>Room</th><th>Duration</th><th>Status</th><th>Applied</th></tr></thead>
    <tbody>
    <?php foreach ($recent as $r): ?>
      <tr>
        <td><?php echo e($r['full_name']); ?> (<?php echo e($r['student_id_card']); ?>)</td>
        <td><?php echo e($r['hostel_name']); ?> - <?php echo e($r['room_no']); ?></td>
        <td><?php echo (int)$r['duration_months']; ?> mo</td>
        <td><span class="badge bg-secondary"><?php echo ucfirst($r['status']); ?></span></td>
        <td class="small text-muted"><?php echo e($r['applied_at']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<a href="bookings.php" class="btn btn-danger">Manage All Bookings</a>
<?php require '../includes/footer.php'; ?>
