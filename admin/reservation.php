<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

include '../includes/header.php';
?>

<div class="container-fluid my-4">
    <div class="row">
        <div class="col-md-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="dashboard.php" class="list-group-item list-group-item-action">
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
                        <a href="reservation.php" class="list-group-item list-group-item-action active" style="background-color: #0a2c3d;">
                            <i class="fas fa-calendar-check me-2"></i> Reservation
                        </a>
                        <a href="../logout.php" class="list-group-item list-group-item-action text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Log out
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent py-3">
                    <h4 class="mb-0" style="color: #0a2c3d;">
                        <i class="fas fa-calendar-check me-2"></i>
                        Laboratory Reservation
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Reservation module is under development. Coming soon!
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>