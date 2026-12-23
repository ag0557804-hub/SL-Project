<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

$pageTitle = 'Registrations';

$q = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "SELECT r.*, s.full_name AS student_name, s.student_code, c.course_name, c.course_code
        FROM registrations r
        JOIN students s ON s.id = r.student_id
        JOIN courses c ON c.id = r.course_id
        WHERE 1=1";
$params = [];

if ($q !== '') {
    $sql .= ' AND (s.full_name LIKE ? OR s.student_code LIKE ? OR c.course_name LIKE ? OR c.course_code LIKE ?)';
    $like = "%$q%";
    array_push($params, $like, $like, $like, $like);
}
if ($status !== '') {
    $sql .= ' AND r.status = ?';
    $params[] = $status;
}
$sql .= ' ORDER BY r.registration_date DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registrations = $stmt->fetchAll();

require 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <form class="d-flex gap-2" method="GET">
    <input type="text" name="q" class="form-control" placeholder="Search student or course" value="<?= e($q) ?>">
    <select name="status" class="form-select" style="width:160px">
      <option value="">All Status</option>
      <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
      <option value="dropped" <?= $status === 'dropped' ? 'selected' : '' ?>>Dropped</option>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Filter</button>
    <a href="registrations.php" class="btn btn-outline-secondary">Reset</a>
  </form>
  <a href="registration_form.php" class="btn btn-primary">+ New Registration</a>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-hover mb-0" id="dataTable">
      <thead>
        <tr><th>Date</th><th>Student</th><th>Course</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (!$registrations): ?>
          <tr><td colspan="5" class="text-center text-muted py-3">No registrations found.</td></tr>
        <?php endif; ?>
        <?php foreach ($registrations as $r): ?>
          <tr>
            <td><?= e(date('M d, Y', strtotime($r['registration_date']))) ?></td>
            <td><?= e($r['student_name']) ?> (<?= e($r['student_code']) ?>)</td>
            <td><?= e($r['course_name']) ?> (<?= e($r['course_code']) ?>)</td>
            <td>
              <span class="badge bg-<?= $r['status'] === 'active' ? 'success' : 'secondary' ?>"><?= e(ucfirst($r['status'])) ?></span>
            </td>
            <td>
              <a href="registration_delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete">Remove</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
