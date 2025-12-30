<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'driver') {
    header("Location: login.php");
    exit();
}

// Logic: Show bookings for vehicles owned by this driver
// (Assuming you linked vehicles to drivers via owner_id in the database step)
$driver_id = $_SESSION['user_id'];

$sql = "SELECT b.*, u.full_name as customer_name, u.phone, v.brand, v.model 
        FROM bookings b
        JOIN vehicles v ON b.vehicle_id = v.id
        JOIN users u ON b.customer_id = u.id
        WHERE v.owner_id = ? AND b.status IN ('accepted', 'ongoing')
        ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$driver_id]);
$jobs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Driver Console</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background-color: #eef2f5;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="#">DriverPartner</a>
    <div class="ms-auto text-white">
        <span class="me-3">ID: #<?= $driver_id ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4">Current Assignments</h3>

    <?php if(count($jobs) == 0): ?>
        <div class="text-center py-5">
            <i class="fas fa-coffee fa-3x text-muted mb-3"></i>
            <h4>No active trips right now.</h4>
            <p>Relax! We'll notify you when a booking is approved.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach($jobs as $job): ?>
            <div class="col-md-6">
                <div class="card shadow-sm mb-3 border-start border-5 border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title text-primary"><i class="fas fa-user"></i> <?= $job['customer_name'] ?></h5>
                            <span class="badge bg-success">Active Job</span>
                        </div>
                        <p class="mb-1"><strong>Phone:</strong> <a href="tel:<?= $job['phone'] ?>"><?= $job['phone'] ?></a></p>
                        <p class="mb-1"><strong>Car:</strong> <?= $job['brand'] ?> <?= $job['model'] ?></p>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">PICKUP</small>
                                <p class="fw-bold"><?= $job['pickup_location'] ?></p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">DROPOFF</small>
                                <p class="fw-bold"><?= $job['dropoff_location'] ?></p>
                            </div>
                        </div>
                        <div class="d-grid gap-2 mt-2">
                            <a href="#" class="btn btn-outline-primary btn-sm"><i class="fas fa-location-arrow"></i> Navigate</a>
                            <!-- You can add logic here to mark as Completed -->
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>