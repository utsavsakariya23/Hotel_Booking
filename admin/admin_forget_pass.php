<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e3f2fd;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            width: 400px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #b08968;
            border: none;
        }
        .btn-primary:hover {
            background-color: #9c7358;
        }
        .back-to-login {
            text-align: center;
            margin-top: 15px;
        }
        .back-to-login a {
            color: #b08968;
            text-decoration: none;
            font-weight: 500;
        }
        .back-to-login a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2 class="text-center mb-4">Forgot Password</h2>
        <form method="post" id="forgotPasswordForm">
            <div class="mb-3">
                <label for="email" class="form-label">Enter your Email:</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                <div class="error-message" id="emailError"></div>
            </div>
            <div class="mb-3" id="otpField" style="display: none;">
                <label for="otp" class="form-label">Enter OTP:</label>
                <input type="text" id="otp" name="otp" class="form-control" placeholder="Enter OTP" required>
                <div class="error-message" id="otpError"></div>
            </div>
            <button type="button" id="submitEmail" class="btn btn-primary w-100">Submit</button>
            <button type="button" id="submitOtp" class="btn btn-primary w-100" style="display: none;">Verify OTP</button>
            <div class="back-to-login">
                <a href="admin_login.php">← Back to Login</a>
            </div>
        </form>
    </div>

    <script>
        const emailButton = document.getElementById('submitEmail');
        const otpField = document.getElementById('otpField');
        const otpButton = document.getElementById('submitOtp');
        const emailInput = document.getElementById('email');
        const otpInput = document.getElementById('otp');
        const emailError = document.getElementById('emailError');
        const otpError = document.getElementById('otpError');

        emailButton.addEventListener('click', function() {
            if (validateEmail(emailInput.value)) {
                emailError.textContent = '';
                otpField.style.display = 'block';
                emailButton.style.display = 'none';
                otpButton.style.display = 'block';
            } else {
                emailError.textContent = 'Please enter a valid email address.';
            }
        });

        otpButton.addEventListener('click', function() {
            if (validateOtp(otpInput.value)) {
                otpError.textContent = '';
                window.location.href = 'admin_change_pass.php';
            } else {
                otpError.textContent = 'Please enter a valid 6-digit OTP.';
            }
        });

        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function validateOtp(otp) {
            const otpRegex = /^\d{6}$/;
            return otpRegex.test(otp);
        }
    </script>
</body>
</html>