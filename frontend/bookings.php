<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Appointment.php';
include '../backend/classes/Customer.php';
include '../backend/classes/Service.php';
include '../backend/classes/Payment.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$customer_obj = new Customer($conn);
$service_obj = new Service($conn);
$appointment = new Appointment($conn);
$payment = new Payment($conn);

$customers = $customer_obj->getAll();
$services = $service_obj->getAll();

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'] ?? 0;
    $service_id = $_POST['service_id'] ?? 0;
    $appointment_date = $_POST['appointment_date'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'cash';

    if ($customer_id && $service_id && $appointment_date) {
        // Get service price
        $service = $service_obj->getById($service_id);
        
        // Create appointment
        if ($appointment->create($customer_id, $service_id, $appointment_date, $notes)) {
            // Get last inserted appointment ID
            $appt_id = $conn->insert_id;
            
            // Create payment record
            $payment->create($appt_id, $service['price'], $payment_method);
            
            $success_message = 'Appointment booked successfully! Appointment ID: ' . $appt_id;
        } else {
            $error_message = 'Error creating appointment. Please try again.';
        }
    } else {
        $error_message = 'Please fill all required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service - Car Wash Management System</title>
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
                <a href="bookings.php" class="nav-link active">🎫 Book Service</a>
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
                    <h1>Book New Service Appointment</h1>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <div class="form-container">
                    <form method="POST" class="form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="customer_id">Customer *</label>
                                <select id="customer_id" name="customer_id" required>
                                    <option value="">-- Select Customer --</option>
                                    <?php foreach ($customers as $cust): ?>
                                    <option value="<?php echo $cust['id']; ?>">
                                        <?php echo htmlspecialchars($cust['name']); ?> (<?php echo htmlspecialchars($cust['vehicle_make']); ?> <?php echo htmlspecialchars($cust['vehicle_model']); ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="service_id">Service *</label>
                                <select id="service_id" name="service_id" required onchange="updatePrice()">
                                    <option value="">-- Select Service --</option>
                                    <?php foreach ($services as $svc): ?>
                                    <option value="<?php echo $svc['id']; ?>" data-price="<?php echo $svc['price']; ?>">
                                        <?php echo htmlspecialchars($svc['name']); ?> - $<?php echo number_format($svc['price'], 2); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="appointment_date">Appointment Date & Time *</label>
                                <input type="datetime-local" id="appointment_date" name="appointment_date" required>
                            </div>

                            <div class="form-group">
                                <label for="payment_method">Payment Method *</label>
                                <select id="payment_method" name="payment_method" required>
                                    <option value="cash">Cash</option>
                                    <option value="credit_card">Credit Card</option>
                                    <option value="debit_card">Debit Card</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea id="notes" name="notes" rows="4" placeholder="Add any special notes or requests..."></textarea>
                        </div>

                        <div class="price-display">
                            <h3>Service Price: <span id="price">$0.00</span></h3>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Book Appointment</button>
                            <a href="appointments.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
    <script>
        function updatePrice() {
            const serviceSelect = document.getElementById('service_id');
            const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
            const price = selectedOption.getAttribute('data-price') || '0';
            document.getElementById('price').textContent = '$' + parseFloat(price).toFixed(2);
        }
    </script>
</body>
</html>
