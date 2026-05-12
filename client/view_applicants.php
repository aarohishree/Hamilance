<?php include 'config.php'; 
$client_id = $_SESSION['client_id'];

// Fetch client's jobs with freelancer count
$stmt = $pdo->prepare("SELECT jr.*, 
                              (SELECT COUNT(*) FROM JobFreelancers jf WHERE jf.JobID = jr.JobID) as freelancer_count
                       FROM JobRequest jr 
                       WHERE jr.ClientID = ? 
                       ORDER BY jr.JobID DESC");
$stmt->execute([$client_id]);
$jobs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Jobs - Hamilance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../Design.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar (Client Blue Theme) -->
    <div class="client-sidebar d-flex flex-column text-white p-4 d-none d-lg-flex">
        <div class="mb-5">
            <h3 class="h4 mb-4">👨‍💼 Client Panel</h3>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a href="post_job.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-plus-circle me-2"></i>Post New Job</a></li>
                <li class="nav-item"><a href="view_jobs.php" class="nav-link text-white active sidebar-nav-link"><i class="fas fa-list me-2"></i>My Jobs</a></li>
                <li class="nav-item"><a href="make_payment.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-dollar-sign me-2"></i>Payments</a></li>
                <li class="nav-item mt-auto"><a href="logout.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="client-main-content">
        <!-- Mobile Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 d-lg-none">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                        <li class="nav-item"><a href="post_job.php" class="nav-link">Post Job</a></li>
                        <li class="nav-item"><a href="view_jobs.php" class="nav-link active">My Jobs</a></li>
                        <li class="nav-item"><a href="make_payment.php" class="nav-link">Payments</a></li>
                        <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
                    </ul>
                </div>
                <span class="navbar-text navbar-text-jobs ms-auto">
                    Client #<?= $client_id ?> | <strong><?= count($jobs) ?></strong> Jobs
                </span>
            </div>
        </nav>

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="jobs-header mb-0">
                📋 My Jobs <span class="jobs-count">(<?= count($jobs) ?>)</span>
            </h2>
            <a href="post_job.php" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Post New Job
            </a>
        </div>

        <?php if (empty($jobs)): ?>
            <!-- Empty State -->
            <div class="no-jobs-container">
                <i class="fas fa-briefcase no-jobs-icon"></i>
                <h3 class="text-muted mb-3">No jobs posted yet</h3>
                <p class="text-muted lead">Post your first job to attract freelancers!</p>
                <a href="post_job.php" class="btn btn-primary btn-lg">Post Your First Job</a>
            </div>
        <?php else: ?>
            <!-- Jobs Grid -->
            <div class="row g-4">
                <?php foreach ($jobs as $job): ?>
                    <div class="col-xl-4 col-lg-6">
                        <div class="card job-card h-100">
                            <!-- Job Header: Title + Status -->
                            <div class="card-header job-card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0"><?= htmlspecialchars($job['Title']) ?></h5>
                                <span class="badge job-status-badge bg-<?= $job['Status'] == 'open' ? 'warning-custom' : 'success-custom' ?>">
                                    <?= ucfirst($job['Status']) ?>
                                </span>
                            </div>

                            <!-- Job Details -->
                            <div class="card-body">
                                <p class="job-description-preview"><?= htmlspecialchars(substr($job['Description'], 0, 100)) ?>...</p>
                                
                                <ul class="list-unstyled job-details-list mb-3">
                                    <li><i class="fas fa-dollar-sign me-1 text-success"></i>$<?= number_format($job['Budget'], 2) ?></li>
                                    <li><i class="fas fa-calendar-alt me-1"></i><?= date('M j, Y', strtotime($job['Deadline'])) ?></li>
                                    <li><i class="fas fa-users me-1"></i><?= $job['freelancer_count'] ?> freelancers applied</li>
                                </ul>

                                <!-- View Applicants Button -->
                                <?php if ($job['freelancer_count'] > 0): ?>
                                    <a href="view_applicants.php?job_id=<?= $job['JobID'] ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>View Applicants (<?= $job['freelancer_count'] ?>)
                                    </a>
                                <?php endif; ?>
                            </div>

                            <!-- Job Footer: Actions -->
                            <div class="card-footer job-footer">
                                <?php if ($job['Status'] == 'open'): ?>
                                    <div class="btn-group w-100">
                                        <a href="mark_job_complete.php?id=<?= $job['JobID'] ?>" 
                                           class="btn btn-outline-success w-100" 
                                           onclick="return confirm('Mark Job #<?= $job['JobID'] ?> - <?= htmlspecialchars($job['Title']) ?> as completed? This will enable payments. Continue?')">
                                            <i class="fas fa-check me-1"></i>Mark Complete
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
