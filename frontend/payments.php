<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Payment.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$payment = new Payment($conn);

$status_filter = $_GET['status'] ?? '';
$payments = $status_filter ? $payment->getByStatus($status_filter) : $payment->getAll();

$success_message = '';
$error_message = '';

// Handle payment completion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && User::isAdmin()) {
    $action = $_POST['action'] ?? '';
    $payment_id = $_POST['payment_id'] ?? 0;
    
    if ($action === 'complete' && $payment_id) {
        if ($payment->completePayment($payment_id)) {
            $success_message = 'Payment marked as completed!';
            $payments = $status_filter ? $payment->getByStatus($status_filter) : $payment->getAll();
        } else {
            $error_message = 'Error updating payment.';
        }
    }
}

$total_revenue = $payment->getTotalRevenue();
$pending_amount = $payment->getPendingAmount();
$completed_count = $payment->getCompletedCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments - Car Wash Management System</title>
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
                <a href="payments.php" class="nav-link active">💳 Payments</a>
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
                    <h1>Payments Management</h1>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <!-- Payment Statistics -->
                <div class="stats-grid">
                    <div class="stat-card success">
                        <div class="stat-icon">💰</div>
                        <div class="stat-content">
                            <h3>Total Revenue</h3>
                            <p class="stat-number">$<?php echo number_format($total_revenue, 2); ?></p>
                        </div>
                    </div>

                    <div class="stat-card warning">
                        <div class="stat-icon">⏳</div>
                        <div class="stat-content">
                            <h3>Pending Amount</h3>
                            <p class="stat-number">$<?php echo number_format($pending_amount, 2); ?></p>
                        </div>
                    </div>

                    <div class="stat-card info">
                        <div class="stat-icon">✅</div>
                        <div class="stat-content">
                            <h3>Completed Payments</h3>
                            <p class="stat-number"><?php echo $completed_count; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <a href="payments.php" class="filter-btn <?php echo !$status_filter ? 'active' : ''; ?>">All</a>
                    <a href="payments.php?status=pending" class="filter-btn <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">Pending</a>
                    <a href="payments.php?status=completed" class="filter-btn <?php echo $status_filter === 'completed' ? 'active' : ''; ?>">Completed</a>
                </div>

                <div class="section">
                    <?php if (!empty($payments)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $pmt): ?>
                                <tr>
                                    <td>#<?php echo $pmt['id']; ?></td>
                                    <td><?php echo htmlspecialchars($pmt['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($pmt['service_name']); ?></td>
                                    <td>$<?php echo number_format($pmt['amount'], 2); ?></td>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $pmt['payment_method'])); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $pmt['status'] === 'completed' ? 'success' : ($pmt['status'] === 'pending' ? 'warning' : 'danger'); ?>">
                                            <?php echo ucfirst($pmt['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($pmt['created_at'])); ?></td>
                                    <td>
                                        <?php if (User::isAdmin() && $pmt['status'] === 'pending'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="complete">
                                            <input type="hidden" name="payment_id" value="<?php echo $pmt['id']; ?>">
                                            <button type="submit" class="btn btn-small btn-success">Mark Completed</button>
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
                    <?php else: ?>
                    <p class="no-data">No payments found</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
