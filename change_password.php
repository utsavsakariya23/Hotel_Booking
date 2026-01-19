<?php
require_once 'include/db_connection.php';
$con = getDBConnection();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle password change form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changePassword'])) {
    $currentPassword = $_POST['currentPassword'] ?? '';
    $newPassword = $_POST['newPassword'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    
    // Validate inputs
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $_SESSION['error_message'] = "All fields are required";
        header("Location: change_password.php");
        exit();
    }
    
    if ($newPassword !== $confirmPassword) {
        $_SESSION['error_message'] = "New passwords do not match";
        header("Location: change_password.php");
        exit();
    }
    
    if (strlen($newPassword) < 6) {
        $_SESSION['error_message'] = "Password must be at least 6 characters long";
        header("Location: change_password.php");
        exit();
    }

    // Get current password from database
    $stmt = $con->prepare("SELECT Password FROM tblusers WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $_SESSION['error_message'] = "User not found";
        header("Location: login.php");
        exit();
    }

    $user = $result->fetch_assoc();
    
    // Verify current password (using MD5 to match your registration system)
    if (md5($currentPassword) !== $user['Password']) {
        $_SESSION['error_message'] = "Current password is incorrect";
        header("Location: change_password.php");
        exit();
    }

    // Update password in database
    $newPasswordHash = md5($newPassword);
    $updateStmt = $con->prepare("UPDATE tblusers SET Password = ? WHERE id = ?");
    $updateStmt->bind_param("si", $newPasswordHash, $user_id);
    
    if ($updateStmt->execute()) {
        $_SESSION['success_message'] = "Password changed successfully!";
        header("Location: profile_info.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error updating password: " . $con->error;
        header("Location: change_password.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Hotel Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e6f7f9;
            font-family: 'Playfair Display', serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .header {
            padding: 0px 50px;
            background-color: #f8f9fa;
        }
        .footer {
            padding: 80px 0;
            background-color: #f8f9fa;
            margin-top: auto;
        }
        .form-container {
            background-color: #f4ede4;
            width: 100%;
            max-width: 400px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .btn-secondary {
            background-color: rgb(164, 139, 103);
            border: none;
            color: white;
        }
        .btn-secondary:hover {
            background-color: rgb(140, 120, 90);
        }
        .back-to-login a {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: rgb(164, 139, 103);
            text-decoration: none;
        }
        .back-to-login a:hover {
            color: rgb(164, 139, 103);
            text-decoration: underline;
        }
        .error-message {
            color: red;
            font-size: 14px;
            display: none;
        }
        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <?php include 'profile.php'; ?>
    </div>

    <div class="form-container">
        <h2 class="text-center mb-4">Change Password</h2>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error_message'] ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success_message'] ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <form method="post" id="changePasswordForm">
            <div class="mb-3">
                <label for="currentPassword" class="form-label">Current Password:</label>
                <input type="password" id="currentPassword" name="currentPassword" class="form-control" placeholder="Enter current password" required>
                <div class="error-message" id="currentPasswordError">Current password is required</div>
            </div>
            <div class="mb-3">
                <label for="newPassword" class="form-label">New Password:</label>
                <input type="password" id="newPassword" name="newPassword" class="form-control" placeholder="Enter new password" required>
                <div class="error-message" id="newPasswordError">Password must be at least 6 characters</div>
            </div>
            <div class="mb-3">
                <label for="confirmPassword" class="form-label">Confirm Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Confirm new password" required>
                <div class="error-message" id="confirmPasswordError">Passwords do not match</div>
            </div>
            <button type="submit" name="changePassword" class="btn btn-secondary w-100">Change Password</button>
            <div class="back-to-login">
                <a href="profile_info.php">← Back to Profile</a>
            </div>
        </form>
    </div>


    <script>
        document.getElementById('changePasswordForm').addEventListener('submit', function(event) {
            let isValid = true;
            const currentPassword = document.getElementById('currentPassword');
            const newPassword = document.getElementById('newPassword');
            const confirmPassword = document.getElementById('confirmPassword');

            // Validate current password
            if (currentPassword.value.trim() === '') {
                document.getElementById('currentPasswordError').style.display = 'block';
                isValid = false;
            } else {
                document.getElementById('currentPasswordError').style.display = 'none';
            }

            // Validate new password
            if (newPassword.value.length < 6) {
                document.getElementById('newPasswordError').style.display = 'block';
                isValid = false;
            } else {
                document.getElementById('newPasswordError').style.display = 'none';
            }

            // Validate password confirmation
            if (newPassword.value !== confirmPassword.value) {
                document.getElementById('confirmPasswordError').style.display = 'block';
                isValid = false;
            } else {
                document.getElementById('confirmPasswordError').style.display = 'none';
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>