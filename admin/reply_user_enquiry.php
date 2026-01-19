<?php
require_once '../include/db_connection.php';
$con = getDBConnection();
$enquiry_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($enquiry_id <= 0) {
    $_SESSION['error_message'] = "Invalid enquiry ID";
    header("Location: user_enquiry.php");
    exit();
}

// Fetch enquiry details from database
$query = "SELECT * FROM user_enquiries WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $enquiry_id);
$stmt->execute();
$result = $stmt->get_result();
$enquiry = $result->fetch_assoc();

if (!$enquiry) {
    $_SESSION['error_message'] = "Enquiry not found";
    header("Location: user_enquiry.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reply to User Enquiry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4ede4;
            font-family: 'Arial', sans-serif;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .is-invalid {
            border-color: #dc3545;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
        }
        .original-enquiry {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #0d6efd;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <h2 class="text-center mb-4">Reply to User Enquiry</h2>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $_SESSION['error_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="card">
            <form id="replyForm" action="submit_reply.php" method="post" novalidate>
                <input type="hidden" name="enquiry_id" value="<?php echo $enquiry_id; ?>">
                
                <div class="mb-3">
                    <label class="form-label">User Name</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($enquiry['name']); ?>" readonly>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">User Email</label>
                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($enquiry['email']); ?>" readonly>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($enquiry['subject']); ?>" readonly>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Original Enquiry</label>
                    <div class="original-enquiry">
                        <?php echo nl2br(htmlspecialchars($enquiry['message'])); ?>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="reply_message" class="form-label">Your Reply</label>
                    <textarea class="form-control" id="reply_message" name="reply_message" 
                              rows="6" placeholder="Type your reply here..." required minlength="10"></textarea>
                    <div class="invalid-feedback">Please enter a reply of at least 10 characters.</div> 
                </div>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-paper-plane me-2"></i> Send Reply
                    </button>
                    <a href="user_enquiry.php" class="btn btn-secondary px-4">
                        <i class="fas fa-times me-2"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        document.getElementById('replyForm').addEventListener('submit', function(event) {
            const replyField = document.getElementById('reply_message');
            const minLength = parseInt(replyField.getAttribute('minlength'));
            
            if (replyField.value.trim().length < minLength) {
                replyField.classList.add('is-invalid');
                event.preventDefault();
            } else {
                replyField.classList.remove('is-invalid');
            }
        });

        // Real-time validation as user types
        document.getElementById('reply_message').addEventListener('input', function() {
            const minLength = parseInt(this.getAttribute('minlength'));
            if (this.value.trim().length >= minLength) {
                this.classList.remove('is-invalid');
            }
        });
    </script>
</body>
</html>