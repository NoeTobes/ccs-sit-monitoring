<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit();
}

// Get student data
$student_id = $_SESSION['user_id'];
$query = "SELECT * FROM students WHERE id = '$student_id'";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);

// Handle profile update
if(isset($_POST['update_profile'])) {
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $update_query = "UPDATE students SET 
                     lastname = '$lastname',
                     firstname = '$firstname',
                     middlename = '$middlename',
                     mobile = '$mobile',
                     email = '$email',
                     address = '$address'
                     WHERE id = '$student_id'";
    
    if(mysqli_query($conn, $update_query)) {
        $_SESSION['user_name'] = $firstname . ' ' . $lastname;
        $success = "Profile updated successfully!";
        // Refresh student data
        $result = mysqli_query($conn, $query);
        $student = mysqli_fetch_assoc($result);
    } else {
        $error = "Error updating profile: " . mysqli_error($conn);
    }
}

// Handle profile picture upload
if(isset($_POST['upload_picture'])) {
    $target_dir = "../assets/uploads/";
    $file_name = "profile_" . $student_id . "_" . time() . ".jpg";
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($_FILES["profile_picture"]["name"], PATHINFO_EXTENSION));
    
    // Check if image file is actual image
    $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $error = "File is not an image.";
        $uploadOk = 0;
    }
    
    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }
    
    if($uploadOk == 1) {
        if(move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $update_pic = "UPDATE students SET profile_picture = '$file_name' WHERE id = '$student_id'";
            mysqli_query($conn, $update_pic);
            $success = "Profile picture uploaded successfully!";
            // Refresh student data
            $result = mysqli_query($conn, $query);
            $student = mysqli_fetch_assoc($result);
        } else {
            $error = "Sorry, there was an error uploading your file.";
        }
    }
}

// Get profile picture path
$profile_pic = "../assets/uploads/" . ($student['profile_picture'] ?? 'default.png');
if(!file_exists($profile_pic) || empty($student['profile_picture'])) {
    $profile_pic = "https://ui-avatars.com/api/?background=0a2c3d&color=fff&size=150&name=" . urlencode($student['firstname'] . '+' . $student['lastname']);
}

include '../includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Left Column - Profile Picture -->
        <div class="col-md-4">
            <div class="card border-0 shadow-lg text-center">
                <div class="card-body py-5">
                    <div class="profile-image-container mb-4">
                        <img src="<?php echo $profile_pic; ?>" 
                             alt="Profile Picture" 
                             class="rounded-circle img-fluid"
                             style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #0a2c3d;">
                    </div>
                    
                    <h4><?php echo $student['firstname'] . ' ' . $student['lastname']; ?></h4>
                    <p class="text-muted"><?php echo $student['id_number']; ?></p>
                    <p class="text-muted"><?php echo $student['course']; ?> - Year <?php echo $student['year_level']; ?></p>
                    
                    <button type="button" class="btn btn-outline-primary mt-3" data-bs-toggle="modal" data-bs-target="#uploadModal">
                        <i class="fas fa-camera me-2"></i>Change Profile Picture
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Profile Details -->
        <div class="col-md-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent py-3">
                    <h4 class="mb-0" style="color: #0a2c3d;">
                        <i class="fas fa-user-circle me-2"></i>
                        My Profile
                    </h4>
                </div>
                <div class="card-body">
                    
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Number</label>
                                <input type="text" class="form-control" value="<?php echo $student['id_number']; ?>" readonly>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo $student['email']; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="lastname" value="<?php echo $student['lastname']; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="firstname" value="<?php echo $student['firstname']; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" name="middlename" value="<?php echo $student['middlename']; ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number</label>
                                <input type="tel" class="form-control" name="mobile" value="<?php echo $student['mobile']; ?>" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Course</label>
                                <input type="text" class="form-control" value="<?php echo $student['course']; ?>" readonly>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Year Level</label>
                                <input type="text" class="form-control" value="<?php echo $student['year_level']; ?> Year" readonly>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Section</label>
                                <input type="text" class="form-control" value="<?php echo $student['section'] ?: 'Not assigned'; ?>" readonly>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2" required><?php echo $student['address']; ?></textarea>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" name="update_profile" class="btn btn-primary px-4" style="background-color: #0a2c3d;">
                                    <i class="fas fa-save me-2"></i>Update Profile
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Profile Picture Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #0a2c3d; color: white;">
                <h5 class="modal-title">Upload Profile Picture</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="preview" src="<?php echo $profile_pic; ?>" 
                             class="rounded-circle mb-3"
                             style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #0a2c3d;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Choose Image</label>
                        <input type="file" class="form-control" name="profile_picture" accept="image/*" required onchange="previewImage(this)">
                    </div>
                    <small class="text-muted">Supported formats: JPG, PNG, GIF. Max size: 2MB</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="upload_picture" class="btn btn-primary" style="background-color: #0a2c3d;">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<style>
.profile-image-container {
    position: relative;
    display: inline-block;
}
.profile-image-container:hover .edit-icon {
    display: block;
}
.rounded-circle {
    border-radius: 50% !important;
}
</style>

<?php include '../includes/footer.php'; ?>