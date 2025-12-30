<?php
session_start();

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Redirect based on Role
$role = $_SESSION['role'];

if ($role == 'admin') {
    header("Location: admin/admin_dashboard.php");
} 
elseif ($role == 'driver') {
    header("Location: driver_dashboard.php");
} 
elseif ($role == 'customer') {
    header("Location: customer_dashboard.php");
} 
else {
    // If role is undefined, log them out
    header("Location: logout.php");
}
exit();
?>