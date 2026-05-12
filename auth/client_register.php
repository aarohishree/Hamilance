<?php
include '../db/config.php';
$message = '';

if ($_POST) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO Client (Username, Email, PasswordHashed) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $password]);
        $message = '<div class="alert alert-success">Client account created! <a href="client_login.php">Login here</a></div>';
    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger">Error: Email or username already exists</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Register - Hamilance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../Design.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center p-4 register-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body register-card-body">
                        <div class="register-header">
                            <h1 class="register-title">👨‍💼 Client Registration</h1>
                            <p class="register-subtitle">Post jobs and hire freelancers</p>
                        </div>
                        
                        <?= $message ?>
                        
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" class="form-control form-control-lg" name="username" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control form-control-lg" name="email" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" class="form-control form-control-lg" name="password" required minlength="6">
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold btn-register">Create Client Account</button>
                        </form>
                        
                        <div class="link-buttons text-center">
                            <a href="client_login.php" class="btn btn-outline-primary w-100 mb-3">Have Account? Login</a>
                            <p class="mb-0"><a href="index.php" class="back-link">← Back to Home</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
