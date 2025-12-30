<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT b.*, v.brand, v.model 
                        FROM bookings b 
                        JOIN vehicles v ON b.vehicle_id = v.id 
                        WHERE b.customer_id = ? 
                        ORDER BY b.booking_date DESC");
$stmt->execute([$user_id]);
$my_bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>My Ride History</h3>
    <table class="table table-hover mt-3 shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Date</th>
                <th>Vehicle</th>
                <th>From -> To</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($my_bookings as $b): ?>
            <tr>
                <td><?= $b['booking_date'] ?></td>
                <td><?= $b['brand'] ?> <?= $b['model'] ?></td>
                <td><?= $b['pickup_location'] ?> to <?= $b['dropoff_location'] ?></td>
                <td>$<?= number_format($b['total_price'], 2) ?></td>
                <td>
                    <?php 
                        $statusClass = ($b['status'] == 'pending') ? 'bg-warning' : 'bg-success';
                        echo "<span class='badge $statusClass'>".ucfirst($b['status'])."</span>";
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="index.php" class="btn btn-primary">Book another ride</a>
</div>
</body>
</html>