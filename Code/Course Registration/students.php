<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

$pageTitle = 'Students';

$q = trim($_GET['q'] ?? '');
$dept = trim($_GET['department'] ?? '');

$sql = 'SELECT * FROM students WHERE 1=1';
$params = [];

if ($q !== '') {
    $sql .= ' AND (full_name LIKE ? OR student_code LIKE ? OR email LIKE ?)';
    $like = "%$q%";
    $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($dept !== '') {
    $sql .= ' AND department = ?';
    $params[] = $dept;
}
$sql .= ' ORDER BY id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$departments = $pdo->query('SELECT DISTINCT department FROM students WHERE department IS NOT NULL AND department <> "" ORDER BY department')->fetchAll(PDO::FETCH_COLUMN);

require 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <form class="d-flex gap-2" method="GET">
    <input type="text" name="q" class="form-control" placeholder="Search by name, code, or email" value="<?= e($q) ?>">
    <select name="department" class="form-select" style="width:200px">
      <option value="">All Departments</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= e($d) ?>" <?= $dept === $d ? 'selected' : '' ?>><?= e($d) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Filter</button>
    <a href="students.php" class="btn btn-outline-secondary">Reset</a>
  </form>
  <a href="student_form.php" class="btn btn-primary">+ Add Student</a>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-hover mb-0" id="dataTable">
      <thead>
        <tr><th>Code</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (!$students): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">No students found.</td></tr>
        <?php endif; ?>
        <?php foreach ($students as $s): ?>
          <tr>
            <td><?= e($s['student_code']) ?></td>
            <td><?= e($s['full_name']) ?></td>
            <td><?= e($s['email']) ?></td>
            <td><?= e($s['phone']) ?></td>
            <td><?= e($s['department']) ?></td>
            <td>
              <a href="student_form.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="student_delete.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
