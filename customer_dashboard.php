<?php
session_start();
include 'includes/db_config.php';

// 1. Security Check: Ensure user is logged in and is a Customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// 2. Handle Cancellation (User can cancel only if status is 'pending')
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    
    // Check if the booking belongs to this user AND is pending
    $check = $conn->prepare("SELECT id FROM bookings WHERE id = ? AND customer_id = ? AND status = 'pending'");
    $check->execute([$cancel_id, $user_id]);
    
    if ($check->rowCount() > 0) {
        // Update status to cancelled
        $update = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        $update->execute([$cancel_id]);
        
        // Free up the vehicle
        $conn->prepare("UPDATE vehicles SET is_available = 1 WHERE id = (SELECT vehicle_id FROM bookings WHERE id = ?)")->execute([$cancel_id]);
        
        $message = "<div class='alert alert-warning alert-dismissible fade show'>Booking #$cancel_id cancelled successfully. <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $message = "<div class='alert alert-danger'>Cannot cancel this booking. It might be accepted already.</div>";
    }
}

// 3. Fetch Booking History (Join with Vehicle Table to get car details)
$sql = "SELECT b.*, v.brand, v.model, v.image 
        FROM bookings b 
        JOIN vehicles v ON b.vehicle_id = v.id 
        WHERE b.customer_id = ? 
        ORDER BY b.booking_date DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Dashboard | GoRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .dashboard-header { background: #343a40; color: white; padding-bottom: 3rem; }
        .profile-card { margin-top: -2rem; }
        .booking-img { width: 80px; height: 50px; object-fit: cover; border-radius: 5px; }
        .status-badge { min-width: 80px; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-car-side me-2"></i>GoRent</a>
    <div class="ms-auto">
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<!-- Header Section -->
<div class="dashboard-header px-4 pt-4">
    <div class="container">
        <h3>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h3>
        <p class="opacity-75">Manage your trips and view your history.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        
        <!-- Left Column: Profile Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 profile-card">
                <div class="card-body text-center p-4">
                    <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['user_name'] ?>&background=0d6efd&color=fff" class="rounded-circle mb-3 shadow-sm" width="80">
                    <h5 class="fw-bold"><?= htmlspecialchars($_SESSION['user_name']) ?></h5>
                    <p class="text-muted small">Customer Account</p>
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="index.php" class="btn btn-primary"><i class="fas fa-search me-2"></i> Book New Ride</a>
                        <button class="btn btn-light text-muted">Edit Profile</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Booking History -->
        <div class="col-md-8">
            <?= $message ?> <!-- Success/Error Message display -->

            <h5 class="fw-bold mb-3 text-secondary">Your Booking History</h5>
            
            <?php if(count($bookings) == 0): ?>
                <div class="card p-5 text-center border-0 shadow-sm">
                    <i class="fas fa-road fa-3x text-muted mb-3"></i>
                    <h4>No trips yet?</h4>
                    <p class="text-muted">You haven't booked any vehicles yet.</p>
                    <a href="index.php" class="btn btn-outline-primary mt-2">Find a Car</a>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="list-group list-group-flush">
                        <?php foreach($bookings as $b): ?>
                        <div class="list-group-item p-3">
                            <div class="d-flex align-items-center">
                                <!-- Car Image -->
                                <img src="uploads/<?= $b['image'] ?>" class="booking-img me-3 shadow-sm">
                                
                                <!-- Trip Info -->
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold"><?= $b['brand'] ?> <?= $b['model'] ?></h6>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i> <?= $b['pickup_location'] ?>
                                        <span class="mx-1">&rarr;</span>
                                        <?= $b['dropoff_location'] ?>
                                    </small>
                                    <div class="text-muted small mt-1">
                                        <i class="far fa-calendar-alt me-1"></i> <?= date('M d, Y', strtotime($b['booking_date'])) ?>
                                    </div>
                                </div>

                                <!-- Price & Status -->
                                <div class="text-end ms-3">
                                    <h6 class="fw-bold text-dark mb-1">$<?= number_format($b['total_price'], 2) ?></h6>
                                    
                                    <?php 
                                        // Badge Color Logic
                                        $badgeClass = match($b['status']) {
                                            'pending' => 'bg-warning text-dark',
                                            'accepted' => 'bg-primary',
                                            'completed' => 'bg-success',
                                            'cancelled' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    ?>
                                    <span class="badge rounded-pill status-badge <?= $badgeClass ?>"><?= ucfirst($b['status']) ?></span>
                                    
                                    <!-- Action Buttons -->
                                    <div class="mt-2">
                                        <?php if($b['status'] == 'pending'): ?>
                                            <a href="?cancel_id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger py-0" onclick="return confirm('Cancel this booking request?')">Cancel</a>
                                        <?php elseif($b['status'] == 'completed'): ?>
                                            <a href="rate_ride.php?booking_id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-warning py-0"><i class="fas fa-star"></i> Rate</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>