<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';

if ($currentUserRole !== 'student') { redirect('dashboard.php'); }

$pageTitle = 'My Registrations';

$stmt = $pdo->prepare('SELECT id FROM students WHERE user_id = ?');
$stmt->execute([$currentUserId]);
$student = $stmt->fetch();
if (!$student) { flash('danger', 'No student profile linked to this account. Contact an administrator.'); redirect('dashboard.php'); }
$studentId = $student['id'];

if (isset($_GET['drop'])) {
    $stmt = $pdo->prepare('DELETE FROM registrations WHERE id = ? AND student_id = ?');
    $stmt->execute([$_GET['drop'], $studentId]);
    flash('success', 'Registration dropped.');
    redirect('my_registrations.php');
}

$stmt = $pdo->prepare("SELECT r.id, r.registration_date, r.status, c.course_code, c.course_name
        FROM registrations r JOIN courses c ON c.id = r.course_id
        WHERE r.student_id = ? ORDER BY r.registration_date DESC");
$stmt->execute([$studentId]);
$registrations = $stmt->fetchAll();

require 'includes/header.php';
?>

<div class="card">
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th>Date</th><th>Course</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$registrations): ?>
          <tr><td colspan="4" class="text-center text-muted py-3">You haven't registered for any courses yet. <a href="browse_courses.php">Browse courses</a>.</td></tr>
        <?php endif; ?>
        <?php foreach ($registrations as $r): ?>
          <tr>
            <td><?= e(date('M d, Y', strtotime($r['registration_date']))) ?></td>
            <td><?= e($r['course_name']) ?> (<?= e($r['course_code']) ?>)</td>
            <td><span class="badge bg-<?= $r['status'] === 'active' ? 'success' : 'secondary' ?>"><?= e(ucfirst($r['status'])) ?></span></td>
            <td>
              <?php if ($r['status'] === 'active'): ?>
                <a href="my_registrations.php?drop=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete">Drop</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
