<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('courses.php'); }

$id = $_POST['id'] ?? null;
$code = trim($_POST['course_code'] ?? '');
$name = trim($_POST['course_name'] ?? '');
$dept = trim($_POST['department'] ?? '');
$capacity = (int)($_POST['capacity'] ?? 0);
$deadline = trim($_POST['registration_deadline'] ?? '');
$deadline = $deadline === '' ? null : $deadline;

if ($code === '' || $name === '' || $capacity <= 0) {
    flash('danger', 'Course code, name, and capacity are required and must be valid.');
    redirect($id ? "course_form.php?id=$id" : 'course_form.php');
}
if (is_numeric($name)) {
    flash('danger', 'Course name cannot be just a number.');
    redirect($id ? "course_form.php?id=$id" : 'course_form.php');
}
if ($deadline !== null && $deadline < date('Y-m-d')) {
    flash('danger', 'Registration deadline cannot be a past date.');
    redirect($id ? "course_form.php?id=$id" : 'course_form.php');
}

try {
    if ($id) {
        $stmt = $pdo->prepare('UPDATE courses SET course_code=?, course_name=?, department=?, capacity=?, registration_deadline=? WHERE id=?');
        $stmt->execute([$code, $name, $dept, $capacity, $deadline, $id]);
        flash('success', 'Course updated successfully.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO courses (course_code, course_name, department, capacity, registration_deadline, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$code, $name, $dept, $capacity, $deadline]);
        flash('success', 'Course added successfully.');
    }
} catch (PDOException $e) {
    flash('danger', 'Error: course code may already be in use.');
}

redirect('courses.php');
