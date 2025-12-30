<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['booking_id'])) {
    header("Location: customer_dashboard.php");
    exit();
}

$booking_id = intval($_GET['booking_id']);
$user_id = $_SESSION['user_id'];

// Check if booking exists, belongs to user, and is completed
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND customer_id = ? AND status = 'completed'");
$stmt->execute([$booking_id, $user_id]);
$booking = $stmt->fetch();

if (!$booking) {
    die("Invalid request. You can only rate completed rides.");
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $sql = "INSERT INTO reviews (booking_id, customer_id, rating, comment) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$booking_id, $user_id, $rating, $comment]);

    echo "<script>alert('Thank you for your feedback!'); window.location='customer_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Rate Your Ride</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .star-rating { direction: rtl; display: inline-block; }
        .star-rating input { display: none; }
        .star-rating label { font-size: 2rem; color: #ddd; cursor: pointer; }
        .star-rating input:checked ~ label { color: #ffc107; } /* Gold color */
        .star-rating label:hover, .star-rating label:hover ~ label { color: #ffc107; }
    </style>
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="card shadow p-4" style="max-width: 500px; width: 100%;">
    <div class="text-center">
        <h3 class="mb-3">How was your ride?</h3>
        <p class="text-muted">Your feedback helps us improve.</p>
    </div>
    
    <form method="POST">
        <div class="mb-3 text-center">
            <div class="star-rating">
                <input type="radio" id="5-stars" name="rating" value="5" required />
                <label for="5-stars" class="fas fa-star"></label>
                <input type="radio" id="4-stars" name="rating" value="4" />
                <label for="4-stars" class="fas fa-star"></label>
                <input type="radio" id="3-stars" name="rating" value="3" />
                <label for="3-stars" class="fas fa-star"></label>
                <input type="radio" id="2-stars" name="rating" value="2" />
                <label for="2-stars" class="fas fa-star"></label>
                <input type="radio" id="1-star" name="rating" value="1" />
                <label for="1-star" class="fas fa-star"></label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Comments</label>
            <textarea name="comment" class="form-control" rows="3" placeholder="Describe your experience..."></textarea>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Submit Review</button>
            <a href="customer_dashboard.php" class="btn btn-link text-muted mt-2">Skip</a>
        </div>
    </form>
</div>

</body>
</html>