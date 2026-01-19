<?php
require_once '../include/db_connection.php'; // Make sure your db_connection.php has $conn
 // Ensure $con is assigned from the included db_connection.php
 $con = getDBConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $features = $_POST['features'];

    // Handle image upload
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $image = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);
    }

    $sql = "INSERT INTO rooms (title, description, price, image, features)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssdss", $title, $description, $price, $image, $features);

    if ($stmt->execute()) {
        header("Location: rooms.php?success=1");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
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
        @media (max-width: 768px) {
            .form-container {
                margin-left: 0;
                margin-top: 56px;
            }
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?> <!-- Optional: If you're using a shared header/sidebar -->

    <div class="form-container">
        <div class="card p-4">
            <h3 class="mb-4">Add New Room</h3>
            <form id="addRoomForm" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="title" class="form-label">Room Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Room Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price (in ₹)</label>
                    <input type="number" name="price" class="form-control" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="features" class="form-label">Features (comma-separated)</label>
                    <input type="text" name="features" class="form-control" placeholder="WiFi, TV, AC, Balcony" required>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Room Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>

                <button type="submit" class="btn btn-success">Add Room</button>
                <a href="rooms.php" class="btn btn-secondary">Back to Rooms</a>

                

            </form>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            // jQuery Validation
            $('#addRoomForm').validate({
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
                        required: true,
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
                        required: "Please upload a room image.",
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
        });
    </script>
</body>
</html>