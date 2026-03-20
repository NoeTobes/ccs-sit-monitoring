<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

// Handle end sit-in
if(isset($_GET['end'])) {
    $id = mysqli_real_escape_string($conn, $_GET['end']);
    
    $query = "UPDATE sit_in_records SET time_out = NOW(), status = 'completed' WHERE id = '$id'";
    
    if(mysqli_query($conn, $query)) {
        // Update used sessions count for student
        $record_query = "SELECT student_id FROM sit_in_records WHERE id = '$id'";
        $result = mysqli_query($conn, $record_query);
        $record = mysqli_fetch_assoc($result);
        
        $update_student = "UPDATE students SET used_sessions = used_sessions + 1 WHERE id = " . $record['student_id'];
        mysqli_query($conn, $update_student);
        
        $_SESSION['success_message'] = "Sit-in session ended successfully!";
    } else {
        $_SESSION['error_message'] = "Error ending session: " . mysqli_error($conn);
    }
    header("Location: view_sit_in.php");
    exit();
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Filter by status
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$status_condition = $status_filter ? "AND r.status = '$status_filter'" : "";

// Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$search_condition = $search ? "AND (s.id_number LIKE '%$search%' OR s.firstname LIKE '%$search%' OR s.lastname LIKE '%$search%')" : "";

// Get total records
$total_query = "SELECT COUNT(*) as count FROM sit_in_records r 
                JOIN students s ON r.student_id = s.id 
                WHERE 1=1 $search_condition $status_condition";
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_fetch_assoc($total_result)['count'];
$total_pages = ceil($total_records / $limit);

// Get sit-in records
$query = "SELECT r.*, s.id_number, s.firstname, s.lastname, s.course 
          FROM sit_in_records r 
          JOIN students s ON r.student_id = s.id 
          WHERE 1=1 $search_condition $status_condition
          ORDER BY r.time_in DESC 
          LIMIT $start, $limit";
$records_result = mysqli_query($conn, $query);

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
        
        <!-- Main Content -->
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent py-3">
                    <h4 class="mb-0" style="color: #0a2c3d;">
                        <i class="fas fa-eye me-2"></i>
                        College of Computer Studies Admin - Current Sit in
                    </h4>
                </div>
                <div class="card-body">
                    
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <form method="GET" action="">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Search by ID Number, Name..." value="<?php echo htmlspecialchars($search); ?>">
                                    <button class="btn btn-primary" type="submit" style="background-color: #0a2c3d;">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-3">
                            <form method="GET" action="">
                                <select name="status" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Status</option>
                                    <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                </select>
                                <?php if($search): ?>
                                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                                <?php endif; ?>
                            </form>
                        </div>
                        <div class="col-md-5 text-end">
                            <?php if($search || $status_filter): ?>
                                <a href="view_sit_in.php" class="btn btn-secondary">Clear Filters</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Records Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr style="background-color: #0a2c3d; color: white;">
                                    <th>Sit ID</th>
                                    <th>ID Number</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Purpose</th>
                                    <th>Sit Lab</th>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($records_result) > 0): ?>
                                    <?php $counter = $start + 1; ?>
                                    <?php while($record = mysqli_fetch_assoc($records_result)): ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td><strong><?php echo htmlspecialchars($record['id_number']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($record['firstname'] . ' ' . $record['lastname']); ?></td>
                                        <td><?php echo $record['course']; ?></td>
                                        <td><?php echo $record['purpose']; ?></td>
                                        <td>Lab <?php echo $record['laboratory']; ?></td>
                                        <td><?php echo date('M d, Y h:i A', strtotime($record['time_in'])); ?></td>
                                        <td>
                                            <?php echo $record['time_out'] ? date('M d, Y h:i A', strtotime($record['time_out'])) : '--:--'; ?>
                                        </td>
                                        <td>
                                            <?php if($record['status'] == 'active'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Completed</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($record['status'] == 'active'): ?>
                                                <a href="?end=<?php echo $record['id']; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>&page=<?php echo $page; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('End this sit-in session?')">
                                                    <i class="fas fa-stop"></i> End
                                                </a>
                                            <?php endif; ?>
                                            <a href="view_record.php?id=<?php echo $record['id']; ?>" 
                                               class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-5">
                                            <i class="fas fa-database fa-3x mb-3 d-block"></i>
                                            No data available
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if($total_pages > 1): ?>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <small>Showing <?php echo $start + 1; ?> to <?php echo min($start + $limit, $total_records); ?> of <?php echo $total_records; ?> entries</small>
                        </div>
                        <div class="col-md-6">
                            <nav>
                                <ul class="pagination justify-content-end">
                                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>">Previous</a>
                                    </li>
                                    <?php 
                                    $start_page = max(1, $page - 2);
                                    $end_page = min($total_pages, $page + 2);
                                    for($i = $start_page; $i <= $end_page; $i++): 
                                    ?>
                                        <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>