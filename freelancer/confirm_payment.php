<?php include 'config.php';
$client_id = $_SESSION['client_id'];
$message = '';


// Handle payment creation
if ($_POST && isset($_POST['create_payment'])) {
    $job_id = (int)$_POST['job_id'];
    $amount = (float)$_POST['amount'];
   
    // Validate job belongs to client and is completed
    $check_stmt = $pdo->prepare("SELECT Title FROM JobRequest WHERE JobID = ? AND ClientID = ? AND Status = 'completed'");
    $check_stmt->execute([$job_id, $client_id]);
    $job = $check_stmt->fetch();
   
    if (!$job) {
        $message = '<div class="alert alert-danger">Invalid job or job not completed!</div>';
    } elseif ($amount <= 0) {
        $message = '<div class="alert alert-danger">Amount must be greater than 0!</div>';
    } else {
        try {
            // Insert payment (NO TeamID column)
            $stmt = $pdo->prepare("INSERT INTO Payment (Amount, PaymentDate, Status, ClientID, JobID) VALUES (?, NOW(), 'pending', ?, ?)");
            $stmt->execute([$amount, $client_id, $job_id]);
            $payment_id = $pdo->lastInsertId();
            $message = '<div class="alert alert-success">Payment created successfully! <strong>Payment ID: #' . $payment_id . '</strong><br>Job: ' . htmlspecialchars($job['Title']) . '</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Payment creation failed: ' . $e->getMessage() . '</div>';
        }
    }
}


// Fetch completed jobs for payment
$stmt = $pdo->prepare("SELECT * FROM JobRequest WHERE ClientID = ? AND Status = 'completed' ORDER BY JobID DESC");
$stmt->execute([$client_id]);
$completed_jobs = $stmt->fetchAll();


// Fetch payment history
$stmt = $pdo->prepare("SELECT p.*, jr.Title as JobTitle
                       FROM Payment p
                       JOIN JobRequest jr ON p.JobID = jr.JobID
                       WHERE p.ClientID = ?
                       ORDER BY p.PaymentDate DESC LIMIT 10");
$stmt->execute([$client_id]);
$payments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payments - Hamilance</title>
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
                <li class="nav-item"><a href="post_job.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-plus-circle me-2"></i>Post New Job</a></li>
                <li class="nav-item"><a href="view_jobs.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-list me-2"></i>My Jobs</a></li>
                <li class="nav-item"><a href="make_payment.php" class="nav-link text-white active sidebar-nav-link"><i class="fas fa-dollar-sign me-2"></i>Payments</a></li>
                <li class="nav-item mt-auto"><a href="logout.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>


    <!-- Main Content -->
    <div class="client-main-content">
        <!-- Mobile Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 mobile-nav d-lg-none">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="view_jobs.php" class="nav-link">Jobs</a></li>
                    <li class="nav-item"><a href="make_payment.php" class="nav-link active">Payments</a></li>
                </ul>
                <a href="logout.php" class="btn btn-outline-danger ms-auto">Logout</a>
            </div>
        </nav>


        <div class="row">
            <!-- Create Payment Form -->
            <div class="col-lg-8 mb-5">
                <div class="card payment-card h-100">
                    <div class="card-header create-payment-header payment-card-header">
                        <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Create Payment</h3>
                    </div>
                    <div class="card-body">
                        <?= $message ?? '' ?>
                       
                        <?php if (empty($completed_jobs)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-exclamation-triangle no-jobs-icon mb-4"></i>
                                <h4>No completed jobs available</h4>
                                <p class="text-muted">Mark some jobs as completed first in <a href="view_jobs.php">My Jobs</a></p>
                            </div>
                        <?php else: ?>
                            <form method="POST">
                                <input type="hidden" name="create_payment" value="1">
                               
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Select Completed Job</label>
                                    <select class="form-select form-select-lg" name="job_id" required>
                                        <option value="">Choose job to pay for...</option>
                                        <?php foreach ($completed_jobs as $job): ?>
                                            <option value="<?= $job['JobID'] ?>">
                                                <?= htmlspecialchars($job['Title']) ?> (Job #<?= $job['JobID'] ?>)
                                                - Budget: $<?= number_format($job['Budget'], 2) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                               
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Payment Amount ($)</label>
                                    <div class="input-group form-input-group-lg">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" min="0.01" class="form-control form-control-lg"
                                               name="amount" placeholder="0.00" required>
                                    </div>
                                    <div class="form-text">Enter exact payment amount for the job</div>
                                </div>
                               
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-credit-card me-2"></i>Create Payment
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>


            <!-- Payment History -->
            <div class="col-lg-4">
                <div class="card payment-card h-100">
                    <div class="card-header history-header payment-card-header">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Payments (<?= count($payments) ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($payments)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-wallet fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No payment history yet</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($payments as $payment): ?>
                                <div class="payment-item">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1"><?= htmlspecialchars($payment['JobTitle']) ?></h6>
                                            <small class="text-muted">Payment #<?= $payment['PaymentID'] ?></small>
                                        </div>
                                        <div class="text-end">
                                            <div class="payment-amount">$<?= number_format($payment['Amount'], 2) ?></div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted"><?= date('M j, Y g:i A', strtotime($payment['PaymentDate'])) ?></small>
                                        <span class="badge bg-<?= $payment['Status'] == 'paid' ? 'success' : 'warning' ?> payment-status-badge">
                                            <?= ucfirst($payment['Status']) ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>