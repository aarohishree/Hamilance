<?php include 'config.php'; 
$freelancer_id = $_SESSION['freelancer_id'];
$message = '';

// Handle job application
if ($_POST && isset($_POST['apply_job'])) {
    $job_id = $_POST['job_id'];
    
    try {
        // Check if already applied
        $check = $pdo->prepare("SELECT * FROM JobFreelancers WHERE JobID = ? AND FreelancerID = ?");
        $check->execute([$job_id, $freelancer_id]);
        
        if (!$check->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO JobFreelancers (JobID, FreelancerID) VALUES (?, ?)");
            $stmt->execute([$job_id, $freelancer_id]);
            $message = '<div class="alert alert-success">Application sent successfully! 🎉</div>';
        } else {
            $message = '<div class="alert alert-warning">You have already applied to this job!</div>';
        }
    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger">Error applying to job</div>';
    }
}

// Fetch all open jobs with client info
$stmt = $pdo->query("SELECT jr.*, c.Username as client_name 
                     FROM JobRequest jr 
                     JOIN Client c ON jr.ClientID = c.ClientID 
                     WHERE jr.Status = 'open' 
                     ORDER BY jr.JobID DESC");
$jobs = $stmt->fetchAll();

// Fetch applied jobs for this freelancer
$applied_stmt = $pdo->prepare("SELECT jr.JobID FROM JobRequest jr 
                               JOIN JobFreelancers jf ON jr.JobID = jf.JobID 
                               WHERE jf.FreelancerID = ? AND jr.Status = 'open'");
$applied_stmt->execute([$freelancer_id]);
$applied_jobs = $applied_stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Browse Jobs - Hamilance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../Design.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar (Freelancer Green Theme) -->
    <div class="freelancer-sidebar d-flex flex-column text-white p-4 d-none d-lg-flex">
        <div class="mb-5">
            <h3 class="h4 mb-4">👨‍💻 Freelancer Panel</h3>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a href="add_service.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-plus-circle me-2"></i>Add Service</a></li>
                <li class="nav-item"><a href="my_services.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-list me-2"></i>My Services</a></li>
                <li class="nav-item"><a href="view_jobs.php" class="nav-link text-white active sidebar-nav-link"><i class="fas fa-briefcase me-2"></i>Browse Jobs (<?= count($jobs) ?>)</a></li>
                <li class="nav-item"><a href="confirm_payment.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-credit-card me-2"></i>Confirm Payments</a></li>
                <li class="nav-item mt-auto"><a href="logout.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="freelancer-main-content">
        <!-- Mobile Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 d-lg-none">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="view_jobs.php" class="nav-link active">Browse Jobs (<?= count($jobs) ?>)</a></li>
                </ul>
                <div class="navbar-text navbar-text-jobs ms-auto">
                    <strong><?= count($jobs) ?></strong> Open Jobs
                </div>
            </div>
        </nav>

        <!-- Header + Stats -->
        <div class="row jobs-header-row mb-5">
            <div class="col">
                <h2 class="jobs-main-title mb-1">💼 Open Job Opportunities</h2>
                <p class="jobs-subtitle"><?= count($jobs) ?> jobs available - Apply to jobs that match your skills</p>
            </div>
            <div class="col-auto">
                <span class="badge applied-badge"><?= count($applied_jobs) ?> Applied</span>
            </div>
        </div>

        <?= $message ?? '' ?>

        <!-- Jobs List -->
        <?php if (empty($jobs)): ?>
            <div class="no-jobs-container">
                <i class="fas fa-briefcase no-jobs-icon"></i>
                <h3 class="text-muted mb-3">No open jobs right now</h3>
                <p class="text-muted lead">Check back later for new opportunities!</p>
                <a href="dashboard.php" class="btn btn-success btn-lg mt-3">← Back to Dashboard</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($jobs as $job): 
                    $is_applied = in_array($job['JobID'], $applied_jobs);
                ?>
                    <div class="col-lg-6 col-xl-4">
                        <div class="card job-card shadow h-100 <?= $is_applied ? 'applied' : '' ?>">
                            <div class="card-header job-card-header">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="job-title mb-0 flex-grow-1"><?= htmlspecialchars($job['Title']) ?></h5>
                                    <span class="badge job-budget-badge">$<?= number_format($job['Budget'], 2) ?></span>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    <i class="fas fa-user me-1"></i>Posted by <strong><?= htmlspecialchars($job['client_name']) ?></strong>
                                </small>
                            </div>
                            <div class="card-body">
                                <p class="job-description-preview"><?= htmlspecialchars(substr($job['Description'], 0, 120)) ?>...</p>
                                <ul class="list-unstyled job-details-list">
                                    <li><i class="fas fa-calendar-alt me-1"></i><?= date('M j, Y', strtotime($job['Deadline'])) ?></li>
                                    <li><i class="fas fa-info-circle me-1"></i>Job ID: #<?= $job['JobID'] ?></li>
                                </ul>
                            </div>
                            <div class="card-footer job-footer">
                                <?php if ($is_applied): ?>
                                    <button class="btn btn-secondary w-100 btn-applied" disabled>
                                        <i class="fas fa-check-circle me-2"></i>Applied ✓
                                    </button>
                                <?php else: ?>
                                    <form method="POST">
                                        <input type="hidden" name="job_id" value="<?= $job['JobID'] ?>">
                                        <input type="hidden" name="apply_job" value="1">
                                        <button type="submit" class="btn btn-apply-job btn-lg">
                                            <i class="fas fa-paper-plane me-2"></i>Apply Now
                                        </button>
                                    </form>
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
