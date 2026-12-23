<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Student deleted (related registrations were also removed).');
}
redirect('students.php');
