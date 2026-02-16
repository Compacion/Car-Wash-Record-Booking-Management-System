<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Customer.php';
include '../backend/classes/Appointment.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$customer_id = $_GET['id'] ?? 0;
$customer_obj = new Customer($conn);
$appointment = new Appointment($conn);

$customer = $customer_obj->getById($customer_id);

if (!$customer) {
    header('Location: customers.php');
    exit;
}

$appointments = $conn->query("
    SELECT a.*, s.name as service_name, s.price
    FROM appointments a
    LEFT JOIN services s ON a.service_id = s.id
    WHERE a.customer_id = $customer_id
    ORDER BY a.appointment_date DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Detail - Car Wash Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>🚗 CarWash System</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link">📊 Dashboard</a>
                <a href="appointments.php" class="nav-link">📅 Appointments</a>
                <a href="bookings.php" class="nav-link">🎫 Book Service</a>
                <a href="customers.php" class="nav-link active">👥 Customers</a>
                <a href="services.php" class="nav-link">🛠️ Services</a>
                <a href="payments.php" class="nav-link">💳 Payments</a>
                <a href="reports.php" class="nav-link">📈 Reports</a>
                <?php if (User::isAdmin()): ?>
                <a href="settings.php" class="nav-link">⚙️ Settings</a>
                <?php endif; ?>
                <a href="logout.php" class="nav-link logout">🚪 Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <div class="user-info">
                    <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                </div>
            </header>

            <div class="content-area">
                <div class="page-header">
                    <div>
                        <h1><?php echo htmlspecialchars($customer['name']); ?></h1>
                        <p style="color: #7f8c8d;">Customer Profile</p>
                    </div>
                    <a href="customers.php" class="btn btn-secondary">← Back to Customers</a>
                </div>

                <div class="section">
                    <h2>Personal Information</h2>
                    <table class="table">
                        <tr>
                            <td><strong>Name</strong></td>
                            <td><?php echo htmlspecialchars($customer['name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td><?php echo htmlspecialchars($customer['email'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Phone</strong></td>
                            <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td><span class="badge badge-success"><?php echo ucfirst($customer['status']); ?></span></td>
                        </tr>
                        <tr>
                            <td><strong>Member Since</strong></td>
                            <td><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></td>
                        </tr>
                    </table>
                </div>

                <div class="section">
                    <h2>Vehicle Information</h2>
                    <table class="table">
                        <tr>
                            <td><strong>Year</strong></td>
                            <td><?php echo htmlspecialchars($customer['vehicle_year'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Make</strong></td>
                            <td><?php echo htmlspecialchars($customer['vehicle_make'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Model</strong></td>
                            <td><?php echo htmlspecialchars($customer['vehicle_model'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Color</strong></td>
                            <td><?php echo htmlspecialchars($customer['vehicle_color'] ?? '-'); ?></td>
                        </tr>
                    </table>
                </div>

                <div class="section">
                    <div class="section-header">
                        <h2>Appointment History</h2>
                        <a href="bookings.php" class="btn btn-primary btn-small">+ New Booking</a>
                    </div>
                    <?php if (!empty($appointments)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $appt): ?>
                                <tr>
                                    <td>#<?php echo $appt['id']; ?></td>
                                    <td><?php echo htmlspecialchars($appt['service_name']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($appt['appointment_date'])); ?></td>
                                    <td>$<?php echo number_format($appt['price'], 2); ?></td>
                                    <td><span class="badge badge-<?php echo $appt['status'] === 'completed' ? 'success' : ($appt['status'] === 'pending' ? 'warning' : 'info'); ?>"><?php echo ucfirst($appt['status']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="no-data">No appointments found</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
