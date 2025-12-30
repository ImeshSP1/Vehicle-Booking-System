<?php
session_start();
include '../includes/db_config.php';

// Security: Kick out anyone who isn't an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Stats Queries
$revenue = $conn->query("SELECT SUM(total_price) FROM bookings WHERE status='completed'")->fetchColumn() ?: 0;
$active_bookings = $conn->query("SELECT COUNT(*) FROM bookings WHERE status='pending' OR status='accepted'")->fetchColumn();
$total_cars = $conn->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Portal | GoRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: #343a40; color: white; position: fixed; width: 250px; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover, .sidebar a.active { background: #495057; color: white; border-left: 4px solid #0d6efd; }
        .main-content { margin-left: 250px; padding: 30px; }
        .stat-card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .icon-box { font-size: 2rem; opacity: 0.8; }
    </style>
</head>
<body>

<!-- Sidebar -->
<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content">
    <h2 class="fw-bold mb-4">Dashboard Overview</h2>
    
    <div class="row g-4">
        <!-- Revenue Card -->
        <div class="col-md-4">
            <div class="card stat-card bg-success text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase">Total Revenue</h6>
                        <h2 class="fw-bold">$<?= number_format($revenue, 2) ?></h2>
                    </div>
                    <div class="icon-box"><i class="fas fa-dollar-sign"></i></div>
                </div>
            </div>
        </div>
        
        <!-- Active Bookings -->
        <div class="col-md-4">
            <div class="card stat-card bg-primary text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase">Active Rides</h6>
                        <h2 class="fw-bold"><?= $active_bookings ?></h2>
                    </div>
                    <div class="icon-box"><i class="fas fa-route"></i></div>
                </div>
            </div>
        </div>

        <!-- Total Cars -->
        <div class="col-md-4">
            <div class="card stat-card bg-dark text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase">Total Vehicles</h6>
                        <h2 class="fw-bold"><?= $total_cars ?></h2>
                    </div>
                    <div class="icon-box"><i class="fas fa-car"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>