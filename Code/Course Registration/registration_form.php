<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

$pageTitle = 'New Registration';

$students = $pdo->query('SELECT id, student_code, full_name FROM students ORDER BY full_name')->fetchAll();
$courses = $pdo->query('SELECT id, course_code, course_name, capacity FROM courses ORDER BY course_name')->fetchAll();

require 'includes/header.php';
?>

<div class="card" style="max-width:600px">
  <div class="card-body">
    <form method="POST" action="registration_save.php">
      <div class="mb-3">
        <label class="form-label">Student</label>
        <select name="student_id" class="form-select" required>
          <option value="">-- Select Student --</option>
          <?php foreach ($students as $s): ?>
            <option value="<?= $s['id'] ?>"><?= e($s['full_name']) ?> (<?= e($s['student_code']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Course</label>
        <select name="course_id" class="form-select" required>
          <option value="">-- Select Course --</option>
          <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id'] ?>"><?= e($c['course_name']) ?> (<?= e($c['course_code']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Register</button>
      <a href="registrations.php" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
