<?php 
session_start();
include 'includes/header.php'; 
?>

<!-- Hero Section -->
<div class="jumbotron text-white py-5" style="background: linear-gradient(135deg, #0a2c3d 0%, #1e4a6b 100%); min-height: 80vh;">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-12 text-center">
                <h1 class="display-4 fw-bold">College of Computer Studies</h1>
                <h2 class="h3 mb-4">Sit-in Monitoring System</h2>
                <p class="lead">Online Activities. Blended Learning. Outcomes-Based Teaching & Learning.</p>
                <div class="mt-4">
                    <a href="register.php" class="btn btn-light btn-lg me-2">
                        <i class="fas fa-user-plus me-2"></i>Get Started
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>