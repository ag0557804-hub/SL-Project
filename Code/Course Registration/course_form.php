<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

$id = $_GET['id'] ?? null;
$course = ['course_code' => '', 'course_name' => '', 'department' => '', 'capacity' => 40, 'registration_deadline' => ''];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) { flash('danger', 'Course not found.'); redirect('courses.php'); }
    $course = $found;
}

$pageTitle = $id ? 'Edit Course' : 'Add Course';
require 'includes/header.php';
?>

<div class="card" style="max-width:600px">
  <div class="card-body">
    <form method="POST" action="course_save.php">
      <input type="hidden" name="id" value="<?= e($id) ?>">

      <div class="mb-3">
        <label class="form-label">Course Code</label>
        <input type="text" name="course_code" class="form-control" value="<?= e($course['course_code']) ?>" placeholder="e.g. CSC101" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Course Name</label>
        <input type="text" name="course_name" class="form-control" value="<?= e($course['course_name']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Department</label>
        <input type="text" name="department" class="form-control" value="<?= e($course['department']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Capacity</label>
        <input type="number" name="capacity" class="form-control" value="<?= e($course['capacity']) ?>" min="1" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Registration Deadline (optional)</label>
        <input type="date" name="registration_deadline" class="form-control" value="<?= e($course['registration_deadline']) ?>" min="<?= date('Y-m-d') ?>">
        <div class="form-text">Leave blank for no deadline. Students can't register after this date.</div>
      </div>

      <button type="submit" class="btn btn-primary">Save</button>
      <a href="courses.php" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
