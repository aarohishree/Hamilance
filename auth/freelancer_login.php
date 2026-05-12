<?php
include '../db/config.php';
$message = '';

if ($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM Freelancer WHERE Email = ?");
    $stmt->execute([$email]);
    $freelancer = $stmt->fetch();
    
    if ($freelancer && password_verify($password, $freelancer['PasswordHashed'])) {
        session_start();
        $_SESSION['freelancer_id'] = $freelancer['FreelancerID'];
        $_SESSION['freelancer_email'] = $freelancer['Email'];
        $_SESSION['freelancer_name'] = $freelancer['Name'];
        header('Location: ../freelancer/dashboard.php');
        exit;
    } else {
        $message = '<div class="alert alert-danger">Invalid email or password</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Freelancer Login - Hamilance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../Design.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center p-4 login-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body login-card-body">
                        <div class="login-header">
                            <h1 class="login-title">👨‍💻 Freelancer Login</h1>
                            <p class="login-subtitle">Access your freelancer dashboard</p>
                        </div>
                        
                        <?= $message ?>
                        
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control form-control-lg" name="email" required>
                            </div>
                            <div class="mb-5">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" class="form-control form-control-lg" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-bold btn-login">
                                Login as Freelancer
                            </button>
                        </form>
                        
                        <div class="link-buttons text-center">
                            <a href="freelancer_register.php" class="btn btn-outline-success w-100 mb-2">Create Freelancer Account</a>
                            <p class="mb-0"><a href="index.php" class="back-link">← Back to Home</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
