<?php
require 'includes/auth_check.php';
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/admin_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('students.php'); }

$id = $_POST['id'] ?? null;
$code = trim($_POST['student_code'] ?? '');
$name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$dept = trim($_POST['department'] ?? '');

if ($code === '' || $name === '' || $email === '') {
    flash('danger', 'Student code, name, and email are required.');
    redirect($id ? "student_form.php?id=$id" : 'student_form.php');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('danger', 'Please enter a valid email address.');
    redirect($id ? "student_form.php?id=$id" : 'student_form.php');
}
if (is_numeric($name)) {
    flash('danger', 'Name cannot be just a number.');
    redirect($id ? "student_form.php?id=$id" : 'student_form.php');
}
if ($phone !== '' && !preg_match('/^\d{10}$/', $phone)) {
    flash('danger', 'Phone number must be exactly 10 digits.');
    redirect($id ? "student_form.php?id=$id" : 'student_form.php');
}

try {
    if ($id) {
        $stmt = $pdo->prepare('UPDATE students SET student_code=?, full_name=?, email=?, phone=?, department=? WHERE id=?');
        $stmt->execute([$code, $name, $email, $phone, $dept, $id]);
        flash('success', 'Student updated successfully.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO students (student_code, full_name, email, phone, department, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$code, $name, $email, $phone, $dept]);
        flash('success', 'Student added successfully.');
    }
} catch (PDOException $e) {
    flash('danger', 'Error: student code or email may already be in use.');
}

redirect('students.php');
