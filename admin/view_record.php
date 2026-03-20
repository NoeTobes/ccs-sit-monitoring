<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: view_sit_in.php");
    exit();
}

$record_id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT r.*, s.id_number, s.firstname, s.lastname, s.course, s.year_level 
          FROM sit_in_records r 
          JOIN students s ON r.student_id = s.id 
          WHERE r.id = '$record_id'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    header("Location: view_sit_in.php");
    exit();
}

$record = mysqli_fetch_assoc($result);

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
                        <a href="view_sit_in.php" class="list-group-item list-group-item-action active" style="background-color: #0a2c3d;">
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
            </div>
        </div>
        
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" style="color: #0a2c3d;">
                            <i class="fas fa-file-alt me-2"></i>
                            Sit-in Record Details
                        </h4>
                        <a href="view_sit_in.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Records
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h6 class="mb-0">Student Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="150">ID Number:</th>
                                            <td><strong><?php echo htmlspecialchars($record['id_number']); ?></strong></td>
                                        </tr>
                                        <tr>
                                            <th>Name:</th>
                                            <td><?php echo htmlspecialchars($record['firstname'] . ' ' . $record['lastname']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Course:</th>
                                            <td><?php echo $record['course']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Year Level:</th>
                                            <td><?php echo $record['year_level']; ?> Year</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h6 class="mb-0">Sit-in Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="150">Purpose:</th>
                                            <td><?php echo htmlspecialchars($record['purpose']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Laboratory:</th>
                                            <td>Lab <?php echo $record['laboratory']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Time In:</th>
                                            <td><?php echo date('F d, Y h:i A', strtotime($record['time_in'])); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Time Out:</th>
                                            <td>
                                                <?php echo $record['time_out'] ? date('F d, Y h:i A', strtotime($record['time_out'])) : 'Still Active'; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Duration:</th>
                                            <td>
                                                <?php 
                                                $time_in = strtotime($record['time_in']);
                                                $time_out = $record['time_out'] ? strtotime($record['time_out']) : time();
                                                $diff = $time_out - $time_in;
                                                $hours = floor($diff / 3600);
                                                $minutes = floor(($diff % 3600) / 60);
                                                echo $hours . ' hour(s) and ' . $minutes . ' minute(s)';
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                <span class="badge bg-<?php echo $record['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                                    <?php echo ucfirst($record['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if($record['status'] == 'active'): ?>
                    <div class="row mt-4">
                        <div class="col-md-12 text-center">
                            <a href="view_sit_in.php?end=<?php echo $record['id']; ?>" 
                               class="btn btn-danger btn-lg"
                               onclick="return confirm('End this sit-in session?')">
                                <i class="fas fa-stop me-2"></i>End Session
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>