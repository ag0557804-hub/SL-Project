<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

$id = $_GET['id'] ?? null;
$student = ['student_code' => '', 'full_name' => '', 'email' => '', 'phone' => '', 'department' => ''];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) { flash('danger', 'Student not found.'); redirect('students.php'); }
    $student = $found;
}

$pageTitle = $id ? 'Edit Student' : 'Add Student';
require 'includes/header.php';
?>

<div class="card" style="max-width:600px">
  <div class="card-body">
    <form method="POST" action="student_save.php">
      <input type="hidden" name="id" value="<?= e($id) ?>">

      <div class="mb-3">
        <label class="form-label">Student Code</label>
        <input type="text" name="student_code" class="form-control" value="<?= e($student['student_code']) ?>" placeholder="e.g. STU-001" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" value="<?= e($student['full_name']) ?>" pattern="^(?!\d+$).+" title="Name cannot be just a number" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= e($student['email']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= e($student['phone']) ?>" pattern="\d{10}" maxlength="10" title="Enter exactly 10 digits" placeholder="10-digit number">
      </div>
      <div class="mb-3">
        <label class="form-label">Department</label>
        <input type="text" name="department" class="form-control" value="<?= e($student['department']) ?>">
      </div>

      <button type="submit" class="btn btn-primary">Save</button>
      <a href="students.php" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
