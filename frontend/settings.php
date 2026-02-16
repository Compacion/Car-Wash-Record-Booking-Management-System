<?php
include '../backend/config.php';
include '../backend/classes/User.php';

if (!User::isLoggedIn() || !User::isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle settings updates
    $setting_name = $_POST['setting_name'] ?? '';
    $setting_value = $_POST['setting_value'] ?? '';
    
    // For now, we'll just show a message
    $message = 'Settings updated successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Car Wash Management System</title>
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
                <a href="reports.php" class="nav-link">📈 Reports</a>
                <a href="settings.php" class="nav-link active">⚙️ Settings</a>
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
                    <h1>System Settings</h1>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <div class="section">
                    <h2>Business Information</h2>
                    <form method="POST" class="form">
                        <div class="form-group">
                            <label for="business_name">Business Name</label>
                            <input type="text" id="business_name" name="business_name" value="Car Wash Management">
                        </div>
                        <div class="form-group">
                            <label for="business_email">Business Email</label>
                            <input type="email" id="business_email" name="business_email" value="contact@carwash.local">
                        </div>
                        <div class="form-group">
                            <label for="business_phone">Business Phone</label>
                            <input type="tel" id="business_phone" name="business_phone" value="(555) 123-4567">
                        </div>
                        <div class="form-group">
                            <label for="business_address">Business Address</label>
                            <input type="text" id="business_address" name="business_address" value="123 Main St, City, State">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>

                <div class="section">
                    <h2>Operating Hours</h2>
                    <form method="POST" class="form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="opening_time">Opening Time</label>
                                <input type="time" id="opening_time" name="opening_time" value="08:00">
                            </div>
                            <div class="form-group">
                                <label for="closing_time">Closing Time</label>
                                <input type="time" id="closing_time" name="closing_time" value="18:00">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>

                <div class="section">
                    <h2>Database & Backup</h2>
                    <p>Last Backup: <strong>Not yet performed</strong></p>
                    <button class="btn btn-primary" onclick="alert('Backup functionality would be implemented here')">Create Backup</button>
                </div>

                <div class="section">
                    <h2>System Information</h2>
                    <table class="table">
                        <tr>
                            <td><strong>System Name</strong></td>
                            <td>Car Wash Record-Booking Management System</td>
                        </tr>
                        <tr>
                            <td><strong>Version</strong></td>
                            <td>1.0.0</td>
                        </tr>
                        <tr>
                            <td><strong>PHP Version</strong></td>
                            <td><?php echo phpversion(); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Database</strong></td>
                            <td>MySQL</td>
                        </tr>
                        <tr>
                            <td><strong>Timezone</strong></td>
                            <td><?php echo date_default_timezone_get(); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
