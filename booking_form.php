<?php
session_start();
include 'includes/db_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get vehicle details
if (isset($_GET['id'])) {
    $vehicle_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT v.*, c.category_name, c.base_fare, c.price_per_km 
                            FROM vehicles v 
                            JOIN categories c ON v.category_id = c.id 
                            WHERE v.id = ?");
    $stmt->execute([$vehicle_id]);
    $car = $stmt->fetch();
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row">
        <!-- Car Summary -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="uploads/<?= $car['image'] ?>" class="card-img-top">
                <div class="card-body">
                    <h5><?= $car['brand'] ?> <?= $car['model'] ?></h5>
                    <p class="text-muted"><?= $car['category_name'] ?></p>
                    <hr>
                    <p>Base Fare: <strong>$<?= $car['base_fare'] ?></strong></p>
                    <p>Price per KM: <strong>$<?= $car['price_per_km'] ?></strong></p>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h3>Trip Details</h3>
                <form action="process_booking.php" method="POST">
                    <input type="hidden" name="vehicle_id" value="<?= $car['id'] ?>">
                    <input type="hidden" name="base_fare" value="<?= $car['base_fare'] ?>">
                    <input type="hidden" name="price_per_km" value="<?= $car['price_per_km'] ?>">

                    <div class="mb-3">
                        <label>Pick-up Location</label>
                        <input type="text" name="pickup_location" class="form-control" placeholder="Enter street address" required>
                    </div>
                    <div class="mb-3">
                        <label>Drop-off Location</label>
                        <input type="text" name="dropoff_location" class="form-control" placeholder="Enter destination" required>
                    </div>
                    <div class="mb-3">
                        <label>Estimated Distance (KM)</label>
                        <input type="number" name="distance" id="distance" class="form-control" placeholder="How many KM?" required>
                        <small class="text-muted">In a real app, Google Maps calculates this automatically.</small>
                    </div>

                    <div class="alert alert-warning">
                        <h5>Total Estimated Fare: $<span id="total_display">0.00</span></h5>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">Confirm & Book Ride</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Live price calculation script
    const distanceInput = document.getElementById('distance');
    const totalDisplay = document.getElementById('total_display');
    const baseFare = <?= $car['base_fare'] ?>;
    const pricePerKm = <?= $car['price_per_km'] ?>;

    distanceInput.addEventListener('input', function() {
        const dist = parseFloat(this.value) || 0;
        const total = baseFare + (dist * pricePerKm);
        totalDisplay.innerText = total.toFixed(2);
    });
</script>
</body>
</html>