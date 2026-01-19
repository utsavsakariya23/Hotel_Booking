<?php
require_once '../include/db_connection.php';
$con = getDBConnection();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch coupon data
$coupon = [];
if ($id > 0) {
    $stmt = $con->prepare("SELECT * FROM coupons WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $coupon = $result->fetch_assoc();
}

if (!$coupon) {
    $_SESSION['error_message'] = "Coupon not found";
    header("Location: coupon.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code']);
    $description = trim($_POST['description']);
    $discount_type = $_POST['discount_type'];
    $discount_value = floatval($_POST['discount_value']);
    $min_subtotal = !empty($_POST['min_subtotal']) ? floatval($_POST['min_subtotal']) : NULL;
    $max_discount = ($discount_type === 'percentage' && !empty($_POST['max_discount'])) 
                    ? floatval($_POST['max_discount']) 
                    : NULL;
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $usage_limit = !empty($_POST['usage_limit']) ? intval($_POST['usage_limit']) : NULL;
    $user_usage_limit = intval($_POST['user_usage_limit']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    try {
        $stmt = $con->prepare("UPDATE coupons SET
            code = ?, description = ?, discount_type = ?, discount_value = ?, 
            min_subtotal = ?, max_discount = ?, start_date = ?, end_date = ?,
            usage_limit = ?, user_usage_limit = ?, is_active = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->bind_param("ssssddsssiii", 
            $code, $description, $discount_type, $discount_value, $min_subtotal, $max_discount,
            $start_date, $end_date, $usage_limit, $user_usage_limit, $is_active, $id
        );
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Coupon updated successfully!";
            header("Location: coupon.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Error updating coupon: " . $stmt->error;
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Coupon</title>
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
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <h2 class="text-center mb-4">Edit Coupon</h2>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $_SESSION['error_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="card">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="code" class="form-label">Coupon Code</label>
                            <input type="text" class="form-control" id="code" name="code" 
                                   value="<?php echo htmlspecialchars($coupon['code']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"><?php 
                                echo htmlspecialchars($coupon['description']); 
                            ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="discount_type" class="form-label">Discount Type</label>
                            <select class="form-select" id="discount_type" name="discount_type" required>
                                <option value="percentage" <?php echo $coupon['discount_type'] === 'percentage' ? 'selected' : ''; ?>>Percentage</option>
                                <option value="fixed_amount" <?php echo $coupon['discount_type'] === 'fixed_amount' ? 'selected' : ''; ?>>Fixed Amount</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="discount_value" class="form-label">Discount Value</label>
                            <input type="number" class="form-control" id="discount_value" name="discount_value" 
                                   step="0.01" min="0" value="<?php echo htmlspecialchars($coupon['discount_value']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="min_subtotal" class="form-label">Minimum Subtotal (optional)</label>
                            <input type="number" class="form-control" id="min_subtotal" name="min_subtotal" 
                                   step="0.01" min="0" value="<?php echo htmlspecialchars($coupon['min_subtotal']); ?>">
                        </div>
                        <div class="mb-3" id="max_discount_container">
                            <label for="max_discount" class="form-label">Maximum Discount (for percentage)</label>
                            <input type="number" class="form-control" id="max_discount" name="max_discount" 
                                   step="0.01" min="0" value="<?php echo htmlspecialchars($coupon['max_discount']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="datetime-local" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo date('Y-m-d\TH:i', strtotime($coupon['start_date'])); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="datetime-local" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo date('Y-m-d\TH:i', strtotime($coupon['end_date'])); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="usage_limit" class="form-label">Usage Limit (optional)</label>
                            <input type="number" class="form-control" id="usage_limit" name="usage_limit" 
                                   min="1" value="<?php echo htmlspecialchars($coupon['usage_limit']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="user_usage_limit" class="form-label">Uses Per User</label>
                            <input type="number" class="form-control" id="user_usage_limit" name="user_usage_limit" 
                                   min="1" value="<?php echo htmlspecialchars($coupon['user_usage_limit']); ?>">
                        </div>
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                           <?php echo $coupon['is_active'] ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
                <button type="submit" class="btn btn-primary">Update Coupon</button>
                <a href="coupon.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Initialize date pickers
        flatpickr("#start_date", {
            enableTime: true,
            dateFormat: "Y-m-d H:i"
        });
        
        flatpickr("#end_date", {
            enableTime: true,
            dateFormat: "Y-m-d H:i"
        });

        // Show/hide max discount field based on discount type
        function toggleMaxDiscount() {
            const maxDiscountContainer = document.getElementById('max_discount_container');
            if (document.getElementById('discount_type').value === 'percentage') {
                maxDiscountContainer.style.display = 'block';
            } else {
                maxDiscountContainer.style.display = 'none';
            }
        }

        // Initial toggle and event listener
        toggleMaxDiscount();
        document.getElementById('discount_type').addEventListener('change', toggleMaxDiscount);
    </script>
</body>
</html>