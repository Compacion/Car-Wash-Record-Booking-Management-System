<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Appointment.php';
include '../backend/classes/Payment.php';
include '../backend/classes/ServiceRecord.php';
include '../backend/classes/Customer.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$appointment = new Appointment($conn);
$payment = new Payment($conn);
$service_record = new ServiceRecord($conn);
$customer = new Customer($conn);

// Get date range filters
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Get data for reports
$all_appointments = $appointment->getByDateRange($start_date . ' 00:00:00', $end_date . ' 23:59:59');
$all_payments = $payment->getByStatus('completed');
$all_services = $service_record->getAll();
$all_customers = $customer->getAll();

// Calculate metrics
$total_appointments = count($all_appointments);
$completed_appointments = count(array_filter($all_appointments, function($a) { return $a['status'] === 'completed'; }));
$total_revenue = $payment->getTotalRevenue();
$avg_service_price = !empty($all_payments) ? array_sum(array_column($all_payments, 'amount')) / count($all_payments) : 0;
$total_customers = count($all_customers);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Car Wash Management System</title>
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
                <a href="customers.php" class="nav-link">👥 Customers</a>
                <a href="services.php" class="nav-link">🛠️ Services</a>
                <a href="payments.php" class="nav-link">💳 Payments</a>
                <a href="reports.php" class="nav-link active">📈 Reports</a>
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
                    <h1>Reports & Analytics</h1>
                </div>

                <!-- Date Filter -->
                <div class="filter-section">
                    <form method="GET" class="date-filter-form">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>

                <!-- Key Metrics -->
                <div class="section">
                    <h2>Key Metrics</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">👥</div>
                            <div class="stat-content">
                                <h3>Total Customers</h3>
                                <p class="stat-number"><?php echo $total_customers; ?></p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">📅</div>
                            <div class="stat-content">
                                <h3>Total Appointments</h3>
                                <p class="stat-number"><?php echo $total_appointments; ?></p>
                            </div>
                        </div>

                        <div class="stat-card success">
                            <div class="stat-icon">✅</div>
                            <div class="stat-content">
                                <h3>Completed Appointments</h3>
                                <p class="stat-number"><?php echo $completed_appointments; ?></p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">💰</div>
                            <div class="stat-content">
                                <h3>Total Revenue</h3>
                                <p class="stat-number">$<?php echo number_format($total_revenue, 2); ?></p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">💵</div>
                            <div class="stat-content">
                                <h3>Avg Service Price</h3>
                                <p class="stat-number">$<?php echo number_format($avg_service_price, 2); ?></p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">📊</div>
                            <div class="stat-content">
                                <h3>Completion Rate</h3>
                                <p class="stat-number"><?php echo $total_appointments > 0 ? round(($completed_appointments / $total_appointments) * 100) : 0; ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="section">
                    <h2>Recent Transactions (Last 10)</h2>
                    <?php $recent_payments = array_slice($all_payments, 0, 10); ?>
                    <?php if (!empty($recent_payments)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_payments as $pmt): ?>
                                <tr>
                                    <td><?php echo date('M d, Y H:i', strtotime($pmt['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($pmt['customer_name'] ?? 'Unknown'); ?></td>
                                    <td><?php echo htmlspecialchars($pmt['service_name'] ?? 'Unknown'); ?></td>
                                    <td>$<?php echo number_format($pmt['amount'], 2); ?></td>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $pmt['payment_method'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="no-data">No transactions found</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
