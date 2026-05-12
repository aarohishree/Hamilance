<?php
include '../db/config.php';
$message = '';

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];
    $hourly_rate = $_POST['hourly_rate'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO Freelancer (Name, Email, Skills, Experience, HourlyRate, PasswordHashed) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $skills, $experience, $hourly_rate, $password]);
        $message = '<div class="alert alert-success">Freelancer account created successfully! <a href="freelancer_login.php">Login here</a></div>';
    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger">Error: Email already exists or invalid data</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Freelancer Register - Hamilance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="../Design.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center p-4 register-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-body register-card-body">
                        <div class="register-header">
                            <h1 class="register-title">👨‍💻 Freelancer Registration</h1>
                            <p class="register-subtitle">Complete your profile to start offering services</p>
                        </div>
                        
                        <?= $message ?? '' ?>
                        
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Full Name</label>
                                    <input type="text" class="form-control form-control-lg" name="name" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="email" class="form-control form-control-lg" name="email" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Skills <span class="skill-hint">(e.g., PHP, JavaScript, Design)</span></label>
                                <input type="text" class="form-control form-control-lg" name="skills" placeholder="List your skills separated by commas" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Experience <span class="experience-hint">(years or description)</span></label>
                                <textarea class="form-control" rows="2" name="experience" placeholder="2+ years in web development, specialized in Laravel..." required></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Hourly Rate ($)</label>
                                    <input type="number" step="0.01" min="0" class="form-control form-control-lg" name="hourly_rate" placeholder="25.00" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Password</label>
                                    <input type="password" class="form-control form-control-lg" name="password" required minlength="6">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-bold btn-register">
                                <i class="fas fa-user-plus me-2"></i>Create Freelancer Account
                            </button>
                        </form>
                        
                        <div class="link-buttons text-center">
                            <a href="freelancer_login.php" class="btn btn-outline-success w-100 mb-3">Already Registered? Login</a>
                            <p class="mb-0"><a href="index.php" class="back-link">← Back to Home</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
