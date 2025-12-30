<?php
session_start();
include '../includes/db_config.php';

// 1. Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// 2. Fetch Categories for Dropdown
$categories = $conn->query("SELECT * FROM categories")->fetchAll();

// 3. Handle Form Submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $category_id = $_POST['category_id'];
    $plate_number = $_POST['plate_number'];
    
    // Image Upload Logic
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/"; // Save in root uploads folder
        
        // Create unique name to prevent overwriting
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_filename = time() . "_" . uniqid() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;

        // Validating file type
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array(strtolower($file_extension), $allowed)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                
                // Insert into Database
                $sql = "INSERT INTO vehicles (brand, model, category_id, plate_number, image, is_available) VALUES (?, ?, ?, ?, ?, 1)";
                $stmt = $conn->prepare($sql);
                
                if ($stmt->execute([$brand, $model, $category_id, $plate_number, $new_filename])) {
                    $message = "<div class='alert alert-success'>Vehicle added successfully!</div>";
                } else {
                    $message = "<div class='alert alert-danger'>Database Error: Could not save vehicle.</div>";
                }

            } else {
                $message = "<div class='alert alert-danger'>Failed to move uploaded file. Check folder permissions.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Invalid file type. Only JPG, PNG, and WEBP allowed.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please select an image.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <!-- Include Sidebar -->
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Add New Vehicle</h2>
                <a href="admin_dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
            </div>

            <!-- Display Success/Error Message -->
            <?= $message ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <!-- Left Column: Vehicle Details -->
                            <div class="col-md-8">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Brand</label>
                                        <input type="text" name="brand" class="form-control" placeholder="e.g. Toyota" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Model</label>
                                        <input type="text" name="model" class="form-control" placeholder="e.g. Prius" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">License Plate</label>
                                        <input type="text" name="plate_number" class="form-control" placeholder="e.g. ABC-1234" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Category</label>
                                        <select name="category_id" class="form-select" required>
                                            <option value="" disabled selected>Select Class</option>
                                            <?php foreach($categories as $cat): ?>
                                                <option value="<?= $cat['id'] ?>">
                                                    <?= $cat['category_name'] ?> (Base: $<?= $cat['base_fare'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Upload Image</label>
                                    <input type="file" name="image" id="imgInput" class="form-control" accept="image/*" required>
                                    <div class="form-text">Allowed formats: JPG, PNG, WEBP. Max size: 2MB.</div>
                                </div>
                            </div>

                            <!-- Right Column: Image Preview -->
                            <div class="col-md-4 text-center d-flex align-items-center justify-content-center bg-light rounded">
                                <div class="p-3">
                                    <p class="text-muted small">Image Preview</p>
                                    <img id="preview" src="https://via.placeholder.com/300x200?text=No+Image+Selected" 
                                         class="img-fluid rounded shadow-sm" 
                                         style="max-height: 200px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i> Save Vehicle</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- JavaScript for Image Preview -->
    <script>
        const imgInput = document.getElementById('imgInput');
        const preview = document.getElementById('preview');

        imgInput.onchange = evt => {
            const [file] = imgInput.files;
            if (file) {
                preview.src = URL.createObjectURL(file);
            }
        }
    </script>

</body>
</html>