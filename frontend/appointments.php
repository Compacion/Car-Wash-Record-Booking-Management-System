<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Appointment.php';
include '../backend/classes/Customer.php';
include '../backend/classes/Service.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$appointment = new Appointment($conn);
$customer = new Customer($conn);
$service = new Service($conn);

$appointments = $appointment->getAll();
$status_filter = $_GET['status'] ?? '';

if ($status_filter) {
    $appointments = $appointment->getByStatus($status_filter);
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (User::isAdmin()) {
        $appt_id = $_POST['appointment_id'] ?? 0;
        $new_status = $_POST['status'] ?? '';
        if ($appt_id && $new_status) {
            $appointment->updateStatus($appt_id, $new_status);
            header('Location: appointments.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Car Wash Management System</title>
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
                    <h1>Appointments Management</h1>
                    <a href="bookings.php" class="btn btn-primary">+ New Appointment</a>
                </div>

                <div class="filter-section">
                    <a href="appointments.php" class="filter-btn <?php echo !$status_filter ? 'active' : ''; ?>">All</a>
                    <a href="appointments.php?status=pending" class="filter-btn <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">Pending</a>
                    <a href="appointments.php?status=confirmed" class="filter-btn <?php echo $status_filter === 'confirmed' ? 'active' : ''; ?>">Confirmed</a>
                    <a href="appointments.php?status=completed" class="filter-btn <?php echo $status_filter === 'completed' ? 'active' : ''; ?>">Completed</a>
                </div>

                <div class="section">
                    <?php if (!empty($appointments)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Date & Time</th>
                                    <th>Staff</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $appt): ?>
                                <tr>
                                    <td>#<?php echo $appt['id']; ?></td>
                                    <td><?php echo htmlspecialchars($appt['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($appt['service_name']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($appt['appointment_date'])); ?></td>
                                    <td><?php echo $appt['staff_name'] ? htmlspecialchars($appt['staff_name']) : '-'; ?></td>
                                    <td>$<?php echo number_format($appt['price'], 2); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $appt['status'] === 'completed' ? 'success' : ($appt['status'] === 'pending' ? 'warning' : 'info'); ?>">
                                            <?php echo ucfirst($appt['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php if (User::isAdmin() && $appt['status'] === 'pending'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appt['id']; ?>">
                                                <select name="status" class="inline-select" onchange="this.form.submit()">
                                                    <option value="">Change Status</option>
                                                    <option value="confirmed">Confirm</option>
                                                    <option value="cancelled">Cancel</option>
                                                </select>
                                            </form>
                                            <?php endif; ?>
                                            <a href="payment-detail.php?id=<?php echo $appt['id']; ?>" class="btn btn-small btn-success">Payment</a>
                                        </div>
                                    </td>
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
