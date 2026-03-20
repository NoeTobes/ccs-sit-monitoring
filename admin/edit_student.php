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
$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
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
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Check for duplicate ID number (excluding current)
    $check_id = mysqli_query($conn, "SELECT id FROM students WHERE id_number = '$idnumber' AND id != '$student_id'");
    if(mysqli_num_rows($check_id) > 0) {
        $error = "ID Number already exists for another student!";
    }
    
    // Check for duplicate email (excluding current)
    $check_email = mysqli_query($conn, "SELECT id FROM students WHERE email = '$email' AND id != '$student_id'");
    if(mysqli_num_rows($check_email) > 0) {
        $error = "Email already exists for another student!";
    }
    
    if(empty($error)) {
        $update_query = "UPDATE students SET 
                         id_number = '$idnumber',
                         lastname = '$lastname',
                         firstname = '$firstname',
                         middlename = '$middlename',
                         mobile = '$mobile',
                         email = '$email',
                         course = '$course',
                         year_level = '$year_level',
                         section = '$section',
                         address = '$address',
                         status = '$status'
                         WHERE id = '$student_id'";
        
        if(mysqli_query($conn, $update_query)) {
            $success = "Student updated successfully!";
            // Refresh student data
            $result = mysqli_query($conn, "SELECT * FROM students WHERE id = '$student_id'");
            $student = mysqli_fetch_assoc($result);
        } else {
            $error = "Error updating student: " . mysqli_error($conn);
        }
    }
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
                    <h4 class="mb-0" style="color: #0a2c3d;">
                        <i class="fas fa-edit me-2"></i>
                        Edit Student: <?php echo htmlspecialchars($student['firstname'] . ' ' . $student['lastname']); ?>
                    </h4>
                </div>
                <div class="card-body">
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="idnumber" 
                                       value="<?php echo htmlspecialchars($student['id_number']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="lastname" 
                                       value="<?php echo htmlspecialchars($student['lastname']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="firstname" 
                                       value="<?php echo htmlspecialchars($student['firstname']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" name="middlename" 
                                       value="<?php echo htmlspecialchars($student['middlename']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="mobile" 
                                       value="<?php echo htmlspecialchars($student['mobile']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo htmlspecialchars($student['email']); ?>" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Course <span class="text-danger">*</span></label>
                                <select class="form-select" name="course" required>
                                    <option value="BSCS" <?php echo $student['course'] == 'BSCS' ? 'selected' : ''; ?>>BS Computer Science</option>
                                    <option value="BSIT" <?php echo $student['course'] == 'BSIT' ? 'selected' : ''; ?>>BS Information Technology</option>
                                    <option value="BSIS" <?php echo $student['course'] == 'BSIS' ? 'selected' : ''; ?>>BS Information Systems</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Year Level <span class="text-danger">*</span></label>
                                <select class="form-select" name="year_level" required>
                                    <?php for($i = 1; $i <= 4; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $student['year_level'] == $i ? 'selected' : ''; ?>>
                                            <?php echo $i; ?> Year
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Section</label>
                                <input type="text" class="form-control" name="section" 
                                       value="<?php echo htmlspecialchars($student['section']); ?>">
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="address" rows="2" required><?php echo htmlspecialchars($student['address']); ?></textarea>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="pending" <?php echo $student['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="approved" <?php echo $student['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="rejected" <?php echo $student['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary" style="background-color: #0a2c3d;">
                                    <i class="fas fa-save me-2"></i>Update Student
                                </button>
                                <a href="students.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>