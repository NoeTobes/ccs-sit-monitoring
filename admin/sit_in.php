<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

// Get statistics
$students_registered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE status = 'approved'"))['count'];
$currently_sit_in = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM sit_in_records WHERE status = 'active'"))['count'];
$total_sit_in = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM sit_in_records"))['count'];

$student = null;
$remaining_sessions = 0;
$error = '';

// Handle ID Number search
if(isset($_POST['search_id'])) {
    $id_number = mysqli_real_escape_string($conn, trim($_POST['id_number']));
    $query = "SELECT * FROM students WHERE id_number = '$id_number' AND status = 'approved'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $student = mysqli_fetch_assoc($result);
        
        // Calculate remaining sessions
        $used_sessions = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT COUNT(*) as count FROM sit_in_records WHERE student_id = " . $student['id']
        ))['count'];
        $remaining_sessions = $student['total_sessions'] - $used_sessions;
        
        if($remaining_sessions <= 0) {
            $error = "This student has used all their sessions!";
            $student = null;
        }
    } else {
        $error = "Student not found or not approved!";
    }
}

// Handle Sit-in submission
if(isset($_POST['sit_in'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    $lab = mysqli_real_escape_string($conn, $_POST['lab']);
    
    // Check remaining sessions again
    $student_check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id = '$student_id'"));
    $used = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM sit_in_records WHERE student_id = '$student_id'"))['count'];
    
    if($used < $student_check['total_sessions']) {
        $query = "INSERT INTO sit_in_records (student_id, purpose, laboratory, time_in, status) 
                  VALUES ('$student_id', '$purpose', '$lab', NOW(), 'active')";
        
        if(mysqli_query($conn, $query)) {
            $success = "Sit-in recorded successfully!";
            $student = null; // Clear form after successful submission
        } else {
            $error = "Error recording sit-in: " . mysqli_error($conn);
        }
    } else {
        $error = "Student has no remaining sessions!";
    }
}

include '../includes/header.php';
?>

<div class="container-fluid my-4">
    <div class="row">
        <!-- Sidebar -->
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
                        <a href="sit_in.php" class="list-group-item list-group-item-action active" style="background-color: #0a2c3d;">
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
            
            <!-- Statistics Sidebar -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                    <h6 class="mb-0">Statistics</h6>
                </div>
                <div class="card-body">
                    <p><strong>Students Registered:</strong> <?php echo $students_registered; ?></p>
                    <p><strong>Currently Sit-in:</strong> <?php echo $currently_sit_in; ?></p>
                    <p><strong>Total Sit-in:</strong> <?php echo $total_sit_in; ?></p>
                    
                    <hr>
                    <h6>Chart:</h6>
                    <div style="height: 80px; display: flex; align-items: flex-end; gap: 5px;">
                        <div style="flex:1; height: 50px; background-color: #9b59b6;"></div>
                        <div style="flex:1; height: 30px; background-color: #3498db;"></div>
                        <div style="flex:1; height: 40px; background-color: #e74c3c;"></div>
                        <div style="flex:1; height: 25px; background-color: #2ecc71;"></div>
                    </div>
                    
                    <h6 class="mt-3">Legend:</h6>
                    <ul class="list-unstyled small">
                        <li><span style="display: inline-block; width: 12px; height: 12px; background-color: #9b59b6; margin-right: 5px;"></span> C#</li>
                        <li><span style="display: inline-block; width: 12px; height: 12px; background-color: #3498db; margin-right: 5px;"></span> Java</li>
                        <li><span style="display: inline-block; width: 12px; height: 12px; background-color: #e74c3c; margin-right: 5px;"></span> ASP.Net</li>
                        <li><span style="display: inline-block; width: 12px; height: 12px; background-color: #2ecc71; margin-right: 5px;"></span> PHP</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent py-3">
                    <h4 class="mb-0" style="color: #0a2c3d;">
                        <i class="fas fa-laptop me-2"></i>
                        User Studies Admin - Sit In Form
                    </h4>
                </div>
                <div class="card-body">
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <!-- ID Number Search Form -->
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h5 class="mb-3">Search Student</h5>
                                    <form method="POST" action="">
                                        <div class="input-group">
                                            <span class="input-group-text" style="background-color: #0a2c3d; color: white;">
                                                <i class="fas fa-id-card"></i>
                                            </span>
                                            <input type="text" class="form-control" name="id_number" 
                                                   placeholder="Enter ID Number" value="<?php echo $_POST['id_number'] ?? ''; ?>" required>
                                            <button type="submit" name="search_id" class="btn btn-primary" 
                                                    style="background-color: #0a2c3d; border-color: #0a2c3d;">
                                                <i class="fas fa-search"></i> Search
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sit-in Form -->
                    <?php if($student && $remaining_sessions > 0): ?>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card border-0 shadow-lg">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h5 class="mb-0">Sit In Form</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                        
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fw-bold">ID Number:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" value="<?php echo $student['id_number']; ?>" readonly>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fw-bold">Student Name:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" 
                                                       value="<?php echo $student['firstname'] . ' ' . $student['lastname']; ?>" readonly>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fw-bold">Course & Year:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" 
                                                       value="<?php echo $student['course'] . ' - ' . $student['year_level']; ?> Year" readonly>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fw-bold">Purpose:</label>
                                            <div class="col-sm-8">
                                                <select class="form-select" name="purpose" required>
                                                    <option value="">Select Purpose</option>
                                                    <option value="C Programming">C Programming</option>
                                                    <option value="Java Programming">Java Programming</option>
                                                    <option value="ASP.Net">ASP.Net</option>
                                                    <option value="PHP">PHP</option>
                                                    <option value="Python">Python</option>
                                                    <option value="Web Development">Web Development</option>
                                                    <option value="Database Management">Database Management</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fw-bold">Lab:</label>
                                            <div class="col-sm-8">
                                                <select class="form-select" name="lab" required>
                                                    <option value="">Select Laboratory</option>
                                                    <option value="524">Lab 524</option>
                                                    <option value="525">Lab 525</option>
                                                    <option value="526">Lab 526</option>
                                                    <option value="527">Lab 527</option>
                                                    <option value="528">Lab 528</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fw-bold">Remaining Session:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" value="<?php echo $remaining_sessions; ?>" readonly>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-sm-8 offset-sm-4">
                                                <button type="button" class="btn btn-secondary me-2" onclick="window.location.href='sit_in.php'">
                                                    <i class="fas fa-times me-2"></i>Close
                                                </button>
                                                <button type="submit" name="sit_in" class="btn btn-primary" 
                                                        style="background-color: #0a2c3d; border-color: #0a2c3d;">
                                                    <i class="fas fa-check me-2"></i>Sit In
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Announcement -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <i class="fas fa-bullhorn me-2"></i>
                                <strong>Announcement:</strong> We are excited to announce the launch of our new website! Explore our latest products and services now!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>