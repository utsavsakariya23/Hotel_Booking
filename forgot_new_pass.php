<?php
require_once 'include/db_connection.php';

// Check if user has valid verified OTP session
if (!isset($_SESSION['password_reset']['email'])) {
    $_SESSION['error'] = "Invalid password reset request. Please start the process again.";
    header("Location: forgot_new_password.php");
    exit();
}

$error = '';
$success = '';
$con = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $email = $_SESSION['password_reset']['email'];
    
    // Validate passwords
    if (empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long";
    } else {
        // Begin transaction
        $con->begin_transaction();
        
        try {
            // Verify the user exists and get current password for comparison
            $check_stmt = $con->prepare("SELECT id, Password FROM tblusers WHERE EmailId = ?");
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            $user = $result->fetch_assoc();
            
            if (!$user) {
                throw new Exception("User with this email not found in our system.");
            }
            
            // Check if new password is same as old one (MD5 comparison only)
            if (md5($password) === $user['Password']) {
                throw new Exception("New password cannot be same as old password.");
            }
            
            // Generate new password hash using MD5
            $hashed_password = md5($password);
            
            // Update password in database
            $update_stmt = $con->prepare("UPDATE tblusers SET Password = ? WHERE EmailId = ?");
            $update_stmt->bind_param("ss", $hashed_password, $email);
            
            if (!$update_stmt->execute()) {
                throw new Exception("Database error: " . $update_stmt->error);
            }
            
            // Verify the password was actually changed
            if ($con->affected_rows === 0) {
                throw new Exception("Password update failed - no rows affected.");
            }
            
            // Clear used OTP tokens for this email
            $delete_stmt = $con->prepare("DELETE FROM password_token WHERE email = ?");
            $delete_stmt->bind_param("s", $email);
            $delete_stmt->execute();
            
            // Commit transaction
            $con->commit();
            
            $success = "Password updated successfully! You can now login with your new password.";
            
            // Clear the session
            unset($_SESSION['password_reset']);
            
            // Redirect to login after 5 seconds
            header("Refresh: 5; url=login.php");
            
        } catch (Exception $e) {
            $con->rollback();
            $error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Hotel Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e6f7f9;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .form-container {
            background-color: #f4ede4;
            font-family: 'Playfair Display', serif;
            width: 100%;
            max-width: 400px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .btn-primary {
            background-color: rgb(164, 139, 103);
            border: none;
            color: white;
        }
        .btn-primary:hover {
            background-color: rgb(140, 115, 80);
        }
        .alert {
            margin-bottom: 20px;
        }
        .password-strength {
            height: 5px;
            background: #ddd;
            margin-top: 5px;
            border-radius: 5px;
            overflow: hidden;
        }
        .password-strength span {
            display: block;
            height: 100%;
            width: 0;
            transition: width 0.3s, background 0.3s;
        }
        .password-match {
            font-size: 0.875rem;
            margin-top: 5px;
        }
        .password-match.valid {
            color: #28a745;
        }
        .password-match.invalid {
            color: #dc3545;
        }
        .back-to-login a {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: rgb(164, 139, 103);
            text-decoration: none;
        }
        .back-to-login a:hover {
            color: rgb(140, 115, 80);
        }
    </style>
</head>
<body>
    <div class="header">
        <?php include 'header.php'; ?>
    </div>

    <div class="form-container">
        <h2 class="text-center mb-4">Set New Password</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <div class="text-center mt-3">
                <a href="login.php" class="btn btn-primary">Go to Login</a>
            </div>
        <?php else: ?>
            <form method="post" id="resetPasswordForm">
                <div class="mb-3">
                    <label for="password" class="form-label">New Password:</label>
                    <input type="password" id="password" name="password" class="form-control" 
                           placeholder="Enter new password (min 8 characters)" required minlength="8">
                    <div class="password-strength">
                        <span id="passwordStrength"></span>
                    </div>
                    <small class="text-muted">Password must be at least 8 characters long</small>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                           placeholder="Confirm new password" required minlength="8">
                    <div id="passwordMatchMessage" class="password-match"></div>
                </div>
                <button type="submit" class="btn btn-primary w-100" id="submitBtn">Reset Password</button>
                
                <div class="back-to-login">
                    <a href="login.php">← Back to Login</a>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <div class="footer">
        <?php include 'footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength indicator
        document.getElementById('password')?.addEventListener('input', function() {
            const strengthBar = document.getElementById('passwordStrength');
            const strength = calculatePasswordStrength(this.value);
            
            strengthBar.style.width = strength.percentage + '%';
            strengthBar.style.backgroundColor = strength.color;
        });

        function calculatePasswordStrength(password) {
            let strength = 0;
            
            // Length contributes up to 50%
            strength += Math.min(50, (password.length / 8) * 50);
            
            // Contains both lower and uppercase letters
            if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) strength += 10;
            
            // Contains numbers
            if (password.match(/([0-9])/)) strength += 10;
            
            // Contains special characters
            if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) strength += 20;
            
            // Same characters (weakness)
            if (password.match(/^(.)\1+$/)) strength = 0;
            
            strength = Math.min(100, Math.round(strength));
            
            let color;
            if (strength < 30) color = '#dc3545';
            else if (strength < 70) color = '#ffc107';
            else color = '#28a745';
            
            return { percentage: strength, color: color };
        }

        // Real-time password matching validation
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const matchMessage = document.getElementById('passwordMatchMessage');
        
        if (passwordInput && confirmPasswordInput) {
            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                
                if (password && confirmPassword) {
                    if (password === confirmPassword) {
                        matchMessage.textContent = "Passwords match!";
                        matchMessage.className = "password-match valid";
                        return true;
                    } else {
                        matchMessage.textContent = "Passwords do not match!";
                        matchMessage.className = "password-match invalid";
                        return false;
                    }
                } else {
                    matchMessage.textContent = "";
                    return false;
                }
            }
            
            passwordInput.addEventListener('input', checkPasswordMatch);
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
            
            // Form submission validation
            document.getElementById('resetPasswordForm')?.addEventListener('submit', function(e) {
                if (!checkPasswordMatch()) {
                    e.preventDefault();
                    confirmPasswordInput.focus();
                }
            });
        }
    </script>
</body>
</html>