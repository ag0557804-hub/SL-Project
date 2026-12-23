<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$currentUserName = $_SESSION['full_name'];
$currentUserRole = $_SESSION['role'];
$currentUserId = $_SESSION['user_id'];
