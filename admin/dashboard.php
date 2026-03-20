<?php
session_start();

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

// Include database connection for statistics
require_once '../includes/config.php';

// Get statistics
$students_registered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];
$currently_sit_in = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM sit_in_records WHERE status = 'active'"))['count'];
$total_sit_in = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM sit_in_records"))['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CCS Sit-in Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-dark" style="background-color: #0a2c3d;">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="fas fa-laptop-code me-2"></i>
            College of Computer Studies Admin
        </a>
        <div>
            <span class="text-white me-3">Welcome, <?php echo $_SESSION['admin_username']; ?></span>
            <a href="../logout.php" class="btn btn-danger btn-sm">Log out</a>
        </div>
    </div>
</nav>

<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2">
            <div class="list-group">
                <a href="dashboard.php" class="list-group-item list-group-item-action active" style="background-color: #0a2c3d;">
                    <i class="fas fa-home me-2"></i> Home
                </a>
                <a href="search.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-search me-2"></i> Search
                </a>
                <a href="students.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-users me-2"></i> Students
                </a>
                <a href="sit_in.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-laptop me-2"></i> Sit-in
                </a>
                <a href="view_sit_in.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-eye me-2"></i> View Sit-in Records
                </a>
                <a href="sit_in_reports.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-chart-bar me-2"></i> Sit-in Reports
                </a>
                <a href="feedback_reports.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-comment me-2"></i> Feedback Reports
                </a>
                <a href="reservation.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-calendar-check me-2"></i> Reservation
                </a>
                <a href="../logout.php" class="list-group-item list-group-item-action text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> Log out
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-white">
                    <h4>Dashboard</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card text-center bg-primary text-white">
                                <div class="card-body">
                                    <i class="fas fa-user-graduate fa-3x mb-2"></i>
                                    <h3><?php echo $students_registered; ?></h3>
                                    <p>Students Registered</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center bg-success text-white">
                                <div class="card-body">
                                    <i class="fas fa-clock fa-3x mb-2"></i>
                                    <h3><?php echo $currently_sit_in; ?></h3>
                                    <p>Currently Sit-in</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center bg-info text-white">
                                <div class="card-body">
                                    <i class="fas fa-history fa-3x mb-2"></i>
                                    <h3><?php echo $total_sit_in; ?></h3>
                                    <p>Total Sit-in</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Announcement Section -->
                    <div class="card mt-4">
                        <div class="card-header" style="background-color: #0a2c3d; color: white;">
                            <h5>Announcement</h5>
                        </div>
                        <div class="card-body">
                            <form action="post_announcement.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">New Announcement</label>
                                    <textarea class="form-control" name="announcement" rows="3" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Posted Announcements -->
                    <div class="card mt-4">
                        <div class="card-header" style="background-color: #0a2c3d; color: white;">
                            <h5>Posted Announcement</h5>
                        </div>
                        <div class="card-body">
                            <div class="border-bottom pb-3 mb-3">
                                <strong>CCS Admin | 2026-Feb-11</strong>
                                <p class="mt-2">Important Announcement: We are excited to announce the launch of our new website! Explore our latest products and services now!</p>
                            </div>
                            <div>
                                <strong>CCS Admin | 2024-May-08</strong>
                                <p class="mt-2">Midterm examinations will start next week. Please check your schedules.</p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>