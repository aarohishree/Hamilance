<?php include 'config.php'; 
$client_id = $_SESSION['client_id'];
$message = '';

// Handle payment creation
if ($_POST && isset($_POST['create_payment'])) {
    $job_id = (int)$_POST['job_id'];
    $amount = (float)$_POST['amount'];
    $selected_freelancers = isset($_POST['freelancers']) ? $_POST['freelancers'] : [];
    
    // Validate job belongs to client and is completed
    $check_stmt = $pdo->prepare("SELECT Title FROM JobRequest WHERE JobID = ? AND ClientID = ? AND Status = 'completed'");
    $check_stmt->execute([$job_id, $client_id]);
    $job = $check_stmt->fetch();
    
    // NEW: Check if job has applicants
    $applicants_check = $pdo->prepare("SELECT COUNT(*) as count FROM Applications WHERE JobID = ?");
    $applicants_check->execute([$job_id]);
    $applicant_count = $applicants_check->fetchColumn();
    
    if (!$job) {
        $message = '<div class="alert alert-danger">Invalid job or job not completed!</div>';
    } elseif ($applicant_count == 0) {
        $message = '<div class="alert alert-danger">No applicants found for this job! Cannot make payment.</div>';
    } elseif (empty($selected_freelancers)) {
        $message = '<div class="alert alert-danger">Please select at least one applicant to pay!</div>';
    } elseif ($amount <= 0) {
        $message = '<div class="alert alert-danger">Amount must be greater than 0!</div>';
    } else {
        try {
            $success_count = 0;
            foreach ($selected_freelancers as $freelancer_id) {
                $freelancer_id = (int)$freelancer_id;
                
                // Verify freelancer actually applied to this job
                $verify_stmt = $pdo->prepare("SELECT FreelancerID FROM Applications WHERE JobID = ? AND FreelancerID = ?");
                $verify_stmt->execute([$job_id, $freelancer_id]);
                
                if ($verify_stmt->fetch()) {
                    // Create payment for each selected freelancer
                    $stmt = $pdo->prepare("INSERT INTO Payment (Amount, PaymentDate, Status, ClientID, JobID, FreelancerID) VALUES (?, NOW(), 'pending', ?, ?, ?)");
                    $stmt->execute([$amount, $client_id, $job_id, $freelancer_id]);
                    $success_count++;
                }
            }
            
            if ($success_count > 0) {
                $message = '<div class="alert alert-success">Payment created successfully for ' . $success_count . ' freelancer(s)!<br>Job: ' . htmlspecialchars($job['Title']) . '</div>';
            } else {
                $message = '<div class="alert alert-danger">No valid payments could be created!</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Payment creation failed: ' . $e->getMessage() . '</div>';
        }
    }
}

// Fetch completed jobs WITH APPLICANTS ONLY
$stmt = $pdo->prepare("
    SELECT DISTINCT jr.*, 
           (SELECT COUNT(*) FROM Applications a WHERE a.JobID = jr.JobID) as applicant_count
    FROM JobRequest jr
    WHERE jr.ClientID = ? AND jr.Status = 'completed' 
    HAVING applicant_count > 0
    ORDER BY jr.JobID DESC
");
$stmt->execute([$client_id]);
$completed_jobs_with_applicants = $stmt->fetchAll();

// Fetch applicants for selected job (if job_id in session or post)
$job_applicants = [];
if (isset($_POST['job_id']) || isset($_GET['job_id'])) {
    $current_job_id = isset($_POST['job_id']) ? (int)$_POST['job_id'] : (int)$_GET['job_id'];
    
    $stmt = $pdo->prepare("
        SELECT a.FreelancerID, f.FirstName, f.LastName, f.Email
        FROM Applications a
        JOIN Freelancer f ON a.FreelancerID = f.FreelancerID
        WHERE a.JobID = ?
        ORDER BY f.FirstName
    ");
    $stmt->execute([$current_job_id]);
    $job_applicants = $stmt->fetchAll();
}

// Fetch payment history
$stmt = $pdo->prepare("SELECT p.*, jr.Title as JobTitle, f.FirstName, f.LastName 
                       FROM Payment p 
                       JOIN JobRequest jr ON p.JobID = jr.JobID 
                       LEFT JOIN Freelancer f ON p.FreelancerID = f.FreelancerID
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
    <!-- Sidebar (unchanged) -->
    <div class="client-sidebar d-flex flex-column text-white p-4 d-none d-lg-flex">
        <!-- ... sidebar content unchanged ... -->
    </div>

    <!-- Main Content -->
    <div class="client-main-content">
        <!-- Mobile Navbar (unchanged) -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 mobile-nav d-lg-none">
            <!-- ... navbar unchanged ... -->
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
                        
                        <?php if (empty($completed_jobs_with_applicants)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-exclamation-triangle no-jobs-icon mb-4"></i>
                                <h4>No completed jobs with applicants</h4>
                                <p class="text-muted">Post jobs, get applications, then mark as completed</p>
                            </div>
                        <?php else: ?>
                            <form method="POST">
                                <input type="hidden" name="create_payment" value="1">
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Select Job (with applicants)</label>
                                    <select class="form-select form-select-lg" name="job_id" id="job_id" required onchange="loadApplicants(this.value)">
                                        <option value="">Choose job with applicants...</option>
                                        <?php foreach ($completed_jobs_with_applicants as $job): ?>
                                            <option value="<?= $job['JobID'] ?>">
                                                <?= htmlspecialchars($job['Title']) ?> (Job #<?= $job['JobID'] ?>)
                                                - Budget: $<?= number_format($job['Budget'], 2) ?> 
                                                - Applicants: <?= $job['applicant_count'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- NEW: Applicants selection checkboxes -->
                                <div id="applicants_section" style="display:none;" class="mb-4">
                                    <label class="form-label fw-bold">Select Freelancers to Pay <span id="selected_count" class="badge bg-primary">0</span></label>
                                    <div class="row g-3" id="applicants_list">
                                        <?php if (!empty($job_applicants)): ?>
                                            <?php foreach ($job_applicants as $applicant): ?>
                                                <div class="col-md-6">
                                                    <div class="form-check applicant-checkbox">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="freelancers[]" value="<?= $applicant['FreelancerID'] ?>" 
                                                               id="freelancer_<?= $applicant['FreelancerID'] ?>">
                                                        <label class="form-check-label" for="freelancer_<?= $applicant['FreelancerID'] ?>">
                                                            <strong>#<?= $applicant['FreelancerID'] ?></strong> 
                                                            <?= htmlspecialchars($applicant['FirstName'] . ' ' . $applicant['LastName']) ?>
                                                            <br><small class="text-muted"><?= $applicant['Email'] ?></small>
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Payment Amount per Freelancer ($)</label>
                                    <div class="input-group form-input-group-lg">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" min="0.01" class="form-control form-control-lg" 
                                               name="amount" id="amount" placeholder="0.00" required>
                                    </div>
                                    <div class="form-text" id="total_estimate">Amount will be charged to each selected freelancer</div>
                                </div>
                                
                                <button type="submit" class="btn btn-success btn-lg px-5" id="submit_btn" disabled>
                                    <i class="fas fa-credit-card me-2"></i>Create Payments
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Payment History (unchanged structure, enhanced display) -->
            <div class="col-lg-4">
                <!-- ... payment history unchanged ... -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let applicantsData = <?= json_encode($job_applicants) ?>;
        
        function loadApplicants(jobId) {
            const applicantsSection = document.getElementById('applicants_section');
            const applicantsList = document.getElementById('applicants_list');
            const submitBtn = document.getElementById('submit_btn');
            
            if (jobId) {
                // Load applicants via AJAX or show from data
                applicantsSection.style.display = 'block';
                updateSelectedCount();
                submitBtn.disabled = true;
            } else {
                applicantsSection.style.display = 'none';
                submitBtn.disabled = true;
            }
        }
        
        // Update selected count and enable submit
        document.addEventListener('change', function(e) {
            if (e.target.name === 'freelancers[]') {
                updateSelectedCount();
            }
        });
        
        function updateSelectedCount() {
            const checkboxes = document.querySelectorAll('input[name="freelancers[]"]:checked');
            const count = checkboxes.length;
            const selectedCount = document.getElementById('selected_count');
            const submitBtn = document.getElementById('submit_btn');
            const totalEstimate = document.getElementById('total_estimate');
            const amount = document.getElementById('amount').value;
            
            selectedCount.textContent = count;
            
            if (count > 0 && amount > 0) {
                totalEstimate.textContent = `Total: $${(count * amount).toFixed(2)} (${count} freelancers × $${amount})`;
                submitBtn.disabled = false;
            } else {
                totalEstimate.textContent = 'Amount will be charged to each selected freelancer';
                submitBtn.disabled = true;
            }
        }
        
        // Listen for amount changes
        document.getElementById('amount').addEventListener('input', updateSelectedCount);
    </script>
</body>
</html>
