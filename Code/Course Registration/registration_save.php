<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('registrations.php'); }

$studentId = $_POST['student_id'] ?? '';
$courseId = $_POST['course_id'] ?? '';

if ($studentId === '' || $courseId === '') {
    flash('danger', 'Please select both a student and a course.');
    redirect('registration_form.php');
}

// Check duplicate active registration
$stmt = $pdo->prepare("SELECT id FROM registrations WHERE student_id = ? AND course_id = ? AND status = 'active'");
$stmt->execute([$studentId, $courseId]);
if ($stmt->fetch()) {
    flash('danger', 'This student is already registered for this course.');
    redirect('registration_form.php');
}

// Check course capacity and registration deadline
$stmt = $pdo->prepare('SELECT capacity, registration_deadline FROM courses WHERE id = ?');
$stmt->execute([$courseId]);
$course = $stmt->fetch();

if ($course && $course['registration_deadline'] !== null && $course['registration_deadline'] < date('Y-m-d')) {
    flash('danger', 'The registration deadline for this course has passed.');
    redirect('registration_form.php');
}

$stmt = $pdo->prepare("SELECT COUNT(*) c FROM registrations WHERE course_id = ? AND status = 'active'");
$stmt->execute([$courseId]);
$enrolled = $stmt->fetch()['c'];

if ($course && $enrolled >= $course['capacity']) {
    flash('danger', 'This course has reached its enrollment capacity.');
    redirect('registration_form.php');
}

$stmt = $pdo->prepare("INSERT INTO registrations (student_id, course_id, registration_date, status) VALUES (?, ?, NOW(), 'active')");
$stmt->execute([$studentId, $courseId]);

flash('success', 'Registration successful.');
redirect('registrations.php');
