<?php 
session_start();
include 'includes/header.php'; 

// Get form data from session if there was an error
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : array();
$errors = isset($_SESSION['registration_errors']) ? $_SESSION['registration_errors'] : array();

// Clear session data
unset($_SESSION['form_data']);
unset($_SESSION['registration_errors']);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent border-0 pt-4 text-center">
                    <i class="fas fa-user-plus fa-4x mb-3" style="color: #0a2c3d;"></i>
                    <h3 style="color: #0a2c3d;">Student Registration</h3>
                    <p class="text-muted">Please fill in all required fields to create your account</p>
                </div>
                
                <!-- Display Errors -->
                <?php if(!empty($errors)): ?>
                    <div class="alert alert-danger mx-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <div class="card-body p-4">
                    <form action="register_process.php" method="POST">
                        <div class="row">
                            <h5 class="mb-3" style="color: #0a2c3d;">Personal Information</h5>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="idnumber" 
                                       value="<?php echo htmlspecialchars($form_data['idnumber'] ?? ''); ?>" 
                                       placeholder="e.g., 2024-0001" required>
                                <small class="text-muted">Format: Year-Number (2024-0001)</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="lastname" 
                                       value="<?php echo htmlspecialchars($form_data['lastname'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="firstname" 
                                       value="<?php echo htmlspecialchars($form_data['firstname'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" name="middlename" 
                                       value="<?php echo htmlspecialchars($form_data['middlename'] ?? ''); ?>" 
                                       placeholder="(Optional)">
                            </div>
                            
                            <h5 class="mb-3 mt-3" style="color: #0a2c3d;">Contact Information</h5>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="mobile" 
                                       value="<?php echo htmlspecialchars($form_data['mobile'] ?? ''); ?>" 
                                       placeholder="e.g., 09123456789" required>
                                <small class="text-muted">Philippine mobile number format</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" 
                                       placeholder="yourname@ccs.edu" required>
                            </div>
                            
                            <h5 class="mb-3 mt-3" style="color: #0a2c3d;">Academic Information</h5>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Course <span class="text-danger">*</span></label>
                                <select class="form-select" name="course" required>
                                    <option value="">Select Course</option>
                                    <option value="BSCS" <?php echo (isset($form_data['course']) && $form_data['course'] == 'BSCS') ? 'selected' : ''; ?>>
                                        BS Computer Science
                                    </option>
                                    <option value="BSIT" <?php echo (isset($form_data['course']) && $form_data['course'] == 'BSIT') ? 'selected' : ''; ?>>
                                        BS Information Technology
                                    </option>
                                    <option value="BSIS" <?php echo (isset($form_data['course']) && $form_data['course'] == 'BSIS') ? 'selected' : ''; ?>>
                                        BS Information Systems
                                    </option>
                                    <option value="BSCS-Cyber" <?php echo (isset($form_data['course']) && $form_data['course'] == 'BSCS-Cyber') ? 'selected' : ''; ?>>
                                        BS Cybersecurity
                                    </option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Year Level <span class="text-danger">*</span></label>
                                <select class="form-select" name="year_level" required>
                                    <option value="">Select Year</option>
                                    <?php for($i = 1; $i <= 4; $i++): ?>
                                        <option value="<?php echo $i; ?>" 
                                            <?php echo (isset($form_data['year_level']) && $form_data['year_level'] == $i) ? 'selected' : ''; ?>>
                                            <?php echo $i; ?><?php echo $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th')); ?> Year
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Section</label>
                                <input type="text" class="form-control" name="section" 
                                       value="<?php echo htmlspecialchars($form_data['section'] ?? ''); ?>" 
                                       placeholder="e.g., A">
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="address" rows="2" required><?php echo htmlspecialchars($form_data['address'] ?? ''); ?></textarea>
                            </div>
                            
                            <h5 class="mb-3 mt-3" style="color: #0a2c3d;">Account Security</h5>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required>
                                <small class="text-muted">Minimum 8 characters with letters and numbers</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" style="color: #0a2c3d;">Terms and Conditions</a> and 
                                        <a href="#" style="color: #0a2c3d;">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 py-3" 
                                        style="background-color: #0a2c3d; border-color: #0a2c3d;">
                                    <i class="fas fa-user-plus me-2"></i>Register
                                </button>
                            </div>
                            
                            <div class="col-12 text-center mt-3">
                                <p>Already have an account? <a href="login.php" style="color: #0a2c3d;">Login here</a></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>