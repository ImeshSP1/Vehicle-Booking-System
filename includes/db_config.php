<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "vehicle_rental_db";

try {
    // Using PDO (Better and more secure than mysqli)
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $db_user, $db_pass);
    
    // Set error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
     //echo "Connected successfully"; 
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>