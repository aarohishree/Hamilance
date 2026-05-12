<?php include 'config.php'; 
$client_id = $_SESSION['client_id'];
$message = '';

if ($_POST) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $budget = $_POST['budget'];
    $deadline = $_POST['deadline'];
    
    $stmt = $pdo->prepare("INSERT INTO JobRequest (Title, Description, Budget, Deadline, ClientID, Status) VALUES (?, ?, ?, ?, ?, 'open')");
    $stmt->execute([$title, $description, $budget, $deadline, $client_id]);
    $message = '<div class="alert alert-success">Job posted successfully!</div>';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Post Job - Hamilance</title>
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
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a href="post_job.php" class="nav-link text-white active sidebar-nav-link"><i class="fas fa-plus-circle me-2"></i>Post New Job</a></li>
                <li class="nav-item"><a href="view_jobs.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-list me-2"></i>My Jobs</a></li>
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
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="post_job.php" class="nav-link active">Post Job</a></li>
                    <li class="nav-item"><a href="view_jobs.php" class="nav-link">My Jobs</a></li>
                </ul>
                <a href="logout.php" class="btn btn-outline-danger ms-auto">Logout</a>
            </div>
        </nav>

        <h2 class="post-job-header">📝 Post New Job</h2>
        
        <?= $message ?? '' ?>
        
        <div class="card post-job-card">
            <div class="card-body post-job-card-body">
                <form method="POST">
                    <div class="row job-form-grid">
                        <div class="col-md-8">
                            <div class="mb-4">
                                <label class="job-form-label">Job Title</label>
                                <input type="text" class="form-control form-control-lg job-form-control" name="title" required>
                            </div>
                            <div class="mb-4">
                                <label class="job-form-label">Description</label>
                                <textarea class="form-control job-textarea job-form-control" name="description" rows="6" required 
                                          placeholder="Describe your project requirements, skills needed, deliverables, and any other important details..."></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label class="job-form-label">Budget ($)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" min="0.01" class="form-control form-control-lg job-form-control" name="budget" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="job-form-label">Deadline</label>
                                <input type="date" class="form-control form-control-lg job-form-control" name="deadline" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-success btn-lg btn-post-job px-5">
                            <i class="fas fa-paper-plane me-2"></i>Post Job
                        </button>
                        <a href="dashboard.php" class="btn btn-cancel-job btn-lg px-5">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
