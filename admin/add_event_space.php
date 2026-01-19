<?php
require_once '../include/db_connection.php'; // Make sure your db_connection.php has $conn
$con = getDBConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $amenities = $_POST['amenities'];

    // Handle image upload
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $image = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);
    }

    $sql = "INSERT INTO event_spaces (title, description, price, capacity, image, amenities)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssdss", $title, $description, $price, $capacity, $image, $amenities);

    if ($stmt->execute()) {
        header("Location: event_spaces.php?success=1");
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
    <title>Add Event Space</title>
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
    <?php include 'sidebar_header.php'; ?> <!-- Optional shared header/sidebar -->

    <div class="form-container">
        <div class="card p-4">
            <h3 class="mb-4">Add New Event Space</h3>
            <form id="addEventSpaceForm" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="title" class="form-label">Event Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price (in ₹)</label>
                    <input type="number" name="price" class="form-control" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="capacity" class="form-label">Capacity (number of guests)</label>
                    <input type="number" name="capacity" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="amenities" class="form-label">Amenities (comma-separated)</label>
                    <input type="text" name="amenities" class="form-control" placeholder="Stage, Catering, Lighting, Parking" required>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Event Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>

                <button type="submit" class="btn btn-success">Add Event Space</button>
                <a href="event_spaces.php" class="btn btn-secondary">Back to Events</a>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#addEventSpaceForm').validate({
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
                    capacity: {
                        required: true,
                        number: true,
                        min: 1
                    },
                    amenities: {
                        required: true
                    },
                    image: {
                        required: true,
                        extension: "jpg|jpeg|png|gif"
                    }
                },
                messages: {
                    title: "Please enter a title with at least 3 characters.",
                    description: "Please enter a description with at least 10 characters.",
                    price: "Please enter a valid price greater than 0.",
                    capacity: "Please enter a valid capacity greater than 0.",
                    amenities: "Please list some amenities.",
                    image: "Please upload a valid image (jpg, jpeg, png, gif)."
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