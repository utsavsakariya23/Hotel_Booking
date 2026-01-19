<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer</title>
    <style>
        footer {
            background-color: #4A3C26;
            color: #f5f5dc;
            padding: px 0;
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
        }

        .social-icons a {
            color: #f5f5dc;
            margin-right: 10px;
            font-size: 20px;
        }

        .footer-bottom {
            border-top: 1px solid #f5f5dc;
            text-align: center;
            padding-top: 15px;
            margin-top: 20px;
        }

        .subscribe-input {
            border: 1px solid #f5f5dc;
            padding: 10px;
            width: 250px;
            background: transparent;
            color: #f5f5dc;
            text-align: center;
        }

        .subscribe-button {
            background-color: #a48b66;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <footer>
        <div class="footer-container" id="footer">
            <!-- About Section -->
            <div class="footer-section">
                <h4>About Marriott Hotels</h4>
                <p><strong>Marriott Hotels</strong> is a symbol of timeless luxury, blending heritage with modern elegance. Established in <strong>Rajasthan in 1992</strong>, we take pride in offering a royal experience inspired by the grandeur of India’s palaces.</p>
                <p>Step into a world of refined sophistication, where each moment is an experience in itself.</p>
            </div>

            <!-- Contact Section -->
            <div class="footer-section">
                <h4>Contact Us</h4>
                <p><strong>Email:</strong> info@Marriotthotels.com</p>
                <p><strong>Phone:</strong> +91 8238650390</p>
                <p><strong>Location:</strong> Jaipur, Rajasthan, India</p>
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <!-- Newsletter Section -->
            <div class="footer-section">
                <h4>Subscribe to Our Newsletter</h4>
                <p>Get the latest updates on luxury experiences.</p>
                <input type="email" placeholder="Enter Your Email" class="subscribe-input">
                <button class="subscribe-button">SUBSCRIBE</button>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; 2025 Marriott Hotels | Crafted for Royal Indulgence</p>
        </div>
    </footer>

    <!-- FontAwesome for Icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>

</html>