<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Customer.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$customer = new Customer($conn);

$search_keyword = $_GET['search'] ?? '';
$customers = $search_keyword ? $customer->search($search_keyword) : $customer->getAll();

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && User::isAdmin()) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $vehicle_make = $_POST['vehicle_make'] ?? '';
        $vehicle_model = $_POST['vehicle_model'] ?? '';
        $vehicle_year = $_POST['vehicle_year'] ?? '';
        $vehicle_color = $_POST['vehicle_color'] ?? '';
        
        if ($name && $phone) {
            if ($customer->create($name, $email, $phone, $vehicle_make, $vehicle_model, $vehicle_year, $vehicle_color)) {
                $success_message = 'Customer added successfully!';
                $customers = $customer->getAll();
            } else {
                $error_message = 'Error adding customer.';
            }
        } else {
            $error_message = 'Name and phone are required.';
        }
    } elseif ($action === 'delete') {
        $cust_id = $_POST['customer_id'] ?? 0;
        if ($cust_id) {
            if ($customer->delete($cust_id)) {
                $success_message = 'Customer deleted successfully!';
                $customers = $customer->getAll();
            } else {
                $error_message = 'Error deleting customer.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - Car Wash Management System</title>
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
                    <h1>Customers Management</h1>
                    <?php if (User::isAdmin()): ?>
                    <button class="btn btn-primary" onclick="document.getElementById('addCustomerModal').style.display='block'">+ New Customer</button>
                    <?php endif; ?>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <div class="search-section">
                    <form method="GET" class="search-form">
                        <input type="text" name="search" placeholder="Search customers..." value="<?php echo htmlspecialchars($search_keyword); ?>">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <?php if ($search_keyword): ?>
                        <a href="customers.php" class="btn btn-secondary">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="section">
                    <?php if (!empty($customers)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Vehicle</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customers as $cust): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cust['name']); ?></td>
                                    <td><?php echo htmlspecialchars($cust['email'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($cust['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($cust['vehicle_year'] ?? ''); ?> <?php echo htmlspecialchars($cust['vehicle_make'] ?? ''); ?> <?php echo htmlspecialchars($cust['vehicle_model'] ?? ''); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="customer-detail.php?id=<?php echo $cust['id']; ?>" class="btn btn-small btn-info">View</a>
                                            <?php if (User::isAdmin()): ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this customer?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="customer_id" value="<?php echo $cust['id']; ?>">
                                                <button type="submit" class="btn btn-small btn-danger">Delete</button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="no-data">No customers found</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Customer Modal -->
    <?php if (User::isAdmin()): ?>
    <div id="addCustomerModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Customer</h2>
                <span class="close" onclick="document.getElementById('addCustomerModal').style.display='none'">&times;</span>
            </div>
            <form method="POST" class="form">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>
                <div class="form-group">
                    <label for="phone">Phone *</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="vehicle_make">Vehicle Make</label>
                    <input type="text" id="vehicle_make" name="vehicle_make">
                </div>
                <div class="form-group">
                    <label for="vehicle_model">Vehicle Model</label>
                    <input type="text" id="vehicle_model" name="vehicle_model">
                </div>
                <div class="form-group">
                    <label for="vehicle_year">Vehicle Year</label>
                    <input type="number" id="vehicle_year" name="vehicle_year" min="1900" max="2099">
                </div>
                <div class="form-group">
                    <label for="vehicle_color">Vehicle Color</label>
                    <input type="text" id="vehicle_color" name="vehicle_color">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Customer</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('addCustomerModal').style.display='none'">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script src="js/main.js"></script>
</body>
</html>
