<?php include 'config.php'; 
$freelancer_id = $_SESSION['freelancer_id'];

// Fetch freelancer's services
$stmt = $pdo->prepare("SELECT * FROM Service WHERE FreelancerID = ? ORDER BY ServiceID DESC");
$stmt->execute([$freelancer_id]);
$services = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Services - Hamilance</title>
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
                <li class="nav-item"><a href="my_services.php" class="nav-link text-white active sidebar-nav-link"><i class="fas fa-list me-2"></i>My Services (<?= count($services) ?>)</a></li>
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
                    <li class="nav-item"><a href="add_service.php" class="nav-link">Add Service</a></li>
                    <li class="nav-item"><a href="my_services.php" class="nav-link active">My Services (<?= count($services) ?>)</a></li>
                </ul>
                <a href="logout.php" class="btn btn-outline-danger ms-auto">Logout</a>
            </div>
        </nav>

        <div class="services-header mb-5">
            <div>
                <h2 class="services-title mb-1">🎯 My Services</h2>
                <span class="services-count"><?= count($services) ?> Services Active</span>
            </div>
            <a href="add_service.php" class="btn btn-success btn-lg px-4">
                <i class="fas fa-plus me-2"></i>Add New Service
            </a>
        </div>

        <?php if (empty($services)): ?>
            <div class="no-services-container">
                <i class="fas fa-tools no-services-icon"></i>
                <h3 class="text-muted mb-3">No services yet</h3>
                <p class="text-muted lead mb-4">Start by adding your first service to showcase your skills to clients!</p>
                <a href="add_service.php" class="btn btn-success btn-lg px-5">
                    <i class="fas fa-plus-circle me-2"></i>Add Your First Service
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($services as $service): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card service-card h-100">
                            <div class="card-body">
                                <h5 class="service-card-title"><?= htmlspecialchars($service['Title']) ?></h5>
                                <p class="service-description-preview"><?= htmlspecialchars(substr($service['Description'], 0, 120)) ?>...</p>
                                
                                <div class="d-flex justify-content-between align-items-end mb-4">
                                    <span class="service-price">$<?= number_format($service['BasePrice'], 2) ?></span>
                                    <span class="badge service-id-badge fs-6">ID: <?= $service['ServiceID'] ?></span>
                                </div>
                            </div>
                            <div class="card-footer service-footer">
                                <div class="btn-group w-100" role="group">
                                    <a href="edit_service.php?id=<?= $service['ServiceID'] ?>" class="btn btn-outline-primary btn-service-edit">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <button class="btn btn-outline-danger btn-service-delete" onclick="deleteService(<?= $service['ServiceID'] ?>)">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteService(id) {
            if (confirm('Are you sure you want to delete this service? This action cannot be undone.')) {
                window.location.href = 'delete_service.php?id=' + id;
            }
        }
    </script>
</body>
</html>
