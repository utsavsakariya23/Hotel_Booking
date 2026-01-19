<?php
require_once 'include/db_connection.php';
$con = getDBConnection();
// Debugging: Output session contents
// echo "<pre>Session Contents:\n";
// print_r($_SESSION);
// echo "</pre>";

// Check if user is logged in using all possible session variables
$is_logged_in = false;
if (isset($_SESSION['user_id']) || isset($_SESSION['user']) || isset($_SESSION['user_email'])) {
    $is_logged_in = true;
    
    // Ensure user_id is set
    if (!isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
        $email = $_SESSION['user_email'];
        $stmt = $con->prepare("SELECT id FROM tblusers WHERE EmailId = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
        }
    }
}

if (!$is_logged_in) {
    // Debugging: Log why redirect is happening
    error_log("Redirecting to login.php - No valid session found");
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data from database
$query = "SELECT * FROM tblusers WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Debugging: Log database issue
    error_log("User not found in database - ID: $user_id");
    session_destroy();
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

$user_id = $_SESSION['user_id'];

// Get user data from database
$query = "SELECT * FROM tblusers WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['fullName'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    // Handle file upload
    $profileImage = $user['profile_image']; // Keep existing if no new file uploaded
    
    if (isset($_FILES['profilePicture']) && $_FILES['profilePicture']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileExt = pathinfo($_FILES['profilePicture']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExt;
        $targetPath = $uploadDir . $fileName;
        
        // Validate image
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($fileExt), $allowedTypes)) {
            if (move_uploaded_file($_FILES['profilePicture']['tmp_name'], $targetPath)) {
                // Delete old image if it exists
                if (!empty($user['profile_image']) && file_exists($uploadDir . $user['profile_image'])) {
                    unlink($uploadDir . $user['profile_image']);
                }
                $profileImage = $fileName;
            }
        }
    }
    
    // Update user data (removed address from query)
    $updateQuery = "UPDATE tblusers SET 
                    FullName = ?, 
                    MobileNumber = ?, 
                    profile_image = ? 
                    WHERE id = ?";
    $updateStmt = $con->prepare($updateQuery);
    $updateStmt->bind_param("sssi", $fullName, $phone, $profileImage, $user_id); // Changed to 4 parameters
    
    if ($updateStmt->execute()) {
        $_SESSION['success_message'] = "Profile updated successfully!";
        header("Location: profile_info.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error updating profile: " . $con->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Hotel Admin Panel</title>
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
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .profile-img {
            display: block;
            margin: 0 auto 15px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #a48b67;
        }
        .btn-primary {
            background-color: rgb(164, 139, 103);
            border: none;
        }
        .btn-primary:hover {
            background-color: rgb(140, 120, 90);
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
        <h2 class="text-center mb-4">Edit Profile</h2>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error_message'] ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success_message'] ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <form method="post" id="editProfileForm" enctype="multipart/form-data">
            <div class="text-center">
                <img id="profilePreview" src="<?= !empty($user['profile_image']) ? 'uploads/prfile_images/'.$user['profile_image'] : 'images/default-profile.png' ?>" class="profile-img" alt="Profile Picture">
            </div>
            <div class="mb-3">
                <label for="profilePicture" class="form-label">Profile Picture:</label>
                <input type="file" id="profilePicture" name="profilePicture" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label for="fullName" class="form-label">Full Name:</label>
                <input type="text" id="fullName" name="fullName" class="form-control" placeholder="Enter your full name" 
                value="<?= htmlspecialchars($user['FullName'] ?? '') ?>" required>
                <div class="error-message" id="nameError">Name must be at least 3 characters long</div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address:</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter email"
                value="<?= htmlspecialchars($user['EmailId'] ?? '') ?>" required readonly>
                <div class="error-message" id="emailError">Enter a valid email address</div>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number:</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter phone number" 
                value="<?= htmlspecialchars($user['MobileNumber'] ?? '') ?>" required>
                <div class="error-message" id="phoneError">Enter a valid phone number (10-15 digits)</div>
            </div>
            <!-- <div class="mb-3">
                <label for="address" class="form-label">Address:</label>
                <input type="text" id="address" name="address" class="form-control" placeholder="Enter address"
                value="<?= htmlspecialchars($user['address'] ?? '') ?>" required>
                <div class="error-message" id="addressError">Address is required</div>
            </div> -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <button type="submit" class="btn btn-secondary">Save Changes</button>
                <button type="button" onclick="location.href='change_password.php'" class="btn btn-secondary">Change Password</button>
            </div>
        </form>
    </div>
    <script>
        // Profile picture preview
        document.getElementById('profilePicture').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function() {
                    document.getElementById('profilePreview').src = reader.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Form validation
        document.getElementById('editProfileForm').addEventListener('submit', function(event) {
            let isValid = true;
            
            // Validate name
            if (document.getElementById('fullName').value.length < 3) {
                document.getElementById('nameError').style.display = 'block';
                isValid = false;
            } else {
                document.getElementById('nameError').style.display = 'none';
            }
            
            // Validate phone
            const phonePattern = /^[0-9]{10,15}$/;
            if (!phonePattern.test(document.getElementById('phone').value)) {
                document.getElementById('phoneError').style.display = 'block';
                isValid = false;
            } else {
                document.getElementById('phoneError').style.display = 'none';
            }
            
            // Validate address
            // if (document.getElementById('address').value.trim() === '') {
            //     document.getElementById('addressError').style.display = 'block';
            //     isValid = false;
            // } else {
            //     document.getElementById('addressError').style.display = 'none';
            // }
            
            if (!isValid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>