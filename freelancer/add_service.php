<?php include 'config.php'; 
$freelancer_id = $_SESSION['freelancer_id'];
$message = '';

if ($_POST) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $base_price = $_POST['base_price'];
    
    $stmt = $pdo->prepare("INSERT INTO Service (Title, Description, BasePrice, FreelancerID) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $base_price, $freelancer_id]);
    $message = '<div class="alert alert-success">Service added successfully!</div>';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Service - Hamilance</title>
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
                <li class="nav-item"><a href="add_service.php" class="nav-link text-white active sidebar-nav-link"><i class="fas fa-plus-circle me-2"></i>Add Service</a></li>
                <li class="nav-item"><a href="my_services.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-list me-2"></i>My Services</a></li>
                <li class="nav-item"><a href="view_jobs.php" class="nav-link text-white sidebar-nav-link"><i class="fas fa-briefcase me-2"></i>Browse Jobs</a></li>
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
                    <li class="nav-item"><a href="add_service.php" class="nav-link active">Add Service</a></li>
                    <li class="nav-item"><a href="my_services.php" class="nav-link">My Services</a></li>
                </ul>
                <a href="logout.php" class="btn btn-outline-danger ms-auto">Logout</a>
            </div>
        </nav>

        <div class="service-header mb-4">
            <h2 class="service-title">➕ Add New Service</h2>
            <a href="dashboard.php" class="btn btn-outline-success btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
        
        <?= $message ?? '' ?>
        
        <div class="card service-card">
            <div class="card-body service-card-body">
                <form method="POST">
                    <div class="mb-4">
                        <label class="service-form-label">Service Title</label>
                        <input type="text" class="form-control form-control-lg service-form-control" 
                               name="title" placeholder="e.g., WordPress Development, Logo Design, PHP Backend" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="service-form-label">Description</label>
                        <textarea class="form-control service-textarea service-form-control" 
                                  name="description" rows="5" required 
                                  placeholder="Describe what you offer, your experience, delivery timeline, what’s included, and any specific requirements..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="service-form-label">Base Price ($)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" min="0.01" class="form-control form-control-lg service-form-control" 
                                       name="base_price" placeholder="50.00" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-add-service btn-lg px-5">
                            <i class="fas fa-plus-circle me-2"></i>Add Service
                        </button>
                        <a href="dashboard.php" class="btn btn-back-service btn-lg px-5">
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
