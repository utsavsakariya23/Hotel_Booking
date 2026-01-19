<?php
// Start session and include necessary files
require_once("../include/db_connection.php");
$con = getDBConnection();


// Get database connection
$con = getDBConnection();

// Fetch all room bookings from database
$query = "SELECT * FROM room_bookings ORDER BY id DESC";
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
    <title>Room Bookings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4ede4;
            font-family: 'Arial', sans-serif;
        }
        .main-content {
            margin-left: 260px;
            margin-top: 56px;
            padding: 30px;
            transition: margin-left 0.3s ease-in-out;
        }
        .main-content.collapsed {
            margin-left: 0;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .badge-confirmed {
            background-color: #28a745;
        }
        .badge-pending {
            background-color: #6c757d;
        }
        .badge-cancelled {
            background-color: #dc3545;
        }
        .action-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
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

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-calendar-check me-2"></i>Room Bookings</h1>
                <a href="add_roombook.php" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Booking
                </a>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                <input type="text" id="searchInput" class="form-control" placeholder="Search bookings...">
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-light text-dark">
                                Total Bookings: <?= mysqli_num_rows($result) ?>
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
                                    <th width="15%">Guest Name</th>
                                    <th width="15%">Email</th>
                                    <th width="15%">Phone</th>
                                    <th width="10%">Room Type</th>
                                    <th width="10%">Check-in</th>
                                    <th width="10%">Check-out</th>
                                    <th width="10%">Status</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['id']) ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= htmlspecialchars($row['email']) ?></td>
                                            <td><?= htmlspecialchars($row['phone']) ?></td>
                                            <td><?= htmlspecialchars($row['room_type']) ?></td>
                                            <td><?= htmlspecialchars($row['check_in_date']) ?></td>
                                            <td><?= htmlspecialchars($row['check_out_date']) ?></td>
                                            <td>
                                                <?php
                                                    $statusClass = match(strtolower($row['status'] ?? '')) {
                                                        'confirmed' => 'badge-confirmed',
                                                        'pending' => 'badge-pending',
                                                        'cancelled' => 'badge-cancelled',
                                                        default => 'badge-pending'
                                                    };
                                                ?>
                                                <span class="badge <?= $statusClass ?>">
                                                    <?= htmlspecialchars(ucfirst($row['status'] ?? 'Pending')) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="view_booking.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-info action-btn" 
                                                       title="View Booking">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="edit_booking.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-warning action-btn" 
                                                       title="Edit Booking">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="delete_booking.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-danger action-btn" 
                                                       title="Delete Booking"
                                                       onclick="return confirm('Are you sure you want to delete this booking?');">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">No bookings found.</td>
                                    </tr>
                                <?php endif; ?>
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