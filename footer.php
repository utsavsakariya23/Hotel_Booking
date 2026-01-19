<?php
require_once 'include/db_connection.php';
$con = getDBConnection();
// Initialize variables
$subscription_message = '';
$subscription_success = false;

// Fetch footer content from database
$footer = [];
try {
    $query = "SELECT * FROM footer_content LIMIT 1";
    $result = $con->query($query);
    if ($result) {
        $footer = $result->fetch_assoc() ?: [];
    }
} catch (Exception $e) {
    error_log("Footer content fetch error: " . $e->getMessage());
}

// Handle newsletter subscription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe_email'])) {
    $email = filter_var($_POST['subscribe_email'], FILTER_SANITIZE_EMAIL);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            // Check if email exists first
            $check_query = "SELECT id FROM newsletter_subscribers WHERE email = ?";
            $check_stmt = $con->prepare($check_query);
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();
            $check_stmt->store_result();
            
            if ($check_stmt->num_rows > 0) {
                $subscription_message = "You're already subscribed! Thank you for your interest.";
            } else {
                // Insert new subscriber
                $insert_query = "INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (?, NOW())";
                $stmt = $con->prepare($insert_query);
                $stmt->bind_param("s", $email);
                
                if ($stmt->execute()) {
                    $subscription_message = "Thank you for subscribing!";
                    $subscription_success = true;
                    
                    // Clear the email field on success
                    echo '<script>document.getElementById("subscribeEmail").value = "";</script>';
                }
            }
        } catch (mysqli_sql_exception $e) {
            error_log("Subscription error: " . $e->getMessage());
            $subscription_message = "Our subscription service is currently unavailable. Please try again later.";
        }
    } else {
        $subscription_message = "Please enter a valid email address";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        footer {
            background-color: #4A3C26;
            color: #f5f5dc;
            padding: 40px 0;
            font-family: 'Georgia', serif;
        }
        .footer-container {
            width: 80%;
            margin: auto;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            text-align: left;
        }
        .footer-section {
            flex: 1;
            padding: 20px;
            min-width: 300px;
        }
        h4 {
            border-bottom: 2px solid #f5f5dc;
            padding-bottom: 8px;
            display: inline-block;
            margin-bottom: 15px;
        }
        .social-icons a {
            color: #f5f5dc;
            margin-right: 15px;
            font-size: 20px;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #a48b66;
            transform: scale(1.1);
        }
        .footer-bottom {
            border-top: 1px solid #f5f5dc;
            text-align: center;
            padding-top: 15px;
            margin-top: 20px;
            font-size: 0.9em;
        }
        .subscribe-input {
            border: 1px solid #f5f5dc;
            padding: 10px;
            width: 70%;
            background: transparent;
            color: #f5f5dc;
            margin-bottom: 10px;
            border-radius: 4px;
            transition: border-color 0.3s;
        }
        .subscribe-input:focus {
            outline: none;
            border-color: #a48b66;
        }
        .subscribe-button {
            background-color: #a48b66;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s;
            border-radius: 4px;
        }
        .subscribe-button:hover {
            background-color: #8a7250;
            transform: translateY(-2px);
        }
        .subscription-message {
            margin-top: 10px;
            font-style: italic;
            color: <?php echo $subscription_success ? '#a48b66' : '#dc3545'; ?>;
        }
        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                text-align: center;
                width: 90%;
            }
            .footer-section {
                padding: 15px 0;
            }
            .subscribe-input {
                width: 100%;
            }
        }
        .is-invalid {
            border-color: #dc3545 !important;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
            margin-top: 5px;
            font-size: 0.8em;
        }
    </style>
</head>
<body>

    <footer>
        <div class="footer-container" id="footer">
            <div class="footer-section">
                <h4>About Marriott Hotels</h4>
                <?php echo !empty($footer['about_section']) ? htmlspecialchars_decode($footer['about_section']) : 'About section content goes here.'; ?>
            </div>

            <div class="footer-section">
                <h4>Contact Us</h4>
                <p><strong>Email:</strong> <?php echo !empty($footer['contact_email']) ? htmlspecialchars($footer['contact_email']) : 'info@example.com'; ?></p>
                <p><strong>Phone:</strong> <?php echo !empty($footer['contact_phone']) ? htmlspecialchars($footer['contact_phone']) : '+1 234 567 890'; ?></p>
                <p><strong>Location:</strong> <?php echo !empty($footer['contact_location']) ? htmlspecialchars($footer['contact_location']) : 'City, Country'; ?></p>
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="<?php echo !empty($footer['facebook_link']) ? htmlspecialchars($footer['facebook_link']) : '#'; ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="<?php echo !empty($footer['instagram_link']) ? htmlspecialchars($footer['instagram_link']) : '#'; ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo !empty($footer['twitter_link']) ? htmlspecialchars($footer['twitter_link']) : '#'; ?>" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Subscribe to Our Newsletter</h4>
                <p><?php echo !empty($footer['newsletter_text']) ? htmlspecialchars($footer['newsletter_text']) : 'Get the latest updates and offers.'; ?></p>
                <form id="subscribeForm" method="post" novalidate>
                    <input type="email" name="subscribe_email" placeholder="Enter Your Email" 
                           class="subscribe-input form-control" id="subscribeEmail" required
                           value="<?php echo isset($_POST['subscribe_email']) ? htmlspecialchars($_POST['subscribe_email']) : ''; ?>">
                    <div id="emailError" class="invalid-feedback" style="display: none;">
                        Please enter a valid email address
                    </div>
                    <button type="submit" class="subscribe-button">SUBSCRIBE</button>
                    <?php if (!empty($subscription_message)): ?>
                        <div class="subscription-message"><?php echo $subscription_message; ?></div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p><?php echo !empty($footer['footer_bottom_text']) ? htmlspecialchars($footer['footer_bottom_text']) : '© '.date('Y').' All Rights Reserved'; ?></p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const subscribeForm = document.getElementById('subscribeForm');
        const emailField = document.getElementById('subscribeEmail');
        const emailError = document.getElementById('emailError');
        
        if (subscribeForm) {
            subscribeForm.addEventListener('submit', function(event) {
                // Reset previous states
                emailField.classList.remove('is-invalid');
                emailError.style.display = 'none';
                
                // Validate email
                if (!emailField.checkValidity() || emailField.value.trim() === '') {
                    emailField.classList.add('is-invalid');
                    emailError.style.display = 'block';
                    event.preventDefault();
                }
            });
        }
        
        if (emailField) {
            emailField.addEventListener('input', function() {
                if (this.checkValidity() && this.value.trim() !== '') {
                    this.classList.remove('is-invalid');
                    if (emailError) emailError.style.display = 'none';
                }
            });
        }
    });
    </script>
</body>
</html>