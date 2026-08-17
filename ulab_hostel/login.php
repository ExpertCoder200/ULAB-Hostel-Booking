<?php
require 'config/db.php';
require 'config/auth.php';
if (is_student_logged_in()) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_card  = trim($_POST['student_id_card'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM students WHERE student_id_card = ?');
    $stmt->execute([$id_card]);
    $student = $stmt->fetch();

    if (!$student || !password_verify($password, $student['password'])) {
        flash('error', 'Invalid ID card number or password.');
    } elseif ($student['status'] === 'blocked') {
        flash('error', 'Your account has been blocked. Contact hostel administration.');
    } else {
        $_SESSION['student_id']   = $student['id'];
        $_SESSION['student_name'] = $student['full_name'];
        redirect('index.php');
    }
}

$pageTitle = 'Login';
require 'includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3">Student Login</h4>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">ULAB ID Card Number</label>
            <input type="text" name="student_id_card" class="form-control" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-danger w-100" type="submit">Login</button>
        </form>
        <p class="mt-3 mb-0">No account? <a href="register.php">Register here</a></p>
      </div>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
