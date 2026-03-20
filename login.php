<?php 
session_start();
include 'includes/header.php'; 
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent border-0 pt-4 text-center">
                    <i class="fas fa-user-graduate fa-4x mb-3" style="color: #0a2c3d;"></i>
                    <h3 style="color: #0a2c3d;">Student Login</h3>
                    <p class="text-muted">Enter your credentials to access the system</p>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Display login errors -->
                    <?php if(isset($_SESSION['login_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php 
                                echo $_SESSION['login_error'];
                                unset($_SESSION['login_error']);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form action="auth.php" method="POST">
                        <input type="hidden" name="login_type" value="user">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Number</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: #0a2c3d; color: white;">
                                    <i class="fas fa-id-card"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" 
                                       name="idnumber" placeholder="Enter your ID number" required>
                            </div>
                            <small class="text-muted">Example: 2024-0001</small>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: #0a2c3d; color: white;">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control form-control-lg" 
                                       name="password" placeholder="Enter your password" required>
                            </div>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-3 mb-3" 
                                style="background-color: #0a2c3d; border-color: #0a2c3d;">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                        
                        <div class="text-center">
                            <p class="mb-2">
                                <a href="register.php" class="text-decoration-none" style="color: #0a2c3d;">
                                    <i class="fas fa-user-plus me-1"></i>Create new account
                                </a>
                            </p>
                            <p class="mb-0">
                                <a href="admin_login.php" class="text-decoration-none" style="color: #6c757d;">
                                    <i class="fas fa-user-shield me-1"></i>Admin Login
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>