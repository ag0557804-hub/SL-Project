<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

$pageTitle = 'Courses';

$q = trim($_GET['q'] ?? '');
$dept = trim($_GET['department'] ?? '');

$sql = 'SELECT * FROM courses WHERE 1=1';
$params = [];

if ($q !== '') {
    $sql .= ' AND (course_name LIKE ? OR course_code LIKE ?)';
    $like = "%$q%";
    $params[] = $like; $params[] = $like;
}
if ($dept !== '') {
    $sql .= ' AND department = ?';
    $params[] = $dept;
}
$sql .= ' ORDER BY id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

$departments = $pdo->query('SELECT DISTINCT department FROM courses WHERE department IS NOT NULL AND department <> "" ORDER BY department')->fetchAll(PDO::FETCH_COLUMN);

require 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <form class="d-flex gap-2" method="GET">
    <input type="text" name="q" class="form-control" placeholder="Search by course name or code" value="<?= e($q) ?>">
    <select name="department" class="form-select" style="width:200px">
      <option value="">All Departments</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= e($d) ?>" <?= $dept === $d ? 'selected' : '' ?>><?= e($d) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Filter</button>
    <a href="courses.php" class="btn btn-outline-secondary">Reset</a>
  </form>
  <a href="course_form.php" class="btn btn-primary">+ Add Course</a>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-hover mb-0" id="dataTable">
      <thead>
        <tr><th>Code</th><th>Name</th><th>Department</th><th>Capacity</th><th>Deadline</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (!$courses): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">No courses found.</td></tr>
        <?php endif; ?>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td><?= e($c['course_code']) ?></td>
            <td><?= e($c['course_name']) ?></td>
            <td><?= e($c['department']) ?></td>
            <td><?= e($c['capacity']) ?></td>
            <td><?= $c['registration_deadline'] ? e(date('M d, Y', strtotime($c['registration_deadline']))) : '—' ?></td>
            <td>
              <a href="course_form.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="course_delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
