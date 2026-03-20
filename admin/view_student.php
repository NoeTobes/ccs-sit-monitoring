<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: students.php");
    exit();
}

$student_id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM students WHERE id = '$student_id'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    header("Location: students.php");
    exit();
}

$student = mysqli_fetch_assoc($result);
$used_sessions = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM sit_in_records WHERE student_id = '$student_id'"
))['count'];
$remaining = $student['total_sessions'] - $used_sessions;

// Get sit-in history
$sit_in_query = "SELECT * FROM sit_in_records WHERE student_id = '$student_id' ORDER BY time_in DESC LIMIT 10";
$sit_in_result = mysqli_query($conn, $sit_in_query);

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
                        <a href="students.php" class="list-group-item list-group-item-action active" style="background-color: #0a2c3d;">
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
            </div>
        </div>
        
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" style="color: #0a2c3d;">
                            <i class="fas fa-user-graduate me-2"></i>
                            Student Details
                        </h4>
                        <div>
                            <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a>
                            <a href="students.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Student Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h6 class="mb-0">Personal Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="150">ID Number:</th>
                                            <td><strong><?php echo htmlspecialchars($student['id_number']); ?></strong></td>
                                        </tr>
                                        <tr>
                                            <th>Full Name:</th>
                                            <td><?php echo htmlspecialchars($student['firstname'] . ' ' . $student['lastname']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Middle Name:</th>
                                            <td><?php echo htmlspecialchars($student['middlename']) ?: 'N/A'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Mobile Number:</th>
                                            <td><?php echo htmlspecialchars($student['mobile']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Address:</th>
                                            <td><?php echo htmlspecialchars($student['address']); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h6 class="mb-0">Academic Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="150">Course:</th>
                                            <td><?php echo $student['course']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Year Level:</th>
                                            <td><?php echo $student['year_level']; ?> Year</td>
                                        </tr>
                                        <tr>
                                            <th>Section:</th>
                                            <td><?php echo htmlspecialchars($student['section']) ?: 'N/A'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                <span class="badge bg-<?php echo $student['status'] == 'approved' ? 'success' : ($student['status'] == 'pending' ? 'warning' : 'danger'); ?>">
                                                    <?php echo ucfirst($student['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Registered:</th>
                                            <td><?php echo date('F d, Y', strtotime($student['created_at'])); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Session Information -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h6 class="mb-0">Session Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 text-center">
                                            <h6>Total Sessions</h6>
                                            <h3><?php echo $student['total_sessions']; ?></h3>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <h6>Used Sessions</h6>
                                            <h3><?php echo $used_sessions; ?></h3>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <h6>Remaining</h6>
                                            <h3 class="text-<?php echo $remaining < 5 ? 'danger' : ($remaining < 10 ? 'warning' : 'success'); ?>">
                                                <?php echo $remaining; ?>
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="progress mt-3" style="height: 20px;">
                                        <?php $percentage = ($used_sessions / $student['total_sessions']) * 100; ?>
                                        <div class="progress-bar <?php echo $percentage >= 80 ? 'bg-danger' : ($percentage >= 50 ? 'bg-warning' : 'bg-success'); ?>" 
                                             role="progressbar" 
                                             style="width: <?php echo $percentage; ?>%">
                                            <?php echo round($percentage); ?>%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sit-in History -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h6 class="mb-0">Sit-in History</h6>
                                </div>
                                <div class="card-body">
                                    <?php if(mysqli_num_rows($sit_in_result) > 0): ?>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Laboratory</th>
                                                        <th>Purpose</th>
                                                        <th>Time In</th>
                                                        <th>Time Out</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while($record = mysqli_fetch_assoc($sit_in_result)): ?>
                                                     <tr>
                                                         <td><?php echo date('M d, Y', strtotime($record['time_in'])); ?></td>
                                                         <td>Lab <?php echo $record['laboratory']; ?></td>
                                                         <td><?php echo $record['purpose']; ?></td>
                                                         <td><?php echo date('h:i A', strtotime($record['time_in'])); ?></td>
                                                         <td><?php echo $record['time_out'] ? date('h:i A', strtotime($record['time_out'])) : '--:--'; ?></td>
                                                         <td>
                                                             <span class="badge bg-<?php echo $record['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                                                 <?php echo ucfirst($record['status']); ?>
                                                             </span>
                                                         </td>
                                                     </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-muted text-center py-4">No sit-in records found.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>