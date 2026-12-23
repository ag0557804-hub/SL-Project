<?php
$current = basename($_SERVER['PHP_SELF']);
function navActive($page, $current) { return $page === $current ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Course Registration System</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
  <nav class="sidebar">
    <div class="sidebar-brand">CourseReg</div>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link <?= navActive('dashboard.php', $current) ?>" href="dashboard.php"><?= ($currentUserRole === 'admin') ? 'Dashboard' : 'Home' ?></a></li>
<?php if ($currentUserRole === 'admin'): ?>
      <li class="nav-item"><a class="nav-link <?= navActive('students.php', $current) ?>" href="students.php">Students</a></li>
      <li class="nav-item"><a class="nav-link <?= navActive('courses.php', $current) ?>" href="courses.php">Courses</a></li>
      <li class="nav-item"><a class="nav-link <?= navActive('registrations.php', $current) ?>" href="registrations.php">Registrations</a></li>
      <li class="nav-item"><a class="nav-link <?= navActive('reports.php', $current) ?>" href="reports.php">Enrollment Report</a></li>
<?php else: ?>
      <li class="nav-item"><a class="nav-link <?= navActive('browse_courses.php', $current) ?>" href="browse_courses.php">Browse Courses</a></li>
      <li class="nav-item"><a class="nav-link <?= navActive('my_registrations.php', $current) ?>" href="my_registrations.php">My Registrations</a></li>
<?php endif; ?>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
    </ul>
  </nav>
  <main class="content w-100">
    <div class="topbar d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><?= htmlspecialchars($pageTitle ?? '') ?></h5>
      <div class="text-muted">Signed in as <strong><?= htmlspecialchars($currentUserName ?? '') ?></strong> (<?= htmlspecialchars($currentUserRole ?? '') ?>)</div>
    </div>
    <div class="page-body">
<?php if (!empty($_SESSION['flash'])): ?>
      <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
<?php unset($_SESSION['flash']); endif; ?>
