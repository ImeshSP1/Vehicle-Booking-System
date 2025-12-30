<?php
session_start();
include '../includes/db_config.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle Delete Action
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    
    // Prevent Admin from deleting themselves
    if ($id != $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "User deleted successfully.";
    } else {
        $error = "You cannot delete your own account.";
    }
}

// Fetch All Users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Users | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <!-- Include Sidebar -->
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">
            
            <h2 class="mb-4">User Management</h2>

            <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>User Details</th>
                                    <th>Role</th>
                                    <th>Joined Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $u): ?>
                                <tr>
                                    <td>#<?= $u['id'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <!-- Generated Avatar based on name -->
                                            <img src="https://ui-avatars.com/api/?name=<?= $u['full_name'] ?>&background=random" 
                                                 class="rounded-circle me-3" width="40" height="40">
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($u['full_name']) ?></div>
                                                <div class="small text-muted"><?= htmlspecialchars($u['email']) ?></div>
                                                <div class="small text-muted"><?= htmlspecialchars($u['phone']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                            $badge = match($u['role']) {
                                                'admin' => 'bg-danger',
                                                'driver' => 'bg-dark',
                                                default => 'bg-primary'
                                            };
                                        ?>
                                        <span class="badge <?= $badge ?>"><?= ucfirst($u['role']) ?></span>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                                    <td>
                                        <?php if($u['role'] != 'admin'): ?>
                                            <a href="?delete_id=<?= $u['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Are you sure? This will delete their booking history too.');">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">Protected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>