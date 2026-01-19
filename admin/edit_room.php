<?php
require_once '../include/db_connection.php';
$con = getDBConnection();
// Check if room ID is provided
$room_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch existing room data
$room = null;
if ($room_id > 0) {
    $stmt = $con->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $room = $result->fetch_assoc();

    if (!$room) {
        header("Location: rooms.php?error=Room not found");
        exit();
    }
} else {
    header("Location: rooms.php?error=Invalid room ID");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $features = $_POST['features'];

    // Handle image upload
    $image = $room['image']; // Keep existing image by default

    if (!empty($_FILES['image']['name'])) {
        // Delete old image if exists
        if (!empty($room['image']) && file_exists("uploads/" . $room['image'])) {
            unlink("uploads/" . $room['image']);
        }

        // Upload new image with unique name
        $targetDir = "uploads/";
        $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $image = uniqid('room_', true) . '.' . $ext;
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);
    }

    // Update room in database
    $sql = "UPDATE rooms SET 
            title = ?, 
            description = ?, 
            price = ?, 
            image = ?, 
            features = ? 
            WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssdssi", $title, $description, $price, $image, $features, $room_id);

    if ($stmt->execute()) {
        header("Location: rooms.php?success=Room updated successfully");
        exit();
    } else {
        $error = "Error updating room: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .form-container {
            margin-left: 260px;
            margin-top: 56px;
            padding: 30px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        label.error {
            color: #dc3545;
            font-size: 0.9em;
            margin-top: 5px;
        }
        .current-image {
            max-width: 200px;
            max-height: 200px;
            margin-bottom: 15px;
        }
        @media (max-width: 768px) {
            .form-container {
                margin-left: 0;
                margin-top: 56px;
            }
        }
    </style>
</head>
<body>
<?php include 'sidebar_header.php'; ?>

<div class="form-container">
    <div class="card p-4">
        <h3 class="mb-4">Edit Room</h3>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form id="editRoomForm" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Room Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($room['title']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Room Description</label>
                <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($room['description']); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price (in ₹)</label>
                <input type="number" name="price" class="form-control" step="0.01" value="<?php echo htmlspecialchars($room['price']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="features" class="form-label">Features (comma-separated)</label>
                <input type="text" name="features" class="form-control" value="<?php echo htmlspecialchars($room['features']); ?>" placeholder="WiFi, TV, AC, Balcony" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Room Image</label>
                <?php if (!empty($room['image'])): ?>
                    <div>
                        <p>Current Image:</p>
                        <img src="uploads/<?php echo htmlspecialchars($room['image']); ?>?v=<?php echo time(); ?>" class="current-image img-thumbnail">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                <img id="previewImage" class="mt-2" style="max-width: 200px; display: none;">
                <small class="text-muted">Leave blank to keep current image</small>
            </div>

            <button type="submit" class="btn btn-primary">Update Room</button>
            <a href="rooms.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        // jQuery Validation
        $('#editRoomForm').validate({
            rules: {
                title: {
                    required: true,
                    minlength: 3
                },
                description: {
                    required: true,
                    minlength: 10
                },
                price: {
                    required: true,
                    number: true,
                    min: 1
                },
                features: {
                    required: true
                },
                image: {
                    extension: "jpg|jpeg|png|gif"
                }
            },
            messages: {
                title: {
                    required: "Please enter a room title.",
                    minlength: "Room title must be at least 3 characters long."
                },
                description: {
                    required: "Please enter a room description.",
                    minlength: "Description must be at least 10 characters long."
                },
                price: {
                    required: "Please enter the room price.",
                    number: "Please enter a valid number.",
                    min: "Price must be greater than 0."
                },
                features: {
                    required: "Please enter room features."
                },
                image: {
                    extension: "Only image files (jpg, jpeg, png, gif) are allowed."
                }
            },
            errorElement: 'label',
            errorPlacement: function (error, element) {
                error.insertAfter(element);
            },
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            }
        });

        // Image preview
        $('#imageInput').on('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#previewImage').attr('src', e.target.result).show();
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>

<?php if (isset($_GET['success'])): ?>
<script>
    $(document).ready(function () {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "<?php echo htmlspecialchars($_GET['success']); ?>",
            confirmButtonColor: '#3085d6'
        });
    });
</script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
<script>
    $(document).ready(function () {
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: "<?php echo htmlspecialchars($_GET['error']); ?>",
            confirmButtonColor: '#d33'
        });
    });
</script>
<?php endif; ?>
</body>
</html>
