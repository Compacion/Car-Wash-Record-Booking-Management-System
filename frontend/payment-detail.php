<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Payment.php';
include '../backend/classes/Appointment.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$appointment_id = $_GET['id'] ?? 0;
$payment = new Payment($conn);
$appointment = new Appointment($conn);

$appt = $appointment->getById($appointment_id);
if (!$appt) {
    header('Location: appointments.php');
    exit;
}

$payments = $payment->getByAppointmentId($appointment_id);

$success_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && User::isAdmin()) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'complete') {
        $payment_id = $_POST['payment_id'] ?? 0;
        if ($payment_id && $payment->completePayment($payment_id)) {
            $success_message = 'Payment marked as completed!';
            $payments = $payment->getByAppointmentId($appointment_id);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Detail - Car Wash Management System</title>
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
                <a href="appointments.php" class="nav-link active">📅 Appointments</a>
                <a href="bookings.php" class="nav-link">🎫 Book Service</a>
                <a href="customers.php" class="nav-link">👥 Customers</a>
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
                        <h1>Payment for Appointment #<?php echo $appt['id']; ?></h1>
                        <p style="color: #7f8c8d;">Customer: <?php echo htmlspecialchars($appt['customer_name']); ?></p>
                    </div>
                    <a href="appointments.php" class="btn btn-secondary">← Back to Appointments</a>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <div class="section">
                    <h2>Appointment Information</h2>
                    <table class="table">
                        <tr>
                            <td><strong>Service</strong></td>
                            <td><?php echo htmlspecialchars($appt['service_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Date & Time</strong></td>
                            <td><?php echo date('M d, Y H:i', strtotime($appt['appointment_date'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Customer</strong></td>
                            <td><?php echo htmlspecialchars($appt['customer_name']); ?> (<?php echo htmlspecialchars($appt['customer_phone']); ?>)</td>
                        </tr>
                        <tr>
                            <td><strong>Appointment Status</strong></td>
                            <td><span class="badge badge-<?php echo $appt['status'] === 'completed' ? 'success' : ($appt['status'] === 'pending' ? 'warning' : 'info'); ?>"><?php echo ucfirst($appt['status']); ?></span></td>
                        </tr>
                    </table>
                </div>

                <div class="section">
                    <div class="section-header">
                        <h2>Payment Records</h2>
                    </div>
                    <?php if (!empty($payments)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $pmt): ?>
                                <tr>
                                    <td>#<?php echo $pmt['id']; ?></td>
                                    <td>$<?php echo number_format($pmt['amount'], 2); ?></td>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $pmt['payment_method'])); ?></td>
                                    <td><span class="badge badge-<?php echo $pmt['status'] === 'completed' ? 'success' : ($pmt['status'] === 'pending' ? 'warning' : 'danger'); ?>"><?php echo ucfirst($pmt['status']); ?></span></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($pmt['created_at'])); ?></td>
                                    <td>
                                        <?php if (User::isAdmin() && $pmt['status'] === 'pending'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="complete">
                                            <input type="hidden" name="payment_id" value="<?php echo $pmt['id']; ?>">
                                            <button type="submit" class="btn btn-small btn-success">Complete</button>
                                        </form>
                                        <?php else: ?>
                                        <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 20px; padding: 20px; background: #f0f0f0; border-radius: 5px;">
                        <h3>Payment Summary</h3>
                        <p>Total Amount: <strong>$<?php echo number_format(array_sum(array_column($payments, 'amount')), 2); ?></strong></p>
                        <p>Completed Payments: <strong><?php echo count(array_filter($payments, fn($p) => $p['status'] === 'completed')); ?></strong></p>
                        <p>Pending Payments: <strong><?php echo count(array_filter($payments, fn($p) => $p['status'] === 'pending')); ?></strong></p>
                    </div>
                    <?php else: ?>
                    <p class="no-data">No payment records found for this appointment</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
