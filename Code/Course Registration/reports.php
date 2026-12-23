<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

$pageTitle = 'Enrollment Report';

$courseId = $_GET['course_id'] ?? '';
$department = $_GET['department'] ?? '';

$sql = "SELECT r.registration_date, s.student_code, s.full_name AS student_name, s.department AS student_department,
               c.course_code, c.course_name
        FROM registrations r
        JOIN students s ON s.id = r.student_id
        JOIN courses c ON c.id = r.course_id
        WHERE r.status = 'active'";
$params = [];

if ($courseId !== '') {
    $sql .= ' AND c.id = ?';
    $params[] = $courseId;
}
if ($department !== '') {
    $sql .= ' AND s.department = ?';
    $params[] = $department;
}
$sql .= ' ORDER BY c.course_name, s.full_name';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$courses = $pdo->query('SELECT id, course_code, course_name FROM courses ORDER BY course_name')->fetchAll();
$departments = $pdo->query('SELECT DISTINCT department FROM students WHERE department IS NOT NULL AND department <> "" ORDER BY department')->fetchAll(PDO::FETCH_COLUMN);

$summarySql = "SELECT c.course_name, c.course_code, COUNT(r.id) AS total
               FROM courses c
               LEFT JOIN registrations r ON r.course_id = c.id AND r.status = 'active'
               " . ($department !== '' ? "LEFT JOIN students s ON s.id = r.student_id AND s.department = ?" : "") . "
               GROUP BY c.id ORDER BY c.course_name";
$summaryStmt = $pdo->prepare($summarySql);
$summaryStmt->execute($department !== '' ? [$department] : []);
$summary = $summaryStmt->fetchAll();

require 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
  <form class="d-flex gap-2" method="GET">
    <select name="course_id" class="form-select" style="width:220px">
      <option value="">All Courses</option>
      <?php foreach ($courses as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $courseId == $c['id'] ? 'selected' : '' ?>><?= e($c['course_name']) ?> (<?= e($c['course_code']) ?>)</option>
      <?php endforeach; ?>
    </select>
    <select name="department" class="form-select" style="width:200px">
      <option value="">All Departments</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= e($d) ?>" <?= $department === $d ? 'selected' : '' ?>><?= e($d) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Filter</button>
    <a href="reports.php" class="btn btn-outline-secondary">Reset</a>
  </form>
  <button onclick="window.print()" class="btn btn-primary">🖶 Print / Preview</button>
</div>

<div class="mb-4">
  <h4 class="mb-0">Course Enrollment Report</h4>
  <p class="text-muted">Generated on <?= date('F d, Y') ?></p>
</div>

<div class="card mb-4">
  <div class="card-header bg-white"><strong>Summary — Enrollment Count by Course</strong></div>
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th>Course Code</th><th>Course Name</th><th>Total Enrolled</th></tr></thead>
      <tbody>
        <?php foreach ($summary as $s): ?>
          <tr>
            <td><?= e($s['course_code']) ?></td>
            <td><?= e($s['course_name']) ?></td>
            <td><?= e($s['total']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white"><strong>Detailed Enrollment List</strong></div>
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead>
        <tr><th>Reg. Date</th><th>Student Code</th><th>Student Name</th><th>Department</th><th>Course</th></tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="text-center text-muted py-3">No enrollment records match the selected filters.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= e(date('M d, Y', strtotime($r['registration_date']))) ?></td>
            <td><?= e($r['student_code']) ?></td>
            <td><?= e($r['student_name']) ?></td>
            <td><?= e($r['student_department']) ?></td>
            <td><?= e($r['course_name']) ?> (<?= e($r['course_code']) ?>)</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
