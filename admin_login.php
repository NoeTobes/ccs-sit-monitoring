<?php 
session_start();
include 'includes/header.php'; 
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-shield fa-4x" style="color: #0a2c3d;"></i>
                        <h3 class="mt-3">Admin Login</h3>
                    </div>
                    
                    <?php if(isset($_SESSION['login_error'])): ?>
                        <div class="alert alert-danger">
                            <?php 
                                echo $_SESSION['login_error']; 
                                unset($_SESSION['login_error']);
                            ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="admin_auth.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Admin ID</label>
                            <input type="text" class="form-control form-control-lg" name="admin_id" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control form-control-lg" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2" style="background-color: #0a2c3d;">
                            Login
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <a href="login.php">Student Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>