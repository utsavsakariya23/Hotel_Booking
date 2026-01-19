<?php
// Start session and include necessary files
require_once '../include/db_connection.php';
$con = getDBConnection();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get current user data from database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM tblusers WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate and sanitize inputs
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    
    // Validate inputs
    $errors = [];
    
    if (empty($name) || !preg_match("/^[a-zA-Z ]{3,}$/", $name)) {
        $errors['name'] = "Please enter a valid name (only letters, min 3 characters).";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    }
    
    if (empty($phone) || !preg_match("/^[0-9+]{10,15}$/", $phone)) {
        $errors['phone'] = "Please enter a valid phone number (min 10 digits, only numbers and +).";
    }
    
    // Handle profile image upload
    $profile_image = $user['profile_image']; // Keep existing image by default
    
    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "../uploads/profile_images/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        // Generate unique filename
        $imageFileType = strtolower(pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION));
        $new_filename = "user_" . $user_id . "_" . time() . "." . $imageFileType;
        $target_file = $target_dir . $new_filename;
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
        if ($check === false) {
            $errors['profile_image'] = "File is not an image.";
        }
        
        // Check file size (max 2MB)
        if ($_FILES["profile_image"]["size"] > 2000000) {
            $errors['profile_image'] = "Sorry, your file is too large (max 2MB).";
        }
        
        // Allow certain file formats
        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            $errors['profile_image'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
        }
        
        if (empty($errors['profile_image'])) {
            if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
                $profile_image = $new_filename;
                // Delete old image if it exists
                if (!empty($user['profile_image']) && file_exists($target_dir . $user['profile_image'])) {
                    unlink($target_dir . $user['profile_image']);
                }
            } else {
                // Add detailed error information
                $upload_errors = [
                    0 => 'There is no error, the file uploaded with success',
                    1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
                    2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
                    3 => 'The uploaded file was only partially uploaded',
                    4 => 'No file was uploaded',
                    6 => 'Missing a temporary folder',
                    7 => 'Failed to write file to disk.',
                    8 => 'A PHP extension stopped the file upload.',
                ];
                $error_code = $_FILES['profile_image']['error'];
                $errors['profile_image'] = "File upload error: " . ($upload_errors[$error_code] ?? 'Unknown error');
                
                // Also check directory permissions
                if (!is_writable($target_dir)) {
                    $errors['profile_image'] .= " (Upload directory is not writable)";
                }
            }
        }
    }
    
    // If no errors, update database
    if (empty($errors)) {
        $update_query = "UPDATE tblusers SET FullName = ?, EmailId = ?, MobileNumber = ?, profile_image = ? WHERE id = ?";
        $update_stmt = $con->prepare($update_query);
        $update_stmt->bind_param("ssssi", $name, $email, $phone, $profile_image, $user_id);
        
        if ($update_stmt->execute()) {
            $_SESSION['success_message'] = "Profile updated successfully!";
            header("Location: profile.php");
            exit();
        } else {
            $errors['database'] = "Error updating profile: " . $con->error;
        }
    }
}

require_once 'sidebar_header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .is-invalid {
            border-color: #dc3545;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
        }
        .main-content {
            padding: 10px 20px;
            margin-top: 10px;
        }
        .card {
            margin: 0 auto;
            max-width: 700px;
        }
        .profile-image-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #b08968;
        }
        .image-upload-btn {
            display: block;
            margin: 10px auto 0;
            width: fit-content;
        }
        .image-upload-input {
            display: none;
        }
    </style>
</head>
<body>

<?php include 'sidebar_header.php'; ?>

<div class="main-content">
    <h1 class="mb-3">Update Profile</h1>
    
    <?php if (isset($errors['database'])): ?>
        <div class="alert alert-danger"><?php echo $errors['database']; ?></div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <form id="profileForm" action="update_profile.php" method="POST" enctype="multipart/form-data" novalidate>
                <!-- Profile Image Upload -->
                <div class="profile-image-container">
                    <?php if (!empty($user['profile_image'])): ?>
                        <img src="../uploads/profile_images/<?php echo htmlspecialchars($user['profile_image']); ?>" class="profile-image" id="profileImagePreview" alt="Profile Image">
                    <?php else: ?>
                        <img src="../images/default-profile.jpg" class="profile-image" id="profileImagePreview" alt="Default Profile Image">
                    <?php endif; ?>
                    <label for="profile_image" class="btn btn-outline-primary image-upload-btn mt-2">
                        <i class="fas fa-camera me-2"></i>Change Photo
                    </label>
                    <input type="file" id="profile_image" name="profile_image" class="image-upload-input" accept="image/*">
                    <?php if (isset($errors['profile_image'])): ?>
                        <div class="text-danger small mt-2"><?php echo $errors['profile_image']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                           id="name" name="name" value="<?php echo htmlspecialchars($user['FullName'] ?? ''); ?>" 
                           required pattern="^[a-zA-Z ]{3,}$">
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                    <?php else: ?>
                        <div class="invalid-feedback">Please enter a valid name (only letters, min 3 characters).</div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                           id="email" name="email" value="<?php echo htmlspecialchars($user['EmailId'] ?? ''); ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                    <?php else: ?>
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" 
                           id="phone" name="phone" value="<?php echo htmlspecialchars($user['MobileNumber'] ?? ''); ?>" 
                           required minlength="10" maxlength="15" pattern="^[0-9+]+$">
                    <?php if (isset($errors['phone'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                    <?php else: ?>
                        <div class="invalid-feedback">Please enter a valid phone number (min 10 digits, only numbers and +).</div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="profile.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(event) {
    let formValid = true;
    const fields = document.querySelectorAll('.form-control');
    
    fields.forEach(function(field) {
        if (!field.checkValidity()) {
            field.classList.add('is-invalid');
            formValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (!formValid) {
        event.preventDefault();
    }
});

// Real-time validation
document.querySelectorAll('.form-control').forEach(function(input) {
    input.addEventListener('input', function() {
        if (this.checkValidity()) {
            this.classList.remove('is-invalid');
        } else {
            this.classList.add('is-invalid');
        }
    });
});

// Preview image before upload
document.getElementById('profile_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('profileImagePreview').src = event.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>