<?php
session_start();
include 'includes/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_SESSION['user_id'];
    $vehicle_id = $_POST['vehicle_id'];
    $pickup = $_POST['pickup_location'];
    $dropoff = $_POST['dropoff_location'];
    $distance = $_POST['distance'];
    
    // Calculate total
    $base_fare = $_POST['base_fare'];
    $price_per_km = $_POST['price_per_km'];
    $total_price = $base_fare + ($distance * $price_per_km);

    $sql = "INSERT INTO bookings (customer_id, vehicle_id, pickup_location, dropoff_location, distance_km, total_price, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$customer_id, $vehicle_id, $pickup, $dropoff, $distance, $total_price])) {
        // Update vehicle status to 'Rented'
        $conn->prepare("UPDATE vehicles SET is_available = 0 WHERE id = ?")->execute([$vehicle_id]);
        
        echo "<script>alert('Booking Confirmed!'); window.location='my_bookings.php';</script>";
    } else {
        echo "Booking failed.";
    }
}
?>