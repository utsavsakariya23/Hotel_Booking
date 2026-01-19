<?php
require_once("../include/db_connection.php");
session_start();
$con = getDBConnection();
// Check if user is admin (uncomment when ready)
// if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
//     header("Location: login.php");
//     exit();
// }

// Get database connection
$con = getDBConnection();

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = '';
$params = [];
$types = '';

if (!empty($search)) {
    $where = "WHERE name LIKE ? OR email LIKE ? OR purpose LIKE ? OR room_type LIKE ?";
    $search_term = "%$search%";
    $params = array_fill(0, 4, $search_term);
    $types = 'ssss';
}

// Fetch event bookings from database
$query = "SELECT * FROM event_bookings $where ORDER BY event_date DESC";
$stmt = $con->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4ede4;
            font-family: 'Arial', sans-serif;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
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
    <?php include 'sidebar_header.php'; ?>

    <!-- Display alert messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
            <?= htmlspecialchars($_SESSION['success_message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
            <?= htmlspecialchars($_SESSION['error_message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-calendar-alt me-2"></i>Event Bookings</h1>
                <a href="add_event_booking.php" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Booking
                </a>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <div class="row">
                        <div class="col-md-6">
                            <form method="GET" action="">
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Search events..." 
                                           value="<?= htmlspecialchars($search) ?>">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                    <?php if (!empty($search)): ?>
                                        <a href="event.php" class="btn btn-secondary">Clear</a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-light text-dark">
                                Total Events: <?= $result->num_rows ?>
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
                                    <th width="15%">Event</th>
                                    <th width="10%">Event Date</th>
                                    <th width="10%">Venue</th>
                                    <th width="10%">Guests</th>
                                    <th width="10%">Status</th>
                                    <th width="15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['id']) ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= htmlspecialchars($row['purpose']) ?></td>
                                            <td><?= htmlspecialchars($row['event_date']) ?></td>
                                            <td><?= htmlspecialchars($row['venue_id']) ?></td>
                                            <td><?= htmlspecialchars($row['guests']) ?></td>
                                            <td>
                                                <?php
                                                    // Determine status (you might need to add this field to your table)
                                                    $status = 'Confirmed'; // Default status
                                                    $statusClass = 'badge-confirmed';
                                                    // You can implement your own logic to determine status
                                                ?>
                                                <span class="badge <?= $statusClass ?>">
                                                    <?= htmlspecialchars($status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="view_event.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-info action-btn" 
                                                       title="View Event">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="edit_event_booking.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-warning action-btn" 
                                                       title="Edit Event">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="delete_event_booking.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-danger action-btn" 
                                                       title="Delete Event"
                                                       onclick="return confirm('Are you sure you want to delete this event?');">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <?= empty($search) ? 'No events found.' : 'No events match your search.' ?>
                                        </td>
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