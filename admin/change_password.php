<?php
// Start session and include necessary files
require_once '../include/db_connection.php';
$con = getDBConnection();
include 'sidebar_header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Initialize variables
$errors = [];
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $user_id = $_SESSION['user_id'];
    
    // Validate current password
    $query = "SELECT Password FROM tblusers WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // Use MD5 for verification since that's how passwords are stored in your DB
    if (md5($current_password) !== $user['Password']) {
        $errors['current_password'] = "Current password is incorrect";
    }
    
    // Validate new password
    if (strlen($new_password) < 8) {
        $errors['new_password'] = "Password must be at least 8 characters long";
    } elseif (!preg_match("/[A-Z]/", $new_password)) {
        $errors['new_password'] = "Password must contain at least one uppercase letter";
    } elseif (!preg_match("/[0-9]/", $new_password)) {
        $errors['new_password'] = "Password must contain at least one number";
    } elseif (!preg_match("/[@$!%*?&]/", $new_password)) {
        $errors['new_password'] = "Password must contain at least one special character";
    } elseif ($new_password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match";
    }
    
    // If no errors, update password
    if (empty($errors)) {
        // Continue using MD5 for new passwords to match existing format
        $hashed_password = md5($new_password);
        $update_query = "UPDATE tblusers SET Password = ? WHERE id = ?";
        $update_stmt = $con->prepare($update_query);
        $update_stmt->bind_param("si", $hashed_password, $user_id);
        
        if ($update_stmt->execute()) {
            $success = "Password changed successfully!";
        } else {
            $errors['database'] = "Error updating password: " . $con->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Profile</title>
  <style>
    .card {
      margin-top: -140px;
      margin-left: 25%;
      max-width: 500px;
      width: 100%;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 2px 4px 8px rgba(0, 0, 0, 0.1);
      align-self: center;
    }
    /* .main-content {
      margin-top: -20px;
      padding: 20px;
    } */
  </style>
</head>
<body>
  <?php include 'sidebar_header.php'; ?>
  <div class="main-content">
    <div class="card">
      <h3 class="text-center mb-3">Change Password</h3>
      
      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php endif; ?>
      
      <?php if (isset($errors['database'])): ?>
        <div class="alert alert-danger"><?php echo $errors['database']; ?></div>
      <?php endif; ?>
      
      <form action="change_password.php" method="POST" id="passwordForm">
        <div class="mb-3">
          <label for="current_password" class="form-label">Current Password</label>
          <input type="password" class="form-control <?php echo isset($errors['current_password']) ? 'is-invalid' : ''; ?>" 
                 id="current_password" name="current_password" required>
          <?php if (isset($errors['current_password'])): ?>
            <div class="invalid-feedback"><?php echo $errors['current_password']; ?></div>
          <?php endif; ?>
        </div>
        
        <div class="mb-3">
          <label for="new_password" class="form-label">New Password</label>
          <input type="password" class="form-control <?php echo isset($errors['new_password']) ? 'is-invalid' : ''; ?>" 
                 id="new_password" name="new_password" required>
          <?php if (isset($errors['new_password'])): ?>
            <div class="invalid-feedback"><?php echo $errors['new_password']; ?></div>
          <?php else: ?>
            <div class="form-text">At least 8 chars, 1 uppercase, 1 number, 1 special character.</div>
          <?php endif; ?>
        </div>
        
        <div class="mb-3">
          <label for="confirm_password" class="form-label">Confirm New Password</label>
          <input type="password" class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>" 
                 id="confirm_password" name="confirm_password" required>
          <?php if (isset($errors['confirm_password'])): ?>
            <div class="invalid-feedback"><?php echo $errors['confirm_password']; ?></div>
          <?php endif; ?>
        </div>
        
        <button type="submit" class="btn btn-primary w-100">Change Password</button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('passwordForm').addEventListener('submit', function(event) {
      const password = document.getElementById('new_password').value;
      const confirmPassword = document.getElementById('confirm_password').value;
      const passwordPattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

      if (!passwordPattern.test(password)) {
        alert('Password must be at least 8 characters long and include one uppercase letter, one number, and one special character.');
        event.preventDefault();
      } else if (password !== confirmPassword) {
        alert('Passwords do not match.');
        event.preventDefault();
      }
    });
  </script>
</body>
</html>