<?php 
session_start();
include 'includes/header.php'; 

// Check if registration was successful
if(!isset($_SESSION['registered_id']) && !isset($_SESSION['success_message'])) {
    header("Location: register.php");
    exit();
}

$id_number = $_SESSION['registered_id'] ?? '';
unset($_SESSION['registered_id']);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg text-center">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                    </div>
                    
                    <h3 class="mb-3" style="color: #0a2c3d;">Registration Successful!</h3>
                    
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $_SESSION['success_message'] ?? 'Your account has been created successfully.'; ?>
                        <?php unset($_SESSION['success_message']); ?>
                    </div>
    
                    
                    <div class="mt-4">
                        <a href="login.php" class="btn btn-primary px-4 me-2" 
                           style="background-color: #0a2c3d; border-color: #0a2c3d;">
                            <i class="fas fa-sign-in-alt me-2"></i>Go to Login
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>