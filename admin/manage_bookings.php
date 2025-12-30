<?php
session_start();
include '../includes/db_config.php';

// Security: Check Admin Role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle Status Updates (Approve, Complete, Cancel)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    // Logic to update status and handle vehicle availability
    if ($action == 'accept') {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'accepted' WHERE id = ?");
        $stmt->execute([$id]);
    } 
    elseif ($action == 'complete') {
        // Mark booking done AND free up the car
        $stmt = $conn->prepare("UPDATE bookings SET status = 'completed', payment_status = 'paid' WHERE id = ?");
        $stmt->execute([$id]);
        
        // Release vehicle
        $stmt = $conn->prepare("UPDATE vehicles SET is_available = 1 WHERE id = (SELECT vehicle_id FROM bookings WHERE id = ?)");
        $stmt->execute([$id]);
    }
    elseif ($action == 'cancel') {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$id]);
        
        // Release vehicle
        $stmt = $conn->prepare("UPDATE vehicles SET is_available = 1 WHERE id = (SELECT vehicle_id FROM bookings WHERE id = ?)");
        $stmt->execute([$id]);
    }
    
    // Redirect to clear URL parameters
    header("Location: manage_bookings.php");
    exit();
}

// Filter Logic (Optional: Filter by status via URL ?view=pending)
$filter = isset($_GET['view']) ? $_GET['view'] : 'all';
$sql = "SELECT b.*, u.full_name, u.phone, u.email, v.brand, v.model, v.plate_number 
        FROM bookings b 
        JOIN users u ON b.customer_id = u.id 
        JOIN vehicles v ON b.vehicle_id = v.id ";

if ($filter == 'pending') $sql .= " WHERE b.status = 'pending'";
if ($filter == 'active') $sql .= " WHERE b.status IN ('accepted', 'ongoing')";
if ($filter == 'history') $sql .= " WHERE b.status IN ('completed', 'cancelled')";

$sql .= " ORDER BY b.booking_date DESC";

$bookings = $conn->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Bookings | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: #343a40; color: white; position: fixed; width: 250px; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover { background: #495057; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .table-card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
        .status-badge { font-size: 0.8rem; padding: 5px 10px; border-radius: 20px; }
    </style>
</head>
<body>

<!-- Sidebar (Same as dashboard) -->
<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Booking Management</h2>
        
        <!-- Filter Buttons -->
        <div class="btn-group">
            <a href="?view=all" class="btn btn-outline-secondary <?= $filter=='all'?'active':'' ?>">All</a>
            <a href="?view=pending" class="btn btn-outline-warning <?= $filter=='pending'?'active':'' ?>">Pending</a>
            <a href="?view=active" class="btn btn-outline-primary <?= $filter=='active'?'active':'' ?>">Active</a>
            <a href="?view=history" class="btn btn-outline-success <?= $filter=='history'?'active':'' ?>">History</a>
        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Vehicle Info</th>
                        <th>Trip Details</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($bookings) == 0): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">No bookings found.</td></tr>
                    <?php endif; ?>

                    <?php foreach($bookings as $b): ?>
                    <tr>
                        <td class="fw-bold">#<?= $b['id'] ?></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($b['full_name']) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($b['phone']) ?></div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary"><?= htmlspecialchars($b['brand']) ?> <?= htmlspecialchars($b['model']) ?></div>
                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($b['plate_number']) ?></span>
                        </td>
                        <td>
                            <small class="d-block text-muted">FROM: <span class="text-dark"><?= htmlspecialchars($b['pickup_location']) ?></span></small>
                            <small class="d-block text-muted">TO: <span class="text-dark"><?= htmlspecialchars($b['dropoff_location']) ?></span></small>
                        </td>
                        <td class="fw-bold text-success">$<?= number_format($b['total_price'], 2) ?></td>
                        <td>
                            <?php 
                                $statusClass = match($b['status']) {
                                    'pending' => 'bg-warning text-dark',
                                    'accepted' => 'bg-primary',
                                    'completed' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            ?>
                            <span class="badge status-badge <?= $statusClass ?>"><?= ucfirst($b['status']) ?></span>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    Manage
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <?php if($b['status'] == 'pending'): ?>
                                        <li><a class="dropdown-item text-success" href="?action=accept&id=<?= $b['id'] ?>"><i class="fas fa-check me-2"></i> Approve</a></li>
                                        <li><a class="dropdown-item text-danger" href="?action=cancel&id=<?= $b['id'] ?>"><i class="fas fa-times me-2"></i> Reject</a></li>
                                    <?php endif; ?>

                                    <?php if($b['status'] == 'accepted'): ?>
                                        <li><a class="dropdown-item text-primary" href="?action=complete&id=<?= $b['id'] ?>"><i class="fas fa-flag-checkered me-2"></i> Mark Completed</a></li>
                                        <li><a class="dropdown-item text-danger" href="?action=cancel&id=<?= $b['id'] ?>"><i class="fas fa-ban me-2"></i> Cancel Ride</a></li>
                                    <?php endif; ?>

                                    <li><a class="dropdown-item" href="#"><i class="fas fa-eye me-2"></i> View Details</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>