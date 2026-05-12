<?php include 'config.php'; 
$client_id = $_SESSION['client_id'];

// Fetch client jobs summary
$stmt = $pdo->prepare("SELECT COUNT(*) as total_jobs, 
                              SUM(CASE WHEN Status='open' THEN 1 ELSE 0 END) as open_jobs,
                              SUM(CASE WHEN Status='completed' THEN 1 ELSE 0 END) as completed_jobs
                       FROM JobRequest WHERE ClientID = ?");
$stmt->execute([$client_id]);
$stats = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard - Hamilance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../Design.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <div class="client-sidebar d-flex flex-column text-white p-4 d-none d-lg-flex">
        <div class="mb-5">
            <h3 class="h4 mb-4">👨‍💼 Client Panel</h3>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-white active sidebar-nav-link"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a href="post_job.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-plus-circle me-2"></i>Post New Job</a></li>
                <li class="nav-item"><a href="view_jobs.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-list me-2"></i>My Jobs</a></li>
                <li class="nav-item"><a href="make_payment.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-dollar-sign me-2"></i>Payments</a></li>
                <li class="nav-item mt-auto"><a href="logout.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="client-main-content">
        <!-- Mobile Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse d-lg-none" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a href="dashboard.php" class="nav-link active">Dashboard</a></li>
                        <li class="nav-item"><a href="post_job.php" class="nav-link">Post Job</a></li>
                        <li class="nav-item"><a href="view_jobs.php" class="nav-link">My Jobs</a></li>
                        <li class="nav-item"><a href="make_payment.php" class="nav-link">Payments</a></li>
                        <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
                    </ul>
                </div>
                <div class="ms-auto">
                    <span class="navbar-text navbar-text-welcome">Welcome, Client #<?= $client_id ?></span>
                </div>
            </div>
        </nav>

        <!-- Stats Cards -->
        <div class="row mb-5">
            <div class="col-md-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-briefcase stats-icon text-primary"></i>
                        <h3 class="stats-number"><?= $stats['total_jobs'] ?></h3>
                        <p class="stats-label">Total Jobs Posted</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-clock stats-icon text-warning"></i>
                        <h3 class="stats-number"><?= $stats['open_jobs'] ?></h3>
                        <p class="stats-label">Open Jobs</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle stats-icon text-success"></i>
                        <h3 class="stats-number"><?= $stats['completed_jobs'] ?></h3>
                        <p class="stats-label">Completed Jobs</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <a href="post_job.php" class="btn btn-primary action-btn shadow-lg">
                    <i class="fas fa-plus-circle action-icon text-white"></i>
                    <h4 class="action-title text-white">Post New Job</h4>
                    <p class="action-subtitle">Create job request with budget & deadline</p>
                </a>
            </div>
            <div class="col-md-6 mb-4">
                <a href="view_jobs.php" class="btn btn-outline-primary action-btn shadow-lg">
                    <i class="fas fa-list action-icon"></i>
                    <h4 class="action-title">View My Jobs</h4>
                    <p class="action-subtitle">Manage applications & job status</p>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
