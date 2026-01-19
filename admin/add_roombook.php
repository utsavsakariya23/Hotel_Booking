<?php
include '../include/db_connection.php';
$con = getDBConnection();
$msg = '';
$type = '';

// Show success/failure message via SESSION
if (isset($_SESSION['msg']) && isset($_SESSION['type'])) {
    $msg = $_SESSION['msg'];
    $type = $_SESSION['type'];
    unset($_SESSION['msg'], $_SESSION['type']); // Clear message after displaying
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $num_persons = (int)$_POST['person']; // Changed from number_of_persons to num_persons
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $room_type = $_POST['room_type'];
    $payment_method = $_POST['payment_method'];
    $status = $_POST['status'];

    // Validation
    if (
        empty($name) || empty($phone) || empty($email) || empty($num_persons) ||
        empty($checkin) || empty($checkout) || empty($room_type) || empty($payment_method) || empty($status)
    ) {
        $_SESSION['msg'] = "All fields are required.";
        $_SESSION['type'] = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['msg'] = "Invalid email format.";
        $_SESSION['type'] = "danger";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $_SESSION['msg'] = "Invalid phone number.";
        $_SESSION['type'] = "danger";
    } elseif (strtotime($checkin) >= strtotime($checkout)) {
        $_SESSION['msg'] = "Check-out must be after check-in.";
        $_SESSION['type'] = "danger";
    } else {
        // Changed number_of_persons to num_persons to match your database schema
        $stmt = $con->prepare("INSERT INTO room_bookings (name, phone, email, num_persons, check_in_date, check_out_date, room_type, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisssss", $name, $phone, $email, $num_persons, $checkin, $checkout, $room_type, $payment_method, $status);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "Room booking added successfully!";
            $_SESSION['type'] = "success";
        } else {
            $_SESSION['msg'] = "Failed to add booking: " . $con->error;
            $_SESSION['type'] = "danger";
        }
    }

    // Always redirect to prevent resubmission on refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Room Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body {
      background-color: #f4ede4;
    }
    .main-content {
      margin-left: 260px;
      padding: 30px;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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
    <h1 class="mb-4">Add Room Booking</h1>

    <?php if (!empty($msg)): ?>
      <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
        <?= $msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-body">
        <form id="bookingForm" action="" method="POST" novalidate>
          <div class="mb-3">
            <label for="name" class="form-label">Guest Name</label>
            <input type="text" class="form-control" id="name" name="name" required pattern="^[a-zA-Z ]{3,}$">
            <div class="invalid-feedback">Enter a valid name (min 3 letters).</div>
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone" pattern="^[0-9]{10}$" required>
            <div class="invalid-feedback">Enter a valid 10-digit phone number.</div>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
            <div class="invalid-feedback">Enter a valid email address.</div>
          </div>

          <div class="mb-3">
            <label for="person" class="form-label">Number of Persons</label>
            <select class="form-control" id="person" name="person" required>
              <option value="" disabled selected>Select</option>
              <option>1</option>
              <option>2</option>
              <option>3</option>
              <option>4</option>
            </select>
            <div class="invalid-feedback">Select number of persons.</div>
          </div>

          <div class="mb-3">
            <label for="checkin" class="form-label">Check-in Date</label>
            <input type="date" class="form-control" id="checkin" name="checkin" required>
            <div class="invalid-feedback">Select a valid check-in date.</div>
          </div>

          <div class="mb-3">
            <label for="checkout" class="form-label">Check-out Date</label>
            <input type="date" class="form-control" id="checkout" name="checkout" required>
            <div class="invalid-feedback">Check-out must be after check-in.</div>
          </div>

          <div class="mb-3">
            <label for="room_type" class="form-label">Room Type</label>
            <select class="form-control" id="room_type" name="room_type" required>
              <option value="" disabled selected>Select Room Type</option>
              <option>Single Room</option>
              <option>Double Room</option>
              <option>Standard Room</option>
              <option>Luxury Room</option>
              <option>Maharaja Suite</option>
            </select>
            <div class="invalid-feedback">Select room type.</div>
          </div>

          <div class="mb-3">
            <label for="payment_method" class="form-label">Payment Method</label>
            <select class="form-control" id="payment_method" name="payment_method" required>
              <option value="" disabled selected>Select Payment Method</option>
              <option>Cash</option>
              <option>Credit card</option>
              <option>Bank Transfer</option>
            </select>
            <div class="invalid-feedback">Select payment method.</div>
          </div>

          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control" id="status" name="status" required>
              <option value="" disabled selected>Select Status</option>
              <option>Confirmed</option>
              <option>Pending</option>
              <option>Canceled</option>
            </select>
            <div class="invalid-feedback">Select status.</div>
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Submit</button>
            <a href="room_book.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- jQuery Validation + Auto-hide alert -->
  <script>
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('checkin').setAttribute('min', today);
    document.getElementById('checkout').setAttribute('min', today);

    $(document).ready(function () {
      setTimeout(() => $(".alert").fadeOut("slow"), 5000);

      $('#bookingForm').on('submit', function (e) {
        let valid = true;

        $('#bookingForm input, #bookingForm select').each(function () {
          const input = $(this);
          if (!input.val()) {
            input.addClass('is-invalid');
            valid = false;
          } else {
            input.removeClass('is-invalid');
          }
        });

        const namePattern = /^[a-zA-Z ]{3,}$/;
        const phonePattern = /^[0-9]{10}$/;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!namePattern.test($('#name').val())) {
          $('#name').addClass('is-invalid'); valid = false;
        }

        if (!phonePattern.test($('#phone').val())) {
          $('#phone').addClass('is-invalid'); valid = false;
        }

        if (!emailPattern.test($('#email').val())) {
          $('#email').addClass('is-invalid'); valid = false;
        }

        const checkin = new Date($('#checkin').val());
        const checkout = new Date($('#checkout').val());
        if (checkin >= checkout) {
          $('#checkout').addClass('is-invalid'); valid = false;
        }

        if (!valid) {
          e.preventDefault();
          e.stopPropagation();
        }
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>