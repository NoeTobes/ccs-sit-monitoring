<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

// Handle Delete
if(isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM students WHERE id = '$id'");
    $_SESSION['success_message'] = "Student deleted successfully!";
    header("Location: students.php");
    exit();
}

// Handle Reset All Sessions
if(isset($_POST['reset_sessions'])) {
    mysqli_query($conn, "UPDATE students SET used_sessions = 0");
    $_SESSION['success_message'] = "All sessions have been reset!";
    header("Location: students.php");
    exit();
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$search_condition = $search ? "WHERE id_number LIKE '%$search%' OR firstname LIKE '%$search%' OR lastname LIKE '%$search%' OR email LIKE '%$search%'" : "";

// Get total records
$total_query = "SELECT COUNT(*) as count FROM students $search_condition";
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_fetch_assoc($total_result)['count'];
$total_pages = ceil($total_records / $limit);

// Get students with remaining sessions
$query = "SELECT s.*, 
          (SELECT COUNT(*) FROM sit_in_records WHERE student_id = s.id) as used_sessions
          FROM students s 
          $search_condition 
          ORDER BY s.id DESC 
          LIMIT $start, $limit";
$students_result = mysqli_query($conn, $query);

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
        
        <!-- Main Content -->
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" style="color: #0a2c3d;">
                            <i class="fas fa-users me-2"></i>
                            Students Information
                        </h4>
                        <div>
                            <a href="add_student.php" class="btn btn-success me-2">
                                <i class="fas fa-user-plus me-2"></i>Add Students
                            </a>
                            <form method="POST" action="" style="display: inline-block;">
                                <button type="submit" name="reset_sessions" class="btn btn-warning" 
                                        onclick="return confirm('Reset all sessions for all students? This will set all used sessions to 0.')">
                                    <i class="fas fa-sync-alt me-2"></i>Reset All Session
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Search Bar -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <form method="GET" action="">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Search by ID, Name, or Email..." value="<?php echo htmlspecialchars($search); ?>">
                                    <button class="btn btn-primary" type="submit" style="background-color: #0a2c3d;">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                    <?php if($search): ?>
                                        <a href="students.php" class="btn btn-secondary">Clear</a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Students Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr style="background-color: #0a2c3d; color: white;">
                                    <th>ID Number</th>
                                    <th>Name</th>
                                    <th>Year Level</th>
                                    <th>Course</th>
                                    <th>Email</th>
                                    <th>Remaining Session</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($students_result) > 0): ?>
                                    <?php while($student = mysqli_fetch_assoc($students_result)): 
                                        $remaining = $student['total_sessions'] - $student['used_sessions'];
                                        $status_color = $student['status'] == 'approved' ? 'success' : ($student['status'] == 'pending' ? 'warning' : 'danger');
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($student['id_number']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($student['lastname'] . ', ' . $student['firstname']); ?></td>
                                        <td><?php echo $student['year_level']; ?></td>
                                        <td><?php echo $student['course']; ?></td>
                                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $remaining < 5 ? 'bg-danger' : ($remaining < 10 ? 'bg-warning' : 'bg-success'); ?>">
                                                <?php echo $remaining; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $status_color; ?>">
                                                <?php echo ucfirst($student['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="view_student.php?id=<?php echo $student['id']; ?>" 
                                               class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit_student.php?id=<?php echo $student['id']; ?>" 
                                               class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete=<?php echo $student['id']; ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Delete this student permanently?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-5">
                                            <i class="fas fa-database fa-3x mb-3 d-block"></i>
                                            No students found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if($total_pages > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                            </li>
                            <?php 
                            $start_page = max(1, $page - 2);
                            $end_page = min($total_pages, $page + 2);
                            for($i = $start_page; $i <= $end_page; $i++): 
                            ?>
                                <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>