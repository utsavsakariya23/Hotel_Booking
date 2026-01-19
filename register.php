<?php
require_once 'include/db_connection.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require('PHPMailer\PHPMailer.php');
require('PHPMailer\SMTP.php');
require('PHPMailer\Exception.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $fullName = $_POST['FullName'] ?? '';
    $mobileNumber = $_POST['MobileNumber'] ?? '';
    $email = $_POST['EmailId'] ?? '';
    $password = $_POST['Password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    $errors = [];
    
    if (empty($fullName) || !preg_match('/^[a-zA-Z\s]+$/', $fullName)) {
        $errors[] = "Enter a valid full name (only letters and spaces)";
    }
    
    if (empty($mobileNumber) || !preg_match('/^\d{10}$/', $mobileNumber)) {
        $errors[] = "Enter a valid 10-digit mobile number";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address";
    }
    
    if (empty($password) || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
        $errors[] = "Password must be at least 8 characters with uppercase, number, and special character";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    if (empty($errors)) {
        try {
            $dbh = getDBConnection();

            // Check if email exists
            $checkStmt = $dbh->prepare("SELECT id FROM tblusers WHERE EmailId = ?");
            $checkStmt->bind_param("s", $email); // Bind the email parameter
            $checkStmt->execute();
            $checkStmt->store_result(); // Store the result to check the number of rows

            if ($checkStmt->num_rows > 0) { // Use num_rows instead of rowCount()
                $error_message = "Email already registered. Please use a different email.";
            } else {
                // Insert user with is_verified=0
                $hashedPassword = md5($password);
                $insertStmt = $dbh->prepare("
                    INSERT INTO tblusers 
                    (FullName, MobileNumber, EmailId, Password, RegDate, is_verified) 
                    VALUES (?, ?, ?, ?, NOW(), 0)
                ");
                $insertStmt->bind_param("ssss", $fullName, $mobileNumber, $email, $hashedPassword);
                $insertStmt->execute();

                // Generate verification token
                $token = bin2hex(random_bytes(50));
                $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

                // Store token in verification table
                $tokenStmt = $dbh->prepare("
                    INSERT INTO tbluser_verification 
                    (email, token, expires_at) 
                    VALUES (?, ?, ?)
                ");
                $tokenStmt->bind_param("sss", $email, $token, $expires);
                $tokenStmt->execute();

                // Send verification email
                $mail = new PHPMailer(true);

                try {
                    $mail = new PHPMailer(true);
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'rutvikshira26@gmail.com';
                    $mail->Password = 'rlqu ylaq djag hnfs';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->SMTPDebug = 0; // Disable debug output
                
                    $mail->setFrom('rutvikshira26@gmail.com', 'hotel management');
                    $mail->addAddress($email);
                    $mail->isHTML(true);
                    $mail->Subject = 'Verify Your Email Address';
                    $verificationLink = "http://localhost/hotel1/verify-mail.php?email=" . urlencode($email) . "&token=$token";
                        $mail->Body = "
                        <div style='font-family: \"Playfair Display\", serif; max-width: 600px; margin: 0 auto; padding: 30px; background-color: #f4ede4; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);'>
                            <h2 style='color: #5e0b15; text-align: center; margin-bottom: 20px;'>Welcome to Our Hotel Management System!</h2>
                            
                            <p style='color: #333; font-size: 16px; line-height: 1.6; margin-bottom: 25px;'>
                                Thank you for registering with us. To complete your registration, please verify your email address by clicking the button below:
                            </p>
                            
                            <div style='text-align: center; margin: 30px 0;'>
                                <a href='$verificationLink' style='background-color: rgb(164, 139, 103); color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;'>
                                    Verify Email Address
                                </a>
                            </div>
                            
                            <p style='color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 5px;'>
                                If you didn't request this account, please ignore this email.
                            </p>
                            
                            <p style='color: #666; font-size: 14px; line-height: 1.6;'>
                                <strong>Note:</strong> This verification link will expire in 24 hours.
                            </p>
                            
                            <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center;'>
                                <p style='color: #888; font-size: 12px;'>
                                    Hotel Management System<br>
                                    [Your Hotel Name]<br>
                                    [Your Hotel Address]
                                </p>
                            </div>
                        </div>
                    ";

                    if ($mail->send()) {
                        $_SESSION['signup_message'] = "Registration successful! Please check your email to verify your account.";
                        header("Location: register.php");
                        exit();
                    } else {
                        throw new Exception('Mailer Error: ' . $mail->ErrorInfo);
                    }
                } catch (Exception $e) {
                    $error_message = "Email could not be sent. Please try again later.";
                    error_log($e->getMessage()); // Log the error
                }
            }
        } catch (Exception $e) {
            // Delete user if verification email failed
            if (isset($insertStmt)) {
                $deleteStmt = $dbh->prepare("DELETE FROM tblusers WHERE EmailId = ?");
                $deleteStmt->bind_param("s", $email);
                $deleteStmt->execute();
            }
            $error_message = "Registration failed. Please try again later.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Garamond', serif;
            background-color: #f4f1ea;
        }
        .signup-container {
            background: white;
            padding: 25px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }
        h2 {
            color: #5e0b15;
            font-weight: bold;
            font-size: 22px;
        }
        .signup-btn {
            background-color: #5e0b15;
            color: white;
            border: none;
            padding: 8px;
            font-size: 14px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
        }
        .signup-btn:hover {
            background-color: #e6c88b;
            color: #5e0b15;
        }
        input {
            width: 100%;
            padding: 6px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-label {
            font-size: 13px;
            font-weight: bold;
        }
        .invalid-feedback {
            font-size: 11px;
            color: red;
            margin-top: 0px;
            margin-bottom: 0px;
        }
        a {
            color: #5e0b15;
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
        }
        a:hover {
            text-decoration: underline;
        }
        .small {
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="signup-container">
        <h2 class="text-center">Sign Up</h2>
        
        <?php if (isset($error_message)): ?>
    <div class="alert alert-danger"><?= $error_message; ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['signup_message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['signup_message']; ?></div>
    <?php unset($_SESSION['signup_message']); ?>
<?php endif; ?>

        <form id="signupForm" action="register.php" method="POST" class="needs-validation" novalidate>
            <div class="mb-2">
                <label for="FullName" class="form-label">Full Name:</label>
                <input type="text" class="form-control form-control-sm" id="FullName" name="FullName" 
                       pattern="^[a-zA-Z\s]+$" required>
                <div class="invalid-feedback">Enter a valid name (only letters and spaces).</div>
            </div>

            <div class="mb-2">
                <label for="MobileNumber" class="form-label">Mobile Number:</label>
                <input type="text" class="form-control form-control-sm" id="MobileNumber" name="MobileNumber" 
                       pattern="\d{10}" required>
                <div class="invalid-feedback">Enter a valid 10-digit mobile number.</div>
            </div>

            <div class="mb-2">
                <label for="EmailId" class="form-label">Email Address:</label>
                <input type="email" class="form-control form-control-sm" id="EmailId" name="EmailId" required>
                <div class="invalid-feedback">Enter a valid email address.</div>
            </div>

            <div class="mb-2">
                <label for="Password" class="form-label">Password:</label>
                <input type="password" class="form-control form-control-sm" id="Password" name="Password" 
                       pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$" required>
                <div class="invalid-feedback">
                    Password must be at least 8 characters, include an uppercase letter, a number, and a special character.
                </div>
            </div>

            <div class="mb-2">
                <label for="confirm_password" class="form-label">Confirm Password:</label>
                <input type="password" class="form-control form-control-sm" id="confirm_password" 
                       name="confirm_password" required>
                <div class="invalid-feedback">Passwords must match.</div>
            </div>

            <button type="submit" class="btn signup-btn w-100">Sign Up</button>
        </form>

        <p class="text-center mt-3 small">
            By signing up, you agree to our 
            <a href="terms-of-use.php">Terms of Use</a> and 
            <a href="privacy-policy.php">Privacy Policy</a>.
        </p> 

        <p class="text-center small">
            Already have an account? <a href="login.php">Sign in here</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');

    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Password confirmation validation
    document.getElementById('confirm_password').addEventListener('input', function () {
        var password = document.getElementById('Password').value;
        var confirmPassword = this.value;
        if (password !== confirmPassword) {
            this.setCustomValidity('Passwords do not match.');
        } else {
            this.setCustomValidity('');
        }
    });
})();
</script>
</body>
</html>