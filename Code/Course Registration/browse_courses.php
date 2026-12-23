<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';

if ($currentUserRole !== 'student') { redirect('dashboard.php'); }

$pageTitle = 'Browse Courses';

$stmt = $pdo->prepare('SELECT id FROM students WHERE user_id = ?');
$stmt->execute([$currentUserId]);
$student = $stmt->fetch();
if (!$student) { flash('danger', 'No student profile linked to this account. Contact an administrator.'); redirect('dashboard.php'); }
$studentId = $student['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $courseId = $_POST['course_id'];

    $stmt = $pdo->prepare("SELECT id FROM registrations WHERE student_id = ? AND course_id = ? AND status = 'active'");
    $stmt->execute([$studentId, $courseId]);
    if ($stmt->fetch()) {
        flash('danger', 'You are already registered for this course.');
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) c FROM registrations WHERE student_id = ? AND status = 'active'");
        $stmt->execute([$studentId]);
        $activeCount = $stmt->fetch()['c'];

        if ($activeCount > 0) {
            flash('danger', 'You can only register for one course at a time. Drop your current course first to register for another.');
            redirect('browse_courses.php');
        }

        $stmt = $pdo->prepare('SELECT capacity, registration_deadline FROM courses WHERE id = ?');
        $stmt->execute([$courseId]);
        $course = $stmt->fetch();

        if ($course && $course['registration_deadline'] !== null && $course['registration_deadline'] < date('Y-m-d')) {
            flash('danger', 'The registration deadline for this course has passed.');
            redirect('browse_courses.php');
        }

        $stmt = $pdo->prepare("SELECT COUNT(*) c FROM registrations WHERE course_id = ? AND status = 'active'");
        $stmt->execute([$courseId]);
        $enrolled = $stmt->fetch()['c'];

        if ($course && $enrolled >= $course['capacity']) {
            flash('danger', 'This course has reached its enrollment capacity.');
        } else {
            $stmt = $pdo->prepare("INSERT INTO registrations (student_id, course_id, registration_date, status) VALUES (?, ?, NOW(), 'active')");
            $stmt->execute([$studentId, $courseId]);
            flash('success', 'You have been registered for the course.');
        }
    }
    redirect('browse_courses.php');
}

$q = trim($_GET['q'] ?? '');
$dept = trim($_GET['department'] ?? '');

$stmt = $pdo->prepare("SELECT COUNT(*) c FROM registrations WHERE student_id = ? AND status = 'active'");
$stmt->execute([$studentId]);
$hasActiveRegistration = $stmt->fetch()['c'] > 0;

$sql = "SELECT c.*,
        (SELECT COUNT(*) FROM registrations r WHERE r.course_id = c.id AND r.status = 'active') AS enrolled,
        (SELECT COUNT(*) FROM registrations r WHERE r.course_id = c.id AND r.student_id = ? AND r.status = 'active') AS already_registered
        FROM courses c WHERE 1=1";$params = [$studentId];

if ($q !== '') {
    $sql .= ' AND (c.course_name LIKE ? OR c.course_code LIKE ?)';
    $like = "%$q%";
    $params[] = $like; $params[] = $like;
}
if ($dept !== '') {
    $sql .= ' AND c.department = ?';
    $params[] = $dept;
}
$sql .= ' ORDER BY c.course_name';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

$departments = $pdo->query('SELECT DISTINCT department FROM courses WHERE department IS NOT NULL AND department <> "" ORDER BY department')->fetchAll(PDO::FETCH_COLUMN);

require 'includes/header.php';
?>

<form class="d-flex gap-2 mb-3" method="GET">
  <input type="text" name="q" class="form-control" placeholder="Search by course name or code" value="<?= e($q) ?>">
  <select name="department" class="form-select" style="width:200px">
    <option value="">All Departments</option>
    <?php foreach ($departments as $d): ?>
      <option value="<?= e($d) ?>" <?= $dept === $d ? 'selected' : '' ?>><?= e($d) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-outline-secondary" type="submit">Filter</button>
  <a href="browse_courses.php" class="btn btn-outline-secondary">Reset</a>
</form>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-hover mb-0" id="dataTable">
      <thead>
        <tr><th>Code</th><th>Name</th><th>Department</th><th>Seats</th><th>Deadline</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php if (!$courses): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">No courses found.</td></tr>
        <?php endif; ?>
        <?php foreach ($courses as $c): ?>
          <?php $deadlinePassed = $c['registration_deadline'] !== null && $c['registration_deadline'] < date('Y-m-d'); ?>
          <tr>
            <td><?= e($c['course_code']) ?></td>
            <td><?= e($c['course_name']) ?></td>
            <td><?= e($c['department']) ?></td>
            <td><?= e($c['enrolled']) ?> / <?= e($c['capacity']) ?></td>
            <td><?= $c['registration_deadline'] ? e(date('M d, Y', strtotime($c['registration_deadline']))) : '—' ?></td>
            <td>
              <?php if ($c['already_registered']): ?>
                <span class="badge bg-success">Registered</span>
              <?php elseif ($hasActiveRegistration): ?>
                <span class="badge bg-secondary" title="Drop your current course to register for another">Limit reached</span>
              <?php elseif ($deadlinePassed): ?>
                <span class="badge bg-danger">Deadline passed</span>
              <?php elseif ($c['enrolled'] >= $c['capacity']): ?>
                <span class="badge bg-secondary">Full</span>
              <?php else: ?>
                <form method="POST" class="d-inline">
                  <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-primary">Register</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
