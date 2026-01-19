<?php
require_once("../include/db_connection.php");
$con = getDBConnection();

// Check if user is logged in (uncomment when ready)
// if (!isset($_SESSION['email'])) {
//     header("Location: login.php");
//     exit();
// }

// Initialize variables
$error_message = '';
$success_message = '';
$payment = [];

// Get payment ID from URL if editing
$payment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get database connection
$con = getDBConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $guest_name = isset($_POST['guestName']) ? trim($_POST['guestName']) : '';
    $room_type = isset($_POST['roomType']) ? trim($_POST['roomType']) : '';
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $payment_mode = isset($_POST['paymentMode']) ? trim($_POST['paymentMode']) : '';
    $discount = isset($_POST['discount']) ? floatval($_POST['discount']) : 0;
    $invoice_no = isset($_POST['invoiceNumber']) ? trim($_POST['invoiceNumber']) : '';
    $payment_date = isset($_POST['paymentDate']) ? trim($_POST['paymentDate']) : '';
    $status = 'Paid'; // Default status

    // Basic validation
    if (empty($guest_name) || empty($room_type) || $amount <= 0 || 
        empty($payment_mode) || empty($invoice_no) || empty($payment_date)) {
        $error_message = "Please fill all required fields correctly.";
    } elseif ($discount < 0 || $discount > 100) {
        $error_message = "Discount must be between 0 and 100 percent.";
    } else {
        try {
            if ($id > 0) {
                // Update existing payment
                $query = "UPDATE payments SET 
                          guest_name = ?, 
                          room_type = ?, 
                          amount = ?, 
                          payment_mode = ?, 
                          discount = ?, 
                          invoice_no = ?, 
                          payment_date = ?,
                          status = ?
                          WHERE id = ?";
                
                $stmt = $con->prepare($query);
                $stmt->bind_param("ssddssssi", $guest_name, $room_type, $amount, 
                                 $payment_mode, $discount, $invoice_no, $payment_date,
                                 $status, $id);
            } else {
                // Create new payment
                $query = "INSERT INTO payments (
                          guest_name, room_type, amount, payment_mode, 
                          discount, invoice_no, payment_date, status
                          ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $con->prepare($query);
                $stmt->bind_param("ssddssss", $guest_name, $room_type, $amount, 
                                 $payment_mode, $discount, $invoice_no, $payment_date,
                                 $status);
            }

            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION['success_message'] = $id > 0 ? 
                    "Payment #$id updated successfully!" : 
                    "New payment created successfully!";
                header("Location: payment.php");
                exit();
            } else {
                $error_message = "No changes made.";
            }

            $stmt->close();
        } catch (Exception $e) {
            $error_message = "Error saving payment: " . $e->getMessage();
            error_log("Payment Save Error: " . $e->getMessage());
        }
    }
}

// If editing, fetch existing payment data
if ($payment_id > 0) {
    $query = "SELECT * FROM payments WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();

    if (!$payment) {
        $_SESSION['error_message'] = "Payment not found.";
        header("Location: payment.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $payment_id > 0 ? 'Edit' : 'Add' ?> Payment</title>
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
        .btn-primary {
            background-color: #b08968;
            border: none;
        }
        .is-invalid {
            border-color: #dc3545;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <h1 class="mb-4"><?= $payment_id > 0 ? 'Edit' : 'Add' ?> Payment <?= $payment_id > 0 ? '#'.htmlspecialchars($payment_id) : '' ?></h1>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <div class="card-body">
                <form id="paymentForm" method="post" novalidate>
                    <?php if ($payment_id > 0): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($payment_id) ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="guestName" class="form-label">Guest Name</label>
                        <input type="text" class="form-control" id="guestName" name="guestName" 
                               value="<?= htmlspecialchars($payment['guest_name'] ?? '') ?>" 
                               pattern="^[a-zA-Z ]{3,}$" required>
                        <div class="invalid-feedback">Please enter a valid guest name (only letters, min 3 characters).</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="roomType" class="form-label">Room Type</label>
                        <input type="text" class="form-control" id="roomType" name="roomType" 
                               value="<?= htmlspecialchars($payment['room_type'] ?? '') ?>" 
                               required minlength="3">
                        <div class="invalid-feedback">Room Type is required and must be at least 3 characters.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" class="form-control" id="amount" name="amount" 
                               value="<?= htmlspecialchars($payment['amount'] ?? '') ?>" 
                               step="0.01" min="1" required>
                        <div class="invalid-feedback">Please enter a valid amount greater than zero.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="paymentMode" class="form-label">Payment Mode</label>
                        <select class="form-select" id="paymentMode" name="paymentMode" required>
                            <option value="" disabled>Select Payment Mode</option>
                            <option value="Credit Card" <?= ($payment['payment_mode'] ?? '') === 'Credit Card' ? 'selected' : '' ?>>Credit Card</option>
                            <option value="Debit Card" <?= ($payment['payment_mode'] ?? '') === 'Debit Card' ? 'selected' : '' ?>>Debit Card</option>
                            <option value="Cash" <?= ($payment['payment_mode'] ?? '') === 'Cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="Online Payment" <?= ($payment['payment_mode'] ?? '') === 'Online Payment' ? 'selected' : '' ?>>Online Payment</option>
                        </select>
                        <div class="invalid-feedback">Please select a payment mode.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="discount" class="form-label">Discount (%)</label>
                        <input type="number" class="form-control" id="discount" name="discount" 
                               value="<?= htmlspecialchars($payment['discount'] ?? '0') ?>" 
                               step="0.01" min="0" max="100">
                        <div class="invalid-feedback">Please enter a valid discount percentage (0-100).</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="invoiceNumber" class="form-label">Invoice Number</label>
                        <input type="text" class="form-control" id="invoiceNumber" name="invoiceNumber" 
                               value="<?= htmlspecialchars($payment['invoice_no'] ?? '') ?>" 
                               required minlength="5">
                        <div class="invalid-feedback">Invoice Number is required and must be at least 5 characters.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="paymentDate" class="form-label">Payment Date</label>
                        <input type="date" class="form-control" id="paymentDate" name="paymentDate" 
                               value="<?= htmlspecialchars($payment['payment_date'] ?? '') ?>" 
                               required>
                        <div class="invalid-feedback">Please select a valid payment date.</div>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> <?= $payment_id > 0 ? 'Update' : 'Save' ?> Payment
                        </button>
                        <a href="payment.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('paymentForm').addEventListener('submit', function(event) {
            let formValid = true;
            const fields = document.querySelectorAll('.form-control, .form-select');
            
            fields.forEach(function(field) {
                if (!field.checkValidity()) {
                    field.classList.add('is-invalid');
                    formValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            const discount = document.getElementById('discount');
            if (discount.value < 0 || discount.value > 100) {
                discount.classList.add('is-invalid');
                formValid = false;
            }

            if (!formValid) {
                event.preventDefault();
                event.stopPropagation();
            }
        });

        // Real-time validation
        document.querySelectorAll('.form-control, .form-select').forEach(field => {
            field.addEventListener('input', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    </script>
</body>
</html>