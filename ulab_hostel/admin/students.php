<?php
require '../config/db.php';
require '../config/auth.php';
require_admin_login();

if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $stmt = $pdo->prepare('SELECT status FROM students WHERE id = ?');
    $stmt->execute([$id]);
    $s = $stmt->fetch();
    if ($s) {
        $new = $s['status'] === 'active' ? 'blocked' : 'active';
        $upd = $pdo->prepare('UPDATE students SET status = ? WHERE id = ?');
        $upd->execute([$new, $id]);
        flash('success', "Student status set to $new.");
    }
    redirect('students.php');
}

$search = trim($_GET['search'] ?? '');
$sql = 'SELECT * FROM students WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (full_name LIKE ? OR student_id_card LIKE ? OR email LIKE ?)';
    $params = ["%$search%", "%$search%", "%$search%"];
}
$sql .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$isAdmin = true;
$pageTitle = 'Students';
require '../includes/header.php';
?>
<h3 class="mb-4">Registered Students</h3>

<form class="mb-3" method="get">
  <input type="text" name="search" class="form-control" style="max-width:320px" placeholder="Search by name, ID, email..." value="<?php echo e($search); ?>">
</form>

<div class="table-responsive">
  <table class="table bg-white align-middle">
    <thead><tr><th>ID Card</th><th>Name</th><th>Email</th><th>Phone</th><th>Dept</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($students as $s): ?>
      <tr>
        <td><?php echo e($s['student_id_card']); ?></td>
        <td><?php echo e($s['full_name']); ?></td>
        <td><?php echo e($s['email']); ?></td>
        <td><?php echo e($s['phone']); ?></td>
        <td><?php echo e($s['department']); ?></td>
        <td><span class="badge <?php echo $s['status']==='active' ? 'bg-success' : 'bg-danger'; ?>"><?php echo ucfirst($s['status']); ?></span></td>
        <td><a href="students.php?toggle=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Change status for this student?')"><?php echo $s['status']==='active' ? 'Block' : 'Unblock'; ?></a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>
