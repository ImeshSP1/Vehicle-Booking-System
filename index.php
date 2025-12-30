<?php
session_start();
include 'includes/db_config.php';

// 1. Fetch Categories for the Dropdown
$categories = $conn->query("SELECT * FROM categories")->fetchAll();

// 2. Filter Logic
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$sql = "SELECT v.*, c.category_name, c.base_fare FROM vehicles v 
        JOIN categories c ON v.category_id = c.id 
        WHERE v.is_available = 1";

if ($category_filter != '') {
    $sql .= " AND v.category_id = " . intval($category_filter);
}

$vehicles = $conn->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoRent | Premium Vehicle Rental</title>
    
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4f46e5; /* Indigo */
            --secondary-color: #111827; /* Dark */
            --accent-color: #f59e0b; /* Amber */
        }

        body {
            font-family: 'Poppins', sans_serif;
            background-color: #f3f4f6;
            overflow-x: hidden;
        }

        /* --- Navbar --- */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }
        .nav-link {
            font-weight: 500;
            color: var(--secondary-color) !important;
            margin-left: 20px;
        }
        .btn-nav {
            background: var(--primary-color);
            color: white !important;
            border-radius: 50px;
            padding: 8px 25px;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
            transition: 0.3s;
        }
        .btn-nav:hover { transform: translateY(-2px); }

        /* --- Hero Section --- */
        .hero {
            position: relative;
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            margin-bottom: 80px;
        }
        .hero h1 { font-size: 3.5rem; font-weight: 700; margin-bottom: 15px; }
        .hero p { font-size: 1.2rem; opacity: 0.9; }

        /* --- Floating Search Bar --- */
        .search-box {
            position: absolute;
            bottom: -40px;
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            width: 80%;
            max-width: 900px;
            display: flex;
            gap: 15px;
            align-items: center;
        }

        /* --- Vehicle Cards --- */
        .car-card {
            border: none;
            border-radius: 20px;
            background: white;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            height: 100%;
        }
        .car-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .img-wrapper {
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        .car-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .car-card:hover img { transform: scale(1.1); }
        
        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--primary-color);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card-body { padding: 25px; }
        .car-title { font-weight: 700; font-size: 1.25rem; color: var(--secondary-color); }
        .car-specs { display: flex; gap: 15px; margin: 15px 0; color: #6b7280; font-size: 0.9rem; }
        .car-specs i { color: var(--accent-color); margin-right: 5px; }

        .price-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f3f4f6;
        }
        .price { font-size: 1.4rem; font-weight: 700; color: var(--primary-color); }
        .price small { font-size: 0.9rem; font-weight: 400; color: #6b7280; }
        
        .btn-book {
            background: var(--secondary-color);
            color: white;
            border-radius: 12px;
            padding: 10px 20px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-book:hover { background: var(--primary-color); color: white; }

        /* --- Footer --- */
        footer { background: var(--secondary-color); color: white; padding: 50px 0 20px; margin-top: 80px; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-steering-wheel me-2"></i>GoRent</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Fleet</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item ms-3">
                            <a href="dashboard.php" class="btn btn-nav">Dashboard</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-3">
                            <a href="login.php" class="btn btn-nav">Login / Join</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <h1>Drive Your Dreams</h1>
            <p>Premium fleet. Unbeatable prices. Unlimited miles.</p>
        </div>
        
        <!-- Floating Filter Bar -->
        <div class="search-box">
            <form action="" method="GET" class="d-flex w-100 gap-3 align-items-center flex-wrap flex-md-nowrap">
                <div class="flex-grow-1">
                    <label class="small text-muted fw-bold ms-1">PICK A TYPE</label>
                    <select name="category" class="form-select border-0 bg-light p-3" style="border-radius: 10px;">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($category_filter == $cat['id']) ? 'selected' : '' ?>>
                                <?= $cat['category_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex-grow-1">
                    <!-- Placeholder for Location Search (Visual only for now) -->
                    <label class="small text-muted fw-bold ms-1">LOCATION</label>
                    <input type="text" class="form-control border-0 bg-light p-3" placeholder="Colombo, Sri Lanka" style="border-radius: 10px;">
                </div>
                <button type="submit" class="btn btn-primary p-3 px-4" style="border-radius: 12px; height: 58px; margin-top: 24px;">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </header>

    <!-- Features Section -->
    <div class="container mb-5" style="margin-top: 80px;">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="fas fa-shield-alt fa-2x text-primary mb-3"></i>
                    <h5>Secure Booking</h5>
                    <p class="text-muted small">Verified cars and secure payment gateways for your peace of mind.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="fas fa-tag fa-2x text-warning mb-3"></i>
                    <h5>Best Price Guarantee</h5>
                    <p class="text-muted small">We offer competitive rates and special discounts for long-term rentals.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="fas fa-headset fa-2x text-success mb-3"></i>
                    <h5>24/7 Support</h5>
                    <p class="text-muted small">Our team is here to assist you anytime, anywhere on the road.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicle Fleet -->
    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h6 class="text-primary fw-bold text-uppercase ls-1">Our Fleet</h6>
                <h2 class="fw-bold">Explore Top Deals</h2>
            </div>
            <a href="#" class="text-decoration-none fw-bold text-dark">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>

        <?php if(empty($vehicles)): ?>
            <div class="text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="100" class="mb-3 opacity-50">
                <h4 class="text-muted">No vehicles available in this category.</h4>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach($vehicles as $car): ?>
                <div class="col-md-4">
                    <div class="car-card">
                        <div class="img-wrapper">
                            <span class="category-badge"><?= $car['category_name'] ?></span>
                            <img src="uploads/<?= $car['image'] ?>" alt="Car">
                        </div>
                        <div class="card-body">
                            <h5 class="car-title"><?= $car['brand'] ?> <?= $car['model'] ?></h5>
                            
                            <!-- Static Specs for visual appeal -->
                            <div class="car-specs">
                                <span><i class="fas fa-gas-pump"></i> Auto</span>
                                <span><i class="fas fa-user-friends"></i> 5 Seats</span>
                                <span><i class="fas fa-tachometer-alt"></i> 15km/L</span>
                            </div>

                            <div class="price-section">
                                <div class="price">$<?= number_format($car['base_fare'], 0) ?> <small>/day</small></div>
                                <a href="booking_form.php?id=<?= $car['id'] ?>" class="btn-book">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <h4 class="fw-bold mb-3">GoRent</h4>
            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="#" class="text-white"><i class="fab fa-facebook fa-lg"></i></a>
                <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="#" class="text-white"><i class="fab fa-twitter fa-lg"></i></a>
            </div>
            <p class="small opacity-50">&copy; <?= date('Y') ?> GoRent Inc. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>