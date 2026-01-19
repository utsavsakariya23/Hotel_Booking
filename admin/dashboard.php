<?php
session_start();
include "../include/db_connection.php";
$con = getDBConnection();

// Check if user is logged in
$is_logged_in = false;
if (isset($_SESSION['user_id']) || isset($_SESSION['user']) || isset($_SESSION['user_email'])) {
    $is_logged_in = true;
    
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
    header("Location: ../login.php");
    exit();
}

// Get dashboard statistics
$stats = [];

// Total Users
$query = "SELECT COUNT(*) as total_users FROM tblusers";
$result = mysqli_query($con, $query);
$stats['total_users'] = mysqli_fetch_assoc($result)['total_users'];

// Total Revenue (sum of all payments)
$query = "SELECT SUM(amount) as total_revenue FROM payments WHERE status = 'Paid'";
$result = mysqli_query($con, $query);
$stats['total_revenue'] = mysqli_fetch_assoc($result)['total_revenue'] ?? 0;

// Total Bookings (both room and event)
$query = "SELECT (SELECT COUNT(*) FROM room_bookings) + (SELECT COUNT(*) FROM event_bookings) as total_bookings";
$result = mysqli_query($con, $query);
$stats['total_bookings'] = mysqli_fetch_assoc($result)['total_bookings'];

// Recent Visitors (approximation - this would normally come from analytics)
$stats['visitors'] = rand(8000, 10000); // Placeholder - replace with actual analytics data

// Get monthly sales data for chart
$sales_data = [];
$query = "SELECT 
            MONTH(payment_date) as month, 
            SUM(amount) as monthly_sales 
          FROM payments 
          WHERE status = 'Paid' 
          GROUP BY MONTH(payment_date) 
          ORDER BY month";
$result = mysqli_query($con, $query);

// Initialize all months with 0
$monthly_sales = array_fill(1, 12, 0);
while ($row = mysqli_fetch_assoc($result)) {
    $monthly_sales[$row['month']] = $row['monthly_sales'];
}

// Get room booking counts by type
$room_types = [];
$query = "SELECT rt.name, COUNT(rb.id) as booking_count 
          FROM room_types rt
          LEFT JOIN room_bookings rb ON rb.room_type = rt.name
          GROUP BY rt.name";
$result = mysqli_query($con, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $room_types[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #f4ede4;
            font-family: 'Arial', sans-serif;
        }
        .sidebar {
            height: 100vh;
            background: linear-gradient(to bottom, #5c3d2e, #3a2721);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            z-index: 1000;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s;
            display: block;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #b08968;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
            overflow-x: hidden;
        }
        .btn-primary {
            background-color: #b08968;
            border: none;
        }
        .btn-primary:hover {
            background-color: #9c7358;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }
            .main-content {
                margin-left: 200px;
            }
        }
        @media (max-width: 768px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <!-- Dashboard Content -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card text-center p-3">
                    <h5>Total Users</h5>
                    <h2><?php echo number_format($stats['total_users']); ?></h2>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card text-center p-3">
                    <h5>Revenue</h5>
                    <h2>Rs <?php echo number_format($stats['total_revenue'], 2); ?></h2>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card text-center p-3">
                    <h5>Bookings</h5>
                    <h2><?php echo number_format($stats['total_bookings']); ?></h2>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card text-center p-3">
                    <h5>Visitors</h5>
                    <h2><?php echo number_format($stats['visitors']); ?></h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card">
                    <div class="card-header">Sales Overview (Last 6 Months)</div>
                    <div class="card-body">
                        <canvas id="salesChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header">Bookings by Room Type</div>
                    <div class="card-body">
                        <canvas id="roomTypeChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Bookings Table -->
        <div class="card mb-4">
            <div class="card-header">Recent Bookings</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Type</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Get recent bookings (last 5)
                            $query = "(SELECT 
                                        rb.id, 
                                        'Room' as type,
                                        rb.name as customer,
                                        rb.created_at as date,
                                        r.price as amount,
                                        rb.status
                                      FROM room_bookings rb
                                      JOIN rooms r ON rb.room_type = r.title
                                      ORDER BY rb.created_at DESC LIMIT 5)
                                      
                                      UNION ALL
                                      
                                      (SELECT 
                                        eb.id,
                                        'Event' as type,
                                        eb.name as customer,
                                        eb.created_at as date,
                                        eb.total as amount,
                                        'Confirmed' as status
                                      FROM event_bookings eb
                                      ORDER BY eb.created_at DESC LIMIT 5)
                                      
                                      ORDER BY date DESC LIMIT 5";
                            
                            $result = mysqli_query($con, $query);
                            
                            while ($booking = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                        <td>{$booking['id']}</td>
                                        <td>{$booking['type']}</td>
                                        <td>{$booking['customer']}</td>
                                        <td>" . date('M d, Y', strtotime($booking['date'])) . "</td>
                                        <td>Rs " . number_format($booking['amount'], 2) . "</td>
                                        <td><span class='badge " . ($booking['status'] == 'Confirmed' ? 'bg-success' : 'bg-warning') . "'>{$booking['status']}</span></td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Sales (Rs)',
                    data: [<?php echo implode(',', $monthly_sales); ?>],
                    borderColor: '#b08968',
                    backgroundColor: 'rgba(176, 137, 104, 0.1)',
                    borderWidth: 2,
                    pointRadius: 5,
                    pointBackgroundColor: '#b08968',
                    pointBorderColor: '#fff',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Room Type Chart
        const roomTypeCtx = document.getElementById('roomTypeChart').getContext('2d');
        new Chart(roomTypeCtx, {
            type: 'doughnut',
            data: {
                labels: [<?php echo implode(',', array_map(function($type) { return "'" . $type['name'] . "'"; }, $room_types)); ?>],
                datasets: [{
                    data: [<?php echo implode(',', array_map(function($type) { return $type['booking_count']; }, $room_types)); ?>],
                    backgroundColor: [
                        '#b08968',
                        '#7f5539',
                        '#5c3d2e',
                        '#3a2721',
                        '#e6ccb2'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>
</html>