<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hamilance - Freelancing Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="Design.css" rel="stylesheet">
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="hero-content">
                        <h1 class="hero-title mb-4">
                            <i class="fas fa-briefcase me-3"></i>
                            Hamilance
                        </h1>
                        <p class="hero-subtitle lead">
                            Connect with top freelancers or find your next big project. 
                            Work happens here.
                        </p>
                        
                        <div class="cta-buttons">
                            <a href="./auth/client_register.php" class="btn btn-custom btn-client">
                                <i class="fas fa-user-tie"></i>
                                I'm a Client
                            </a>
                            <a href="./auth/freelancer_register.php" class="btn btn-custom btn-freelancer">
                                <i class="fas fa-user-cog"></i>
                                I'm a Freelancer
                            </a>
                        </div>
                        
                        <div class="login-links">
                            <p class="text-center">
                                👇 Already have an account?
                            </p>
                            <div class="d-flex flex-wrap justify-content-center gap-3 mt-3">
                                <a href="./auth/client_login.php" class="btn btn-login-sm">
                                    <i class="fas fa-sign-in-alt me-2"></i>Client Login
                                </a>
                                <a href="./auth/freelancer_login.php" class="btn btn-login-sm">
                                    <i class="fas fa-sign-in-alt me-2"></i>Freelancer Login
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon text-primary">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h4 class="h4 fw-bold mb-3">Post Jobs</h4>
                        <p>Describe your project and budget. Top freelancers will apply to work with you.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon text-success">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h4 class="h4 fw-bold mb-3">Offer Services</h4>
                        <p>Showcase your skills and experience. Get hired for projects that match your expertise.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon text-info">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h4 class="h4 fw-bold mb-3">Secure Payments</h4>
                        <p>Safe payment system. Pay only when you're satisfied with the completed work.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
