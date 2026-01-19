<?php
include '../include/db_connection.php' // Adjust the path as needed
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Rooms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .main-content {
            margin-left: 260px;
            margin-top: 56px;
            padding: 30px;
            transition: margin-left 0.3s ease-in-out;
        }
        .main-content.collapsed {
            margin-left: 0;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                margin-top: 56px;
            }
        }
    </style>
</head>
<body>
    <?php include('sidebar_header.php'); // Your sidebar and header ?>
    
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Room List</h3>
            <a href="add_room.php" class="btn btn-primary">+ Add Room</a>
        </div>

        <div class="row">
            <?php
            $con = getDBConnection();
            $query = "SELECT * FROM rooms"; // Ensure 'rooms' table exists
            $result = mysqli_query($con, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                echo '
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="../uploads/' . $row['image'] . '" class="card-img-top" height="200" style="object-fit: cover;" alt="Room Image">
                        <div class="card-body">
                            <h5 class="card-title">' . $row['title'] . '</h5>
                            <p class="card-text">' . $row['description'] . '</p>
                            <p class="card-text text-muted">₹' . $row['price'] . ' per night</p>
                            <a href="edit_room.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_room.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm">Delete</a>
                        </div>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>
</body>
</html>
