<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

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
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Validation
    $errors = array();
    
    if(empty($idnumber)) $errors[] = "ID Number is required";
    if(empty($lastname)) $errors[] = "Last Name is required";
    if(empty($firstname)) $errors[] = "First Name is required";
    if(empty($mobile)) $errors[] = "Mobile Number is required";
    if(empty($email)) $errors[] = "Email is required";
    if(empty($course)) $errors[] = "Course is required";
    if(empty($year_level)) $errors[] = "Year Level is required";
    if(empty($address)) $errors[] = "Address is required";
    if(empty($password)) $errors[] = "Password is required";
    elseif(strlen($password) < 8) $errors[] = "Password must be at least 8 characters";
    
    // Check for duplicates
    $check_id = mysqli_query($conn, "SELECT id FROM students WHERE id_number = '$idnumber'");
    if(mysqli_num_rows($check_id) > 0) $errors[] = "ID Number already exists";
    
    $check_email = mysqli_query($conn, "SELECT id FROM students WHERE email = '$email'");
    if(mysqli_num_rows($check_email) > 0) $errors[] = "Email already exists";
    
    if(empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO students (id_number, lastname, firstname, middlename, mobile, email, course, year_level, section, address, password, status) 
                  VALUES ('$idnumber', '$lastname', '$firstname', '$middlename', '$mobile', '$email', '$course', '$year_level', '$section', '$address', '$hashed_password', 'approved')";
        
        if(mysqli_query($conn, $query)) {
            $success = "Student added successfully!";
            // Clear form
            $_POST = array();
        } else {
            $error = "Error adding student: " . mysqli_error($conn);
        }
    } else {
        $error = implode("<br>", $errors);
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
                        <i class="fas fa-user-plus me-2"></i>
                        Add New Student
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
                                       value="<?php echo isset($_POST['idnumber']) ? htmlspecialchars($_POST['idnumber']) : ''; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="lastname" 
                                       value="<?php echo isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : ''; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="firstname" 
                                       value="<?php echo isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : ''; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" name="middlename" 
                                       value="<?php echo isset($_POST['middlename']) ? htmlspecialchars($_POST['middlename']) : ''; ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="mobile" 
                                       value="<?php echo isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : ''; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Course <span class="text-danger">*</span></label>
                                <select class="form-select" name="course" required>
                                    <option value="">Select Course</option>
                                    <option value="BSCS" <?php echo (isset($_POST['course']) && $_POST['course'] == 'BSCS') ? 'selected' : ''; ?>>BS Computer Science</option>
                                    <option value="BSIT" <?php echo (isset($_POST['course']) && $_POST['course'] == 'BSIT') ? 'selected' : ''; ?>>BS Information Technology</option>
                                    <option value="BSIS" <?php echo (isset($_POST['course']) && $_POST['course'] == 'BSIS') ? 'selected' : ''; ?>>BS Information Systems</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Year Level <span class="text-danger">*</span></label>
                                <select class="form-select" name="year_level" required>
                                    <option value="">Select Year</option>
                                    <?php for($i = 1; $i <= 4; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == $i) ? 'selected' : ''; ?>>
                                            <?php echo $i; ?> Year
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Section</label>
                                <input type="text" class="form-control" name="section" 
                                       value="<?php echo isset($_POST['section']) ? htmlspecialchars($_POST['section']) : ''; ?>">
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="address" rows="2" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required>
                                <small class="text-muted">Minimum 8 characters</small>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary" style="background-color: #0a2c3d;">
                                    <i class="fas fa-save me-2"></i>Save Student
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