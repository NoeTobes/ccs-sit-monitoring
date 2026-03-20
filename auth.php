<?php
session_start();
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $login_type = $_POST['login_type'] ?? '';
    
    if ($login_type == 'user') {
        // Student Login
        $idnumber = mysqli_real_escape_string($conn, trim($_POST['idnumber']));
        $password = $_POST['password'];
        
        $query = "SELECT * FROM students WHERE id_number = '$idnumber'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $student = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $student['password'])) {
                $_SESSION['user_id'] = $student['id'];
                $_SESSION['user_name'] = $student['firstname'] . ' ' . $student['lastname'];
                $_SESSION['user_type'] = 'student';
                $_SESSION['id_number'] = $student['id_number'];
                
                header("Location: user/dashboard.php");
                exit();
            } else {
                $_SESSION['login_error'] = "Invalid password!";
                header("Location: login.php");
                exit();
            }
        } else {
            $_SESSION['login_error'] = "ID Number not found!";
            header("Location: login.php");
            exit();
        }
        
    } elseif ($login_type == 'admin') {
        // Admin Login
        $admin_id = trim($_POST['admin_id']);
        $password = $_POST['password'];
        
        $query = "SELECT * FROM admins WHERE admin_id = '$admin_id'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['user_type'] = 'admin';
                
                header("Location: admin/dashboard.php");
                exit();
            } else {
                $_SESSION['login_error'] = "Invalid password!";
                header("Location: admin_login.php");
                exit();
            }
        } else {
            $_SESSION['login_error'] = "Admin account not found!";
            header("Location: admin_login.php");
            exit();
        }
    }
} else {
    header("Location: index.php");
    exit();
}
?>