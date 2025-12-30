<?php
session_start();
include 'includes/db_config.php';

// Security check: Only Admins can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $category_id = $_POST['category_id'];
    $plate_number = $_POST['plate_number'];
    
    // Image Upload Logic
    $target_dir = "uploads/";
    $image_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO vehicles (brand, model, category_id, plate_number, image) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute([$brand, $model, $category_id, $plate_number, $image_name])) {
            $success = "Vehicle added successfully!";
        }
    } else {
        $error = "Failed to upload image.";
    }
}

// Fetch categories for the dropdown
$categories = $conn->query("SELECT * FROM categories")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="card-body">
            <h3>Add New Vehicle</h3>
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Brand (e.g. Toyota)</label>
                        <input type="text" name="brand" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Model (e.g. Prius)</label>
                        <input type="text" name="model" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control">
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= $cat['category_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Plate Number</label>
                    <input type="text" name="plate_number" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Vehicle Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary">Save Vehicle</button>
                <a href="dashboard.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>