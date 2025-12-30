<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Bootstrap Sidebar Structure -->
<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark vh-100" style="width: 260px; position: fixed; top: 0; left: 0;">
    
    <!-- Brand / Logo Area -->
    <a href="admin_dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fas fa-user-shield fa-2x me-2"></i>
        <span class="fs-4 fw-bold">Admin Portal</span>
    </a>
    
    <hr>
    
    <!-- Navigation Links -->
    <ul class="nav nav-pills flex-column mb-auto">
        
        <li class="nav-item mb-2">
            <a href="admin_dashboard.php" class="nav-link <?= ($current_page == 'admin_dashboard.php') ? 'active' : 'text-white' ?>">
                <i class="fas fa-home me-2" style="width: 25px;"></i>
                Dashboard
            </a>
        </li>
        
        <li class="nav-item mb-2">
            <a href="manage_bookings.php" class="nav-link <?= ($current_page == 'manage_bookings.php') ? 'active' : 'text-white' ?>">
                <i class="fas fa-calendar-check me-2" style="width: 25px;"></i>
                Manage Bookings
            </a>
        </li>
        
        <li class="nav-item mb-2">
            <a href="add_vehicle.php" class="nav-link <?= ($current_page == 'add_vehicle.php') ? 'active' : 'text-white' ?>">
                <i class="fas fa-car me-2" style="width: 25px;"></i>
                Fleet Management
            </a>
        </li>
        
        <li class="nav-item mb-2">
            <a href="manage_users.php" class="nav-link <?= ($current_page == 'manage_users.php') ? 'active' : 'text-white' ?>">
                <i class="fas fa-users me-2" style="width: 25px;"></i>
                Users
            </a>
        </li>
    </ul>
    
    <hr>
    
    <!-- Bottom User/Logout Section -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://ui-avatars.com/api/?name=Admin&background=random" alt="" width="32" height="32" class="rounded-circle me-2">
            <strong>Admin User</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="#">Settings</a></li>
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="../logout.php">Sign out</a></li>
        </ul>
    </div>
</div>