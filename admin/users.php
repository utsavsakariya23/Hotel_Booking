<?php
require_once("../include/db_connection.php");
$con = getDBConnection();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Fetch users from database - exclude admins if user is not admin
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $query = "SELECT * FROM tblusers ORDER BY id DESC";
} else {
    $query = "SELECT * FROM tblusers WHERE role != 'admin' ORDER BY id DESC";
}

$result = mysqli_query($con, $query);

// Check for query errors
if (!$result) {
    die("Database query failed: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List - User Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
            margin-top: 60px;
        }
        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #dee2e6;
        }
        .badge-admin {
            background-color: #6f42c1;
        }
        .badge-user {
            background-color: #6c757d;
        }
        .action-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .msg {
            margin-left: 20%;
            font-size: 1.2rem;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Include Sidebar and Navbar -->
    <?php include 'sidebar_header.php'; ?>
        <div class="msg">
            <!-- Display alert messages -->
            <?php if (isset($_GET['msg']) && isset($_GET['type'])): ?>
                <div class="alert alert-<?= htmlspecialchars($_GET['type']) ?> alert-dismissible fade show mx-3 mt-3" role="alert">
                    <?= htmlspecialchars($_GET['msg']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <script>
                    setTimeout(() => {
                        const alert = document.querySelector('.alert');
                        if (alert) alert.remove();
                    }, 5000);
                </script>
            <?php endif; ?>

        </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-users me-2"></i>Users Management</h2>
                    <a href="add_user.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-1"></i> Add New User
                    </a>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                <input type="text" id="searchInput" class="form-control" placeholder="Search users...">
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-light text-dark">
                                Total Users: <?= mysqli_num_rows($result) ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">ID</th>
                                    <th width="20%">Full Name</th>
                                    <th width="20%">Email</th>
                                    <th width="15%">Phone</th>
                                    <th width="10%">Role</th>
                                    <th width="10%">Verified</th>
                                    <th width="10%">Actions</th>
                                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                        <th width="10%">Actions</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['FullName']) ?></td>
                                    <td><?= htmlspecialchars($row['EmailId']) ?></td>
                                    <td><?= htmlspecialchars($row['MobileNumber']) ?></td>
                                    <td>
                                        <span class="badge <?= $row['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                            <?= ucfirst(htmlspecialchars($row['role'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['is_verified']): ?>
                                            <span class="badge bg-success"><i class="fas fa-check-circle"></i> Verified</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-exclamation-circle"></i> Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="edit_user.php?id=<?= $row['id'] ?>" 
                                               class="btn btn-sm btn-warning action-btn" 
                                               title="Edit User">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="view_user.php?id=<?= $row['id'] ?>" 
                                               class="btn btn-sm btn-info action-btn" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                                <a href="delete_user.php?id=<?= $row['id'] ?>" 
                                                   class="btn btn-sm btn-danger action-btn" 
                                                   title="Delete User"
                                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="edit_user.php?id=<?= $row['id'] ?>" 
                                                   class="btn btn-sm btn-warning action-btn" 
                                                   title="Edit User">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="view_user.php?id=<?= $row['id'] ?>" 
                                                   class="btn btn-sm btn-info action-btn" 
                                                   title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                                    <a href="delete_user.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-danger action-btn" 
                                                       title="Delete User"
                                                       onclick="return confirm('Are you sure you want to delete this user?');">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Live search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });

        // Auto-dismiss alerts after 5 seconds
        window.addEventListener('DOMContentLoaded', (event) => {
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    alert.remove();
                });
            }, 5000);
        });
    </script>
</body>
</html>