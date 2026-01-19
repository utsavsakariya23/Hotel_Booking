<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments</title>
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
        <h1 class="mb-4">Payments</h1>
        <div class="d-flex justify-content-between mb-3">
            <a href="add_payment.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add Payment</a>
            <input type="text" class="form-control w-25" placeholder="Search payments">
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Guest Name</th>
                            <th>Room Type</th>
                            <th>Amount</th>
                            <th>Payment Mode</th>
                            <th>Discount</th>
                            <th>Invoice No.</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>John Doe</td>
                            <td>Deluxe Room</td>
                            <td>$500</td>
                            <td>Credit Card</td>
                            <td>$50</td>
                            <td>INV-20240301</td>
                            <td>2024-03-01</td>
                            <td><span class="badge bg-success">Paid</span></td>
                            <td>
                                <a href="edit_payment.php?id=1" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="delete_payment.php?id=1" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Jane Smith</td>
                            <td>Suite</td>
                            <td>$800</td>
                            <td>Cash</td>
                            <td>$100</td>
                            <td>INV-20240310</td>
                            <td>2024-03-10</td>
                            <td><span class="badge bg-secondary">Pending</span></td>
                            <td>
                                <a href="edit_payment.php?id=2" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="delete_payment.php?id=2" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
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
