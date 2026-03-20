<?php
session_start();
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
   
    $idnumber = mysqli_real_escape_string($conn, trim($_POST['idnumber']));
    $lastname = mysqli_real_escape_string($conn, trim($_POST['lastname']));
    $firstname = mysqli_real_escape_string($conn, trim($_POST['firstname']));
    $middlename = mysqli_real_escape_string($conn, trim($_POST['middlename']));
    $mobile = mysqli_real_escape_string($conn, trim($_POST['mobile']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $year_level = mysqli_real_escape_string($conn, $_POST['year_level']);
    $section = mysqli_real_escape_string($conn, trim($_POST['section']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    
    
    $errors = array();
    
    
    if(empty($idnumber)) {
        $errors[] = "ID Number is required.";
    } else {
        $check_id = mysqli_query($conn, "SELECT id FROM students WHERE id_number = '$idnumber'");
        if(mysqli_num_rows($check_id) > 0) {
            $errors[] = "ID Number already exists. Please use a different ID.";
        }
    }
    
    
    if(empty($lastname)) {
        $errors[] = "Last Name is required.";
    }
    if(empty($firstname)) {
        $errors[] = "First Name is required.";
    }
    

    if(empty($mobile)) {
        $errors[] = "Mobile Number is required.";
    } elseif(!preg_match('/^09[0-9]{9}$/', $mobile)) {
        $errors[] = "Invalid mobile number format. Must start with 09 and have 11 digits.";
    }
    
    
    if(empty($email)) {
        $errors[] = "Email is required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else {
        $check_email = mysqli_query($conn, "SELECT id FROM students WHERE email = '$email'");
        if(mysqli_num_rows($check_email) > 0) {
            $errors[] = "Email already registered. Please use a different email.";
        }
    }
    
    
    if(empty($course)) {
        $errors[] = "Course is required.";
    }
    if(empty($year_level)) {
        $errors[] = "Year Level is required.";
    }
    
    
    if(empty($address)) {
        $errors[] = "Address is required.";
    }
    
    
    if(empty($password)) {
        $errors[] = "Password is required.";
    } elseif(strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    } elseif($password != $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    
    
    if(!isset($_POST['terms'])) {
        $errors[] = "You must agree to the Terms and Conditions.";
    }
    
    
    if(empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO students (id_number, lastname, firstname, middlename, mobile, email, course, year_level, section, address, password, status) 
                  VALUES ('$idnumber', '$lastname', '$firstname', '$middlename', '$mobile', '$email', '$course', '$year_level', '$section', '$address', '$hashed_password', 'approved')";
        
        if(mysqli_query($conn, $query)) {
            
            $_SESSION['registered_id'] = $idnumber;
            $_SESSION['success_message'] = "Registration successful! You can now login.";
            header("Location: register_success.php");
            exit();
        } else {
            $errors[] = "Registration failed: " . mysqli_error($conn);
        }
    }
    
    
    if(!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header("Location: register.php");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>