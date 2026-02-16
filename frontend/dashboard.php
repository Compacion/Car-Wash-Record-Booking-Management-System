<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Appointment.php';
include '../backend/classes/Payment.php';
include '../backend/classes/ServiceRecord.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$appointment = new Appointment($conn);
$payment = new Payment($conn);
$service_record = new ServiceRecord($conn);

$total_appointments = $appointment->getTotalCount();
$pending_appointments = $appointment->getPendingCount();
$total_revenue = $payment->getTotalRevenue();
$completed_services = $service_record->getCompletedCount();

$recent_appointments = $appointment->getByStatus('pending');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Car Wash Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>🚗 CarWash System</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link active">
                    📊 Dashboard
                </a>
                <a href="appointments.php" class="nav-link">
                    📅 Appointments
                </a>
                <a href="bookings.php" class="nav-link">
                    🎫 Book Service
                </a>
                <a href="customers.php" class="nav-link">
                    👥 Customers
                </a>
                <a href="services.php" class="nav-link">
                    🛠️ Services
                </a>
                <a href="payments.php" class="nav-link">
                    💳 Payments
                </a>
                <a href="reports.php" class="nav-link">
                    📈 Reports
                </a>
                <?php if (User::isAdmin()): ?>
                <a href="settings.php" class="nav-link">
                    ⚙️ Settings
                </a>
                <?php endif; ?>
                <a href="logout.php" class="nav-link logout">
                    🚪 Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <div class="user-info">
                    <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                </div>
            </header>

            <div class="content-area">
                <h1>Dashboard</h1>
                
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📅</div>
                        <div class="stat-content">
                            <h3>Total Appointments</h3>
                            <p class="stat-number"><?php echo $total_appointments; ?></p>
                        </div>
                    </div>

                    <div class="stat-card warning">
                        <div class="stat-icon">⏳</div>
                        <div class="stat-content">
                            <h3>Pending Appointments</h3>
                            <p class="stat-number"><?php echo $pending_appointments; ?></p>
                        </div>
                    </div>

                    <div class="stat-card success">
                        <div class="stat-icon">💰</div>
                        <div class="stat-content">
                            <h3>Total Revenue</h3>
                            <p class="stat-number">$<?php echo number_format($total_revenue, 2); ?></p>
                        </div>
                    </div>

                    <div class="stat-card info">
                        <div class="stat-icon">✅</div>
                        <div class="stat-content">
                            <h3>Completed Services</h3>
                            <p class="stat-number"><?php echo $completed_services; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Recent Appointments -->
                <div class="section">
                    <div class="section-header">
                        <h2>Pending Appointments</h2>
                        <a href="appointments.php" class="btn btn-small">View All</a>
                    </div>
                    
                    <?php if (!empty($recent_appointments)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($recent_appointments, 0, 5) as $appt): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($appt['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($appt['service_name']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($appt['appointment_date'])); ?></td>
                                    <td><span class="badge badge-warning"><?php echo ucfirst($appt['status']); ?></span></td>
                                    <td>
                                        <a href="appointments.php?view=<?php echo $appt['id']; ?>" class="btn btn-small btn-info">View</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="no-data">No pending appointments</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
