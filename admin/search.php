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

// Handle search
$search_results = null;
$search_term = '';
if(isset($_POST['search'])) {
    $search_term = mysqli_real_escape_string($conn, trim($_POST['search_term']));
    $search_query = "SELECT * FROM students WHERE 
                     id_number LIKE '%$search_term%' OR 
                     firstname LIKE '%$search_term%' OR 
                     lastname LIKE '%$search_term%' OR
                     email LIKE '%$search_term%'
                     ORDER BY id DESC";
    $search_results = mysqli_query($conn, $search_query);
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
                        <a href="search.php" class="list-group-item list-group-item-action active" style="background-color: #0a2c3d;">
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
                    <div style="height: 100px; display: flex; align-items: flex-end; gap: 5px;">
                        <div style="flex:1; height: 60px; background-color: #9b59b6;"></div>
                        <div style="flex:1; height: 40px; background-color: #3498db;"></div>
                        <div style="flex:1; height: 30px; background-color: #e74c3c;"></div>
                        <div style="flex:1; height: 50px; background-color: #2ecc71;"></div>
                    </div>
                    
                    <h6 class="mt-3">Legend:</h6>
                    <ul class="list-unstyled small">
                        <li><span style="display: inline-block; width: 12px; height: 12px; background-color: #9b59b6; margin-right: 5px;"></span> C#</li>
                        <li><span style="display: inline-block; width: 12px; height: 12px; background-color: #3498db; margin-right: 5px;"></span> Java</li>
                        <li><span style="display: inline-block; width: 12px; height: 12px; background-color: #e74c3c; margin-right: 5px;"></span> ASP.Net</li>
                        <li><span style="display: inline-block; width: 12px; height: 12px; background-color: #2ecc71; margin-right: 5px;"></span> Php</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent py-3">
                    <h4 class="mb-0" style="color: #0a2c3d;">
                        <i class="fas fa-search me-2"></i>
                        Computer Studies Admin - Search
                    </h4>
                </div>
                <div class="card-body">
                    
                    <!-- Search Form -->
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h5 class="mb-3">Search Student</h5>
                                    <form method="POST" action="">
                                        <div class="input-group">
                                            <input type="text" class="form-control form-control-lg" 
                                                   name="search_term" placeholder="Enter ID number, name, or email..." 
                                                   value="<?php echo htmlspecialchars($search_term); ?>" required>
                                            <button type="submit" name="search" class="btn btn-primary" 
                                                    style="background-color: #0a2c3d; border-color: #0a2c3d;">
                                                <i class="fas fa-search me-2"></i>Submit
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Search Results -->
                    <?php if(isset($_POST['search']) && $search_results): ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h5 class="mb-0">
                                        Search Results for: "<?php echo htmlspecialchars($search_term); ?>"
                                        <span class="badge bg-light text-dark ms-2"><?php echo mysqli_num_rows($search_results); ?> found</span>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if(mysqli_num_rows($search_results) > 0): ?>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID Number</th>
                                                        <th>Name</th>
                                                        <th>Course</th>
                                                        <th>Year Level</th>
                                                        <th>Email</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while($student = mysqli_fetch_assoc($search_results)): 
                                                        $status_color = $student['status'] == 'approved' ? 'success' : ($student['status'] == 'pending' ? 'warning' : 'danger');
                                                    ?>
                                                    <tr>
                                                        <td><strong><?php echo htmlspecialchars($student['id_number']); ?></strong></td>
                                                        <td><?php echo htmlspecialchars($student['firstname'] . ' ' . $student['lastname']); ?></td>
                                                        <td><?php echo $student['course']; ?></td>
                                                        <td><?php echo $student['year_level']; ?></td>
                                                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                                                        <td>
                                                            <span class="badge bg-<?php echo $status_color; ?>">
                                                                <?php echo ucfirst($student['status']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="view_student.php?id=<?php echo $student['id']; ?>" 
                                                               class="btn btn-sm btn-info">
                                                                <i class="fas fa-eye"></i> View
                                                            </a>
                                                            <a href="edit_student.php?id=<?php echo $student['id']; ?>" 
                                                               class="btn btn-sm btn-warning">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-muted text-center py-4">
                                            <i class="fas fa-search fa-3x mb-3 d-block"></i>
                                            No students found matching your search.
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Posted Announcement -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header" style="background-color: #0a2c3d; color: white;">
                                    <h5 class="mb-0">Posted Announcement</h5>
                                </div>
                                <div class="card-body">
                                    <div class="border-bottom pb-2 mb-2">
                                        <strong>CCS Admin | 2026-Feb-11</strong>
                                        <p class="mt-2">We are excited to announce the launch of our new website! Explore our latest products and services now.</p>
                                    </div>
                                    <div>
                                        <strong>CCS Admin | 2024-May-08</strong>
                                        <p class="mt-2">Important Announcement: Midterm examinations will start next week. Please check your schedules.</p>
                                    </div>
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