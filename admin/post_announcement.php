<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

if(isset($_POST['announcement']) && !empty(trim($_POST['announcement']))) {
    $announcement = mysqli_real_escape_string($conn, trim($_POST['announcement']));
    
    $query = "INSERT INTO announcements (content, created_by) VALUES ('$announcement', 'CCS Admin')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success_message'] = "Announcement posted successfully!";
    } else {
        $_SESSION['error_message'] = "Error posting announcement: " . mysqli_error($conn);
    }
} else {
    $_SESSION['error_message'] = "Announcement cannot be empty.";
}

header("Location: dashboard.php");
exit();
?>