<?php
require_once '../include/db_connection.php';
session_start();
$con = getDBConnection();

// Fetch coupons from database
$query = "SELECT * FROM coupons ORDER BY created_at DESC";
$result = $con->query($query);

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM coupons WHERE id = ?";
    $stmt = $con->prepare($delete_query);
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Coupon deleted successfully";
        header("Location: coupon.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error deleting coupon: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Coupons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
            border-radius: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .badge-active {
            background-color: #28a745;
        }
        .badge-inactive {
            background-color: #6c757d;
        }
        .badge-expired {
            background-color: #dc3545;
        }
        .form-section {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <h2 class="text-center mb-4">Manage Coupon Codes</h2>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $_SESSION['success_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $_SESSION['error_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <!-- Add New Coupon Form -->
        <div class="card mb-4">
            <h4 class="mb-3">Add New Coupon</h4>
            <form action="save_coupon.php" method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="code" class="form-label">Coupon Code</label>
                            <input type="text" class="form-control" id="code" name="code" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="discount_type" class="form-label">Discount Type</label>
                            <select class="form-select" id="discount_type" name="discount_type" required>
                                <option value="percentage">Percentage</option>
                                <option value="fixed_amount">Fixed Amount</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="discount_value" class="form-label">Discount Value</label>
                            <input type="number" class="form-control" id="discount_value" name="discount_value" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="min_subtotal" class="form-label">Minimum Subtotal (optional)</label>
                            <input type="number" class="form-control" id="min_subtotal" name="min_subtotal" step="0.01" min="0">
                        </div>
                        <div class="mb-3" id="max_discount_container">
                            <label for="max_discount" class="form-label">Maximum Discount (for percentage)</label>
                            <input type="number" class="form-control" id="max_discount" name="max_discount" step="0.01" min="0">
                        </div>
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="datetime-local" class="form-control" id="end_date" name="end_date" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="usage_limit" class="form-label">Usage Limit (optional)</label>
                            <input type="number" class="form-control" id="usage_limit" name="usage_limit" min="1">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="user_usage_limit" class="form-label">Uses Per User</label>
                            <input type="number" class="form-control" id="user_usage_limit" name="user_usage_limit" min="1" value="1">
                        </div>
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
                <button type="submit" class="btn btn-primary">Save Coupon</button>
            </form>
        </div>

        <!-- Coupons List -->
        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Discount</th>
                            <th>Min. Subtotal</th>
                            <th>Valid From</th>
                            <th>Valid To</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($coupon = $result->fetch_assoc()): 
                                $current_date = date('Y-m-d H:i:s');
                                $is_expired = ($current_date > $coupon['end_date']);
                                $is_active = $coupon['is_active'] && !$is_expired;
                            ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($coupon['code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($coupon['description']); ?></td>
                                    <td>
                                        <?php 
                                            echo ($coupon['discount_type'] == 'percentage') 
                                                ? htmlspecialchars($coupon['discount_value']) . '%' 
                                                : '$' . htmlspecialchars($coupon['discount_value']);
                                            if ($coupon['discount_type'] == 'percentage' && $coupon['max_discount']) {
                                                echo ' (max $' . htmlspecialchars($coupon['max_discount']) . ')';
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $coupon['min_subtotal'] ? '$' . htmlspecialchars($coupon['min_subtotal']) : 'None'; ?>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($coupon['start_date'])); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($coupon['end_date'])); ?></td>
                                    <td>
                                        <?php if ($is_expired): ?>
                                            <span class="badge badge-expired">Expired</span>
                                        <?php elseif ($coupon['is_active']): ?>
                                            <span class="badge badge-active">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactive">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_coupon.php?id=<?php echo $coupon['id']; ?>" 
                                           class="btn btn-sm btn-warning">Edit</a>
                                        <a href="coupon.php?delete_id=<?php echo $coupon['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure you want to delete this coupon?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No coupons found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Initialize date pickers
        flatpickr("#start_date", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today"
        });
        
        flatpickr("#end_date", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today"
        });

        // Show/hide max discount field based on discount type
        document.getElementById('discount_type').addEventListener('change', function() {
            const maxDiscountContainer = document.getElementById('max_discount_container');
            if (this.value === 'percentage') {
                maxDiscountContainer.style.display = 'block';
            } else {
                maxDiscountContainer.style.display = 'none';
            }
        });

        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.remove();
            });
        }, 5000);
    </script>
</body>
</html>