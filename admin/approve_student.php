<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

if(isset($_GET['id'])) {
    $student_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $query = "UPDATE students SET status = 'approved' WHERE id = '$student_id'";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success_message'] = "Student has been approved successfully!";
    } else {
        $_SESSION['error_message'] = "Error approving student: " . mysqli_error($conn);
    }
}

header("Location: students.php");
exit();
?>