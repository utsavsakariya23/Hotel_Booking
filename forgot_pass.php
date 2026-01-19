<?php
require_once 'include/db_connection.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require('PHPMailer/PHPMailer.php');
require('PHPMailer/SMTP.php');
require('PHPMailer/Exception.php');

// Initialize variables
$error = '';
$success = '';
$show_otp_field = false;
$email = '';
$con = getDBConnection();

// Handle AJAX OTP verification
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    if (isset($_POST['otp'])) {
        $response = ['success' => false, 'message' => ''];
        
        if (!empty($_SESSION['password_reset'])) {
            $user_otp = trim($_POST['otp']);
            $stored_otp = $_SESSION['password_reset']['otp'];
            
            if (time() > $_SESSION['password_reset']['expires']) {
                $response['message'] = "OTP has expired. Please request a new one.";
                unset($_SESSION['password_reset']);
            } elseif ($_SESSION['password_reset']['attempts'] >= 3) {
                $response['message'] = "Too many incorrect attempts. Please request a new OTP.";
                unset($_SESSION['password_reset']);
            } elseif ($user_otp == $stored_otp) {
                $_SESSION['password_reset']['verified'] = true;
                $response['success'] = true;
                $response['redirect'] = 'forgot_new_pass.php';
            } else {
                $_SESSION['password_reset']['attempts']++;
                $remaining_attempts = 3 - $_SESSION['password_reset']['attempts'];
                $response['message'] = "Invalid OTP. $remaining_attempts attempts remaining.";
            }
        } else {
            $response['message'] = "OTP session expired. Please request a new OTP.";
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
}

function sendMail($to, $subject, $otp, $userName) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'rutvikshira26@gmail.com';
        $mail->Password = 'rlqu ylaq djag hnfs';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->SMTPDebug = 0;
        
        // Recipients
        $mail->setFrom('rutvikshira26@gmail.com', 'Hotel Management');
        $mail->addAddress($to);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { color: #2c3e50; text-align: center; }
        .otp-box { 
            background: #f8f9fa; 
            border: 1px dashed #ddd; 
            padding: 15px; 
            text-align: center; 
            font-size: 24px; 
            font-weight: bold; 
            margin: 20px 0; 
            color: #e74c3c;
        }
        .footer { 
            margin-top: 30px; 
            font-size: 12px; 
            color: #7f8c8d; 
            text-align: center; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="header">Your One-Time Password (OTP)</h2>
        <p>Hello '.htmlspecialchars($userName).',</p>
        <p>Your OTP for password reset is:</p>
        
        <div class="otp-box">'.$otp.'</div>
        
        <p>This OTP is valid for 5 minutes. Please do not share this code with anyone.</p>
        <p>If you didn\'t request this OTP, please ignore this email.</p>
        
        <div class="footer">
            <p>© '.date('Y').' Hotel Management. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
';

        // Plain text version
        $mail->AltBody = "Hello $userName,\n\nYour OTP for password reset is: $otp\n\nThis OTP is valid for 5 minutes. Please do not share this code.\n\nIf you didn't request this OTP, please ignore this message.";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email'])) {
        // Email submission
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Check if email exists in database
            $query = "SELECT id, FullName FROM tblusers WHERE EmailId = ?";
            $stmt = $con->prepare($query);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                // Generate OTP (6 digits)
                $otp = rand(100000, 999999);
                
                // Store OTP in session
                $_SESSION['password_reset'] = [
                    'email' => $email,
                    'otp' => $otp,
                    'expires' => time() + 300, // 5 minutes expiration
                    'attempts' => 0 // OTP attempt counter
                ];
                
                // Send OTP via email using PHPMailer
                $subject = "Password Reset OTP";
                if (sendMail($email, $subject, $otp, $user['FullName'])) {
                    $success = "OTP has been sent to your email address";
                    $show_otp_field = true;
                } else {
                    $error = "Failed to send OTP. Please try again.";
                    unset($_SESSION['password_reset']);
                }
            } else {
                $error = "Email address not found in our system";
            }
        } else {
            $error = "Please enter a valid email address";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Hotel Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e6f7f9;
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
        .alert {
            margin-bottom: 20px;
        }
        .otp-timer {
            color: #6c757d;
            font-size: 0.9rem;
            text-align: center;
            margin-top: 10px;
        }
        #loadingSpinner {
            display: none;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <?php include 'header.php'; ?>
    </div>

    <div class="form-container">
        <h2 class="text-center mb-4">Forgot Password</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="post" id="forgotPasswordForm">
            <div class="mb-3">
                <label for="email" class="form-label">Enter your Email:</label>
                <input type="email" id="email" name="email" class="form-control" 
                       placeholder="Enter your email" required
                       value="<?php echo htmlspecialchars($email); ?>"
                       <?php echo $show_otp_field ? 'readonly' : ''; ?>>
            </div>
            
            <?php if ($show_otp_field): ?>
            <div class="mb-3" id="otpField">
                <label for="otp" class="form-label">Enter OTP:</label>
                <input type="text" id="otp" name="otp" class="form-control" 
                       placeholder="Enter 6-digit OTP" required maxlength="6"
                       pattern="\d{6}" title="Please enter exactly 6 digits">
                <div class="otp-timer" id="otpTimer">OTP expires in <span id="countdown">5:00</span></div>
            </div>
            <?php endif; ?>
            
            <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                <?php echo $show_otp_field ? 'Verify OTP' : 'Send OTP'; ?>
                <span id="loadingSpinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            </button>
            
            <div class="back-to-login">
                <a href="login.php">← Back to Login</a>
            </div>
        </form>
    </div>

    <div class="footer">
        <?php include 'footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const submitBtn = document.getElementById('submitBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            
            if (document.getElementById('otpField')) {
                // OTP verification - handle with AJAX
                submitBtn.disabled = true;
                loadingSpinner.style.display = 'inline-block';
                
                const formData = new FormData(this);
                
                fetch(window.location.href, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = data.redirect;
                    } else {
                        // Show error message
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-danger';
                        alertDiv.textContent = data.message;
                        
                        // Remove any existing alerts
                        const existingAlerts = document.querySelectorAll('.alert');
                        existingAlerts.forEach(alert => alert.remove());
                        
                        // Insert new alert
                        document.querySelector('.form-container').insertBefore(alertDiv, document.querySelector('form'));
                        
                        // Update remaining attempts display
                        if (data.message.includes('attempts remaining')) {
                            const otpInput = document.getElementById('otp');
                            otpInput.value = '';
                            otpInput.focus();
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    loadingSpinner.style.display = 'none';
                });
            } else {
                // Email submission - submit normally
                this.submit();
            }
        });

        // Initialize countdown timer if OTP field exists
        if (document.getElementById('otpField')) {
            let timeLeft = 300; // 5 minutes in seconds
            const timerElement = document.getElementById('countdown');
            
            const countdown = setInterval(() => {
                timeLeft--;
                
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                
                timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                
                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    timerElement.textContent = "OTP expired";
                    timerElement.style.color = "red";
                    document.getElementById('submitBtn').disabled = true;
                }
            }, 1000);
        }
    </script>
</body>
</html>