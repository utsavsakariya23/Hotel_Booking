<?php
// session_start();
require_once 'include/db_connection.php';

// Check if already logged in
if (isset($_SESSION['admin'])) {
    header("Location: admin/dashboard.php");
    exit();
} elseif (isset($_SESSION['user'])) {
    header("Location: " . ($_SESSION['url'] ?? 'homepage.php'));
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_btn'])) {
    $em = $_POST['email'];
    $pwd = $_POST['password'];

    // Query the correct table (tblusers instead of registration)
    $stmt = $con->prepare("SELECT * FROM tblusers WHERE EmailId = ?");
    $stmt->bind_param("s", $em);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify password (using md5 to match your registration)
        if (md5($pwd) === $row['Password']) {
            if ($row['is_verified'] == 1) { // Check verification status
                $_SESSION['profile_photo'] = !empty($row['profile_image']) 
                    ? 'uploads/' . $row['profile_image'] 
                    : 'images/default-profile.png';

                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $row['id'];

                if ($row['role'] === 'admin') {
                    $_SESSION['admin'] = $row['EmailId'];
                    header("Location: admin/dashboard.php");
                } else {
                    $_SESSION['user'] = $row['EmailId'];
                    $redirect_url = $_GET['redirect'] ?? 'homepage.php';
                    $_SESSION['url'] = urldecode($redirect_url);
                    header("Location: " . $redirect_url);
                }
                exit();
            } else {
                setcookie("error", "Email is not verified", time() + 5, "/");
                header("Location: login.php");
                exit();
            }
        }
    }
    
    // If we get here, login failed
    setcookie("error", "Incorrect email or password", time() + 5, "/");
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hotel Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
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
        .login-container {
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
        .btn-secondary {
            background-color: rgb(164, 139, 103);
            border: none;
            color: white;
        }
        .text-decoration-none {
            color: rgb(164, 139, 103);
        }
        .text-decoration-none:hover {
            color: rgb(164, 139, 103);
        }
        .error {
            color: red;
            font-size: 14px;
        }
        label.error {
            display: block;
            margin-top: 5px;
        }
        input.error {
            border-color: red;
        }
        input.valid {
            border-color: #28a745;
        }
    </style>
</head>
<body>

<div class="header">
    <?php include 'header.php'; ?>
</div>

<div class="login-container">
    <h3 class="text-center mb-4">Sign In</h3>

    <?php if (isset($_COOKIE['error'])): ?>
        <div class="alert alert-danger text-center">
            <?= htmlspecialchars($_COOKIE['error']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" id="loginForm">
        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="text" class="form-control" name="email" id="email" placeholder="Enter your email">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password:</label>
            <div class="input-group">
                <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password">
                <button class="btn btn-outline-secondary" type="button" id="togglePassword">Show</button>
            </div>
            <div class="text-end mt-1">
                <a href="forgot_pass.php" class="text-decoration-none">Forgot Password?</a>
            </div>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Remember me</label>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-secondary" name="login_btn" id="loginButton">Sign In</button>
        </div>
        <div class="text-center mt-3">
            <span>New User? <a href="register.php" class="text-decoration-none">Sign Up</a></span>
        </div>
    </form>
</div>

<div class="footer">
    <?php include 'footer.php'; ?>
</div>

<script>
    // Add form validation
    $(document).ready(function() {
        $("#loginForm").validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                    minlength: 6
                }
            },
            messages: {
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address"
                },
                password: {
                    required: "Please enter your password",
                    minlength: "Password must be at least 6 characters"
                }
            },
            errorElement: "div",
            errorClass: "error",
            highlight: function(element) {
                $(element).addClass("is-invalid").removeClass("is-valid");
            },
            unhighlight: function(element) {
                $(element).addClass("is-valid").removeClass("is-invalid");
            },
            submitHandler: function(form) {
                // This will only be called if form is valid
                form.submit();
            }
        });
    });

    // Keep your existing password toggle
    document.getElementById("togglePassword").addEventListener("click", function() {
        const password = document.getElementById("password");
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);
        this.textContent = type === "password" ? "Show" : "Hide";
    });
</script>

</body>
</html>

