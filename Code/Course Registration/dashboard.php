<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';

$pageTitle = ($currentUserRole === 'admin') ? 'Dashboard' : 'Home';

if ($currentUserRole === 'admin') {
    $studentCount = $pdo->query('SELECT COUNT(*) c FROM students')->fetch()['c'];
    $courseCount = $pdo->query('SELECT COUNT(*) c FROM courses')->fetch()['c'];
    $activeRegCount = $pdo->query("SELECT COUNT(*) c FROM registrations WHERE status='active'")->fetch()['c'];

    $recentRegs = $pdo->query("
        SELECT r.registration_date, s.full_name AS student_name, c.course_name
        FROM registrations r
        JOIN students s ON s.id = r.student_id
        JOIN courses c ON c.id = r.course_id
        ORDER BY r.registration_date DESC
        LIMIT 8
    ")->fetchAll();

    require 'includes/header.php';
    ?>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card card-stat p-3">
          <div class="text-muted">Total Students</div>
          <div class="stat-value text-primary"><?= $studentCount ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card card-stat p-3">
          <div class="text-muted">Total Courses</div>
          <div class="stat-value text-success"><?= $courseCount ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card card-stat p-3">
          <div class="text-muted">Active Registrations</div>
          <div class="stat-value text-warning"><?= $activeRegCount ?></div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header bg-white"><strong>Recent Registrations</strong></div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th>Date</th><th>Student</th><th>Course</th></tr></thead>
          <tbody>
            <?php if (!$recentRegs): ?>
              <tr><td colspan="3" class="text-center text-muted py-3">No registrations yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($recentRegs as $r): ?>
              <tr>
                <td><?= e(date('M d, Y', strtotime($r['registration_date']))) ?></td>
                <td><?= e($r['student_name']) ?></td>
                <td><?= e($r['course_name']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php
} else {
    // Student dashboard
    $stmt = $pdo->prepare('SELECT id FROM students WHERE user_id = ?');
    $stmt->execute([$currentUserId]);
    $student = $stmt->fetch();

    $myActiveCount = 0;
    $myRegs = [];
    if ($student) {
        $stmt = $pdo->prepare("SELECT COUNT(*) c FROM registrations WHERE student_id = ? AND status = 'active'");
        $stmt->execute([$student['id']]);
        $myActiveCount = $stmt->fetch()['c'];

        $stmt = $pdo->prepare("SELECT r.registration_date, c.course_name, c.course_code
                FROM registrations r JOIN courses c ON c.id = r.course_id
                WHERE r.student_id = ? AND r.status = 'active' ORDER BY r.registration_date DESC LIMIT 8");
        $stmt->execute([$student['id']]);
        $myRegs = $stmt->fetchAll();
    }
    $totalCourses = $pdo->query('SELECT COUNT(*) c FROM courses')->fetch()['c'];

    require 'includes/header.php';
    ?>

    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="card card-stat p-3">
          <div class="text-muted">My Active Registrations</div>
          <div class="stat-value text-primary"><?= $myActiveCount ?></div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card card-stat p-3">
          <div class="text-muted">Courses Available</div>
          <div class="stat-value text-success"><?= $totalCourses ?></div>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header bg-white"><strong>My Registered Courses</strong></div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th>Date</th><th>Course</th></tr></thead>
          <tbody>
            <?php if (!$myRegs): ?>
              <tr><td colspan="2" class="text-center text-muted py-3">You're not registered for any courses yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($myRegs as $r): ?>
              <tr>
                <td><?= e(date('M d, Y', strtotime($r['registration_date']))) ?></td>
                <td><?= e($r['course_name']) ?> (<?= e($r['course_code']) ?>)</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <a href="browse_courses.php" class="btn btn-primary">Browse Courses to Register</a>

    <?php
}
require 'includes/footer.php';
?>
