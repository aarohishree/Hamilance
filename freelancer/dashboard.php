<?php include 'config.php'; 
$freelancer_id = $_SESSION['freelancer_id'];

// Fetch REAL freelancer stats
$stmt = $pdo->prepare("SELECT COUNT(*) as total_services FROM Service WHERE FreelancerID = ?");
$stmt->execute([$freelancer_id]);
$total_services = $stmt->fetchColumn();

// Fetch REAL jobs applied count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM JobFreelancers WHERE FreelancerID = ?");
$stmt->execute([$freelancer_id]);
$jobs_applied = $stmt->fetchColumn();

// Fetch pending payments for this freelancer
$stmt = $pdo->prepare("SELECT COUNT(*) FROM Payment p 
                       JOIN JobRequest jr ON p.JobID = jr.JobID
                       JOIN JobFreelancers jf ON jr.JobID = jf.JobID
                       WHERE jf.FreelancerID = ? AND p.Status = 'pending'");
$stmt->execute([$freelancer_id]);
$pending_payments = $stmt->fetchColumn();

// Fetch open jobs
$open_jobs = $pdo->query("SELECT JobID, Title, Budget, Deadline 
                         FROM JobRequest 
                         WHERE Status = 'open' 
                         ORDER BY JobID DESC LIMIT 5");
$jobs_list = $open_jobs->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Freelancer Dashboard - Hamilance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../Design.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <div class="freelancer-sidebar d-flex flex-column text-white p-4 d-none d-lg-flex">
        <div class="mb-5">
            <h3 class="h4 mb-4">👨‍💻 Freelancer Panel</h3>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-white active sidebar-nav-link"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a href="add_service.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-plus-circle me-2"></i>Add Service</a></li>
                <li class="nav-item"><a href="my_services.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-list me-2"></i>My Services</a></li>
                <li class="nav-item"><a href="view_jobs.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-briefcase me-2"></i>Browse Jobs</a></li>
                <li class="nav-item"><a href="confirm_payment.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-credit-card me-2"></i>Confirm Payments (<?= $pending_payments ?>)</a></li>
                <li class="nav-item mt-auto"><a href="logout.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="freelancer-main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse d-lg-none" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a href="dashboard.php" class="nav-link active">Dashboard</a></li>
                        <li class="nav-item"><a href="add_service.php" class="nav-link">Add Service</a></li>
                        <li class="nav-item"><a href="my_services.php" class="nav-link">My Services</a></li>
                        <li class="nav-item"><a href="view_jobs.php" class="nav-link">Browse Jobs</a></li>
                        <li class="nav-item"><a href="confirm_payment.php" class="nav-link">Confirm Payments (<?= $pending_payments ?>)</a></li>
                        <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
                    </ul>
                </div>
                <div class="ms-auto">
                    <span class="navbar-text navbar-text-dashboard">Welcome, Freelancer #<?= $freelancer_id ?> | Payments: <?= $pending_payments ?> Pending</span>
                </div>
            </div>
        </nav>

        <!-- Stats Cards -->
        <div class="row mb-5">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-tools stats-icon text-success"></i>
                        <h3 class="stats-number"><?= $total_services ?></h3>
                        <p class="stats-label">Total Services</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-briefcase stats-icon text-primary"></i>
                        <h3 class="stats-number"><?= $jobs_applied ?></h3>
                        <p class="stats-label">Jobs Applied</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-clock stats-icon text-warning"></i>
                        <h3 class="stats-number"><?= count($jobs_list) ?></h3>
                        <p class="stats-label">Open Jobs Available</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stats-card h-100 <?= $pending_payments > 0 ? 'payment-card-warning' : '' ?>">
                    <div class="card-body text-center">
                        <i class="fas fa-credit-card stats-icon <?= $pending_payments > 0 ? 'stats-icon-warning' : 'text-info' ?>"></i>
                        <h3 class="stats-number"><?= $pending_payments ?></h3>
                        <p class="stats-label">Pending Payments</p>
                        <?php if ($pending_payments > 0): ?>
                            <a href="confirm_payment.php" class="btn btn-confirm-payments btn-sm mt-2">Confirm Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Open Jobs -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card jobs-list-card">
                    <div class="card-header jobs-list-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i>New Job Opportunities</h5>
                        <a href="view_jobs.php" class="btn btn-outline-light btn-sm">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($jobs_list)): ?>
                            <p class="text-muted text-center py-5 mb-0">No open jobs right now. Check back later!</p>
                        <?php else: ?>
                            <?php foreach ($jobs_list as $job): ?>
                                <div class="job-item job-item-hover">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="job-title mb-1"><?= htmlspecialchars($job['Title']) ?></h6>
                                            <div class="job-details">
                                                <i class="fas fa-dollar-sign me-1 text-success"></i>$<?= number_format($job['Budget'], 2) ?> 
                                                | Due: <?= date('M j', strtotime($job['Deadline'])) ?>
                                            </div>
                                        </div>
                                        <a href="view_jobs.php" class="btn btn-outline-success btn-sm">View Jobs</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="add_service.php" class="btn btn-success action-btn shadow-lg h-100">
                    <i class="fas fa-plus-circle action-icon"></i>
                    <h4 class="action-title">Add New Service</h4>
                    <p class="action-subtitle">Showcase your skills to clients</p>
                </a>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="view_jobs.php" class="btn btn-outline-success action-btn shadow-lg h-100">
                    <i class="fas fa-search action-icon"></i>
                    <h4 class="action-title">Browse All Jobs</h4>
                    <p class="action-subtitle">Find projects matching your skills</p>
                </a>
            </div>
            <?php if ($pending_payments > 0): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="confirm_payment.php" class="btn btn-warning action-btn shadow-lg h-100 btn-confirm-payments">
                    <i class="fas fa-credit-card action-icon"></i>
                    <h4 class="action-title">Confirm Payments (<?= $pending_payments ?>)</h4>
                    <p class="action-subtitle">Mark payments you've received</p>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
