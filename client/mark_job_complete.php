<?php include 'config.php'; 
$client_id = $_SESSION['client_id'];
$message = '';

// Handle mark complete request
if (!isset($_GET['id'])) {
    header('Location: view_jobs.php');
    exit;
}
$job_id = (int)$_GET['id'];

// Verify job belongs to client and is open
$stmt = $pdo->prepare("SELECT Title, Status FROM JobRequest WHERE JobID = ? AND ClientID = ?");
$stmt->execute([$job_id, $client_id]);
$job = $stmt->fetch();

if (!$job || $job['Status'] != 'open') {
    $message = '<div class="alert alert-danger">Invalid job or already completed!</div>';
} else {
    // Mark job as completed
    $stmt = $pdo->prepare("UPDATE JobRequest SET Status = 'completed' WHERE JobID = ?");
    $stmt->execute([$job_id]);
    
    // Optional: Get first applicant for auto-assignment (or keep manual)
    $stmt = $pdo->prepare("SELECT FreelancerID FROM JobFreelancers WHERE JobID = ? LIMIT 1");
    $stmt->execute([$job_id]);
    $freelancer = $stmt->fetch();
    
    if ($freelancer) {
        $message = '<div class="alert alert-success">
            Job "' . htmlspecialchars($job['Title']) . '" marked as completed! 
            Ready for payment. <a href="make_payment.php" class="btn btn-success btn-sm">Make Payment Now</a>
        </div>';
    } else {
        $message = '<div class="alert alert-success">
            Job "' . htmlspecialchars($job['Title']) . '" marked as completed! 
            <a href="make_payment.php" class="btn btn-success btn-sm">Make Payment</a>
        </div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Job Status Updated - Hamilance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../Design.css" rel="stylesheet">
</head>
<body>
    <div class="job-complete-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card job-complete-card">
                        <div class="card-body job-complete-card-body">
                            <div class="mb-5">
                                <i class="fas fa-check-circle success-icon"></i>
                                <h2 class="complete-title">Job Updated!</h2>
                                <p class="complete-subtitle">Status changed to "Completed"</p>
                            </div>
                            
                            <?= $message ?>
                            
                            <div class="mt-5">
                                <a href="view_jobs.php" class="btn btn-primary-complete btn-lg btn-complete px-5 me-3">
                                    <i class="fas fa-list me-2"></i>View All Jobs
                                </a>
                                <a href="dashboard.php" class="btn btn-secondary-complete btn-lg btn-complete px-5">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
