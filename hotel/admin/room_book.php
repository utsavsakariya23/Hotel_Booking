<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #b08968;
            border: none;
        }
        .btn-primary:hover {
            background-color: #9c7358;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <h1 class="mb-4">Room Bookings</h1>
        <div class="d-flex justify-content-between mb-3">
            <a href="add_roombook.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add Booking</a>
            <input type="text" class="form-control w-25" placeholder="Search bookings">
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Guest Name</th>
                            <th>Room Type</th>
                            <th>Room No</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Special Requests</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>John Doe</td>
                            <td>Deluxe Room</td>
                            <td>105</td>
                            <td>2024-03-01</td>
                            <td>2024-03-05</td>
                            <td>decorate</td>
                            <td><span class="badge bg-success">Confirmed</span></td>
                            <td>
                                <a href="edit_booking.php?id=1" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="delete_booking.php?id=1" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Jane Smith</td>
                            <td>Suite</td>
                            <td>108</td>
                            <td>2024-03-10</td>
                            <td>2024-03-15</td>
                            <td>clean</td>
                            <td><span class="badge bg-secondary">Pending</span></td>
                            <td>
                                <a href="edit_booking.php?id=2" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="delete_booking.php?id=2" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
