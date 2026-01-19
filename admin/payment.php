<?php
require_once("../include/db_connection.php");
// Check if user is logged in (uncomment when ready)
// if (!isset($_SESSION['email'])) {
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
    $where = "WHERE guest_name LIKE ? OR room_type LIKE ? OR payment_mode LIKE ? OR invoice_no LIKE ?";
    $search_term = "%$search%";
    $params = array_fill(0, 4, $search_term);
    $types = 'ssss';
}

// Fetch payments from database
$query = "SELECT * FROM payments $where ORDER BY payment_date DESC";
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
    <title>Payments</title>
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
        .badge-paid {
            background-color: #28a745;
        }
        .badge-pending {
            background-color: #6c757d;
        }
        .badge-cancelled {
            background-color: #dc3545;
        }
        .badge-refunded {
            background-color: #17a2b8;
        }
        .action-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .msg{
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
    <?php include 'sidebar_header.php'; ?>

    <div class="msg">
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

    </div>
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-credit-card me-2"></i>Payments</h1>
                <a href="add_payment.php" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Payment
                </a>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <div class="row">
                        <div class="col-md-6">
                            <form method="GET" action="">
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Search payments..." 
                                           value="<?= htmlspecialchars($search) ?>">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                    <?php if (!empty($search)): ?>
                                        <a href="payments.php" class="btn btn-secondary">Clear</a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-light text-dark">
                                Total Payments: <?= $result->num_rows ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Guest Name</th>
                                    <th>Room Type</th>
                                    <th>Amount</th>
                                    <th>Payment Mode</th>
                                    <th>Discount</th>
                                    <th>Invoice No.</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['id']) ?></td>
                                            <td><?= htmlspecialchars($row['guest_name']) ?></td>
                                            <td><?= htmlspecialchars($row['room_type']) ?></td>
                                            <td><?= htmlspecialchars($row['amount']) ?></td>
                                            <td><?= htmlspecialchars($row['payment_mode']) ?></td>
                                            <td><?= htmlspecialchars($row['discount'] ?? '0') ?></td>
                                            <td><?= htmlspecialchars($row['invoice_no']) ?></td>
                                            <td><?= htmlspecialchars($row['payment_date']) ?></td>
                                            <td>
                                                <?php
                                                    $statusClass = match(strtolower($row['status'] ?? '')) {
                                                        'paid' => 'badge-paid',
                                                        'pending' => 'badge-pending',
                                                        'cancelled' => 'badge-cancelled',
                                                        'refunded' => 'badge-refunded',
                                                        default => 'badge-pending'
                                                    };
                                                ?>
                                                <span class="badge <?= $statusClass ?>">
                                                    <?= htmlspecialchars(ucfirst($row['status'] ?? 'Pending')) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="view_payment.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-info action-btn" 
                                                       title="View Payment">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="edit_payment.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-warning action-btn" 
                                                       title="Edit Payment">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="delete_payment.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-danger action-btn" 
                                                       title="Delete Payment"
                                                       onclick="return confirm('Are you sure you want to delete this payment record?');">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-4">
                                            <?= empty($search) ? 'No payments found.' : 'No payments match your search.' ?>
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