<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ULAB Hostel' : 'ULAB Hostel Booking'; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?php echo isset($isAdmin) && $isAdmin ? '../assets/css/style.css' : 'assets/css/style.css'; ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../index.php' : 'index.php'; ?>">🏠 ULAB Hostel Booking</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav1">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav1">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($isAdmin) && $isAdmin): ?>
            <?php if (is_admin_logged_in()): ?>
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="rooms.php">Manage Rooms</a></li>
                <li class="nav-item"><a class="nav-link" href="bookings.php">Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="students.php">Students</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            <?php endif; ?>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="index.php">Browse Rooms</a></li>
            <?php if (is_student_logged_in()): ?>
                <li class="nav-item"><a class="nav-link" href="cart.php">🛒 Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="my_bookings.php">My Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?php echo e($_SESSION['student_name'] ?? ''); ?>)</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link text-warning" href="admin/login.php">Admin</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
<?php
if ($msg = flash('success')) echo '<div class="alert alert-success">' . e($msg) . '</div>';
if ($msg = flash('error')) echo '<div class="alert alert-danger">' . e($msg) . '</div>';
?>
