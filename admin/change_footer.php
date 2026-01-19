<?php
require_once '../include/db_connection.php';
$con = getDBConnection();
// Fetch current footer content
$query = "SELECT * FROM footer_content LIMIT 1";
$result = $con->query($query);
$footer = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $about_section = $con->real_escape_string($_POST['about_section']);
    $contact_email = $con->real_escape_string($_POST['contact_email']);
    $contact_phone = $con->real_escape_string($_POST['contact_phone']);
    $contact_location = $con->real_escape_string($_POST['contact_location']);
    $facebook_link = $con->real_escape_string($_POST['facebook_link']);
    $instagram_link = $con->real_escape_string($_POST['instagram_link']);
    $twitter_link = $con->real_escape_string($_POST['twitter_link']);
    $newsletter_text = $con->real_escape_string($_POST['newsletter_text']);
    $footer_bottom_text = $con->real_escape_string($_POST['footer_bottom_text']);

    // Update query
    $query = "UPDATE footer_content SET 
              about_section = '$about_section',
              contact_email = '$contact_email',
              contact_phone = '$contact_phone',
              contact_location = '$contact_location',
              facebook_link = '$facebook_link',
              instagram_link = '$instagram_link',
              twitter_link = '$twitter_link',
              newsletter_text = '$newsletter_text',
              footer_bottom_text = '$footer_bottom_text'
              WHERE id = 1";

    if ($con->query($query)) {
        $_SESSION['success_message'] = "Footer updated successfully!";
        header("Location: change_footer.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error updating footer: " . $con->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Footer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4ede4;
            font-family: 'Arial', sans-serif;
        }
        .main-content {
            margin-left: 280px;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
        .form-label {
            font-weight: 500;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <div class="container mt-4">
            <h2 class="text-center mb-4"><i class="fas fa-edit me-2"></i>Edit Footer</h2>
            
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['success_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $_SESSION['error_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

            <div class="card p-4">
                <form action="change_footer.php" method="post">
                    <!-- About Section -->
                    <div class="mb-3">
                        <label class="form-label">About Section</label>
                        <textarea class="form-control" name="about_section" rows="5" required><?php echo htmlspecialchars($footer['about_section']); ?></textarea>
                    </div>

                    <!-- Contact Section -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Contact Email</label>
                                <input type="email" class="form-control" name="contact_email" value="<?php echo htmlspecialchars($footer['contact_email']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Contact Phone</label>
                                <input type="text" class="form-control" name="contact_phone" value="<?php echo htmlspecialchars($footer['contact_phone']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Contact Location</label>
                                <input type="text" class="form-control" name="contact_location" value="<?php echo htmlspecialchars($footer['contact_location']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media Links -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label"><i class="fab fa-facebook me-2"></i>Facebook Link</label>
                                <input type="url" class="form-control" name="facebook_link" value="<?php echo htmlspecialchars($footer['facebook_link']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label"><i class="fab fa-instagram me-2"></i>Instagram Link</label>
                                <input type="url" class="form-control" name="instagram_link" value="<?php echo htmlspecialchars($footer['instagram_link']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label"><i class="fab fa-twitter me-2"></i>Twitter Link</label>
                                <input type="url" class="form-control" name="twitter_link" value="<?php echo htmlspecialchars($footer['twitter_link']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Newsletter Section -->
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-envelope me-2"></i>Newsletter Text</label>
                        <input type="text" class="form-control" name="newsletter_text" value="<?php echo htmlspecialchars($footer['newsletter_text']); ?>" required>
                    </div>

                    <!-- Footer Bottom -->
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-copyright me-2"></i>Footer Bottom Text</label>
                        <input type="text" class="form-control" name="footer_bottom_text" value="<?php echo htmlspecialchars($footer['footer_bottom_text']); ?>" required>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.remove();
            });
        }, 5000);
    </script>
</body>
</html>