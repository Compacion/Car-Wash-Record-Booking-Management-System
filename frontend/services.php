<?php
include '../backend/config.php';
include '../backend/classes/User.php';
include '../backend/classes/Service.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$service = new Service($conn);
$services = $service->getAll();

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && User::isAdmin()) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $duration = $_POST['duration'] ?? 0;
        
        if ($name && $price && $duration) {
            if ($service->create($name, $description, $price, $duration)) {
                $success_message = 'Service added successfully!';
                $services = $service->getAll();
            } else {
                $error_message = 'Error adding service.';
            }
        } else {
            $error_message = 'All required fields must be filled.';
        }
    } elseif ($action === 'update') {
        $svc_id = $_POST['service_id'] ?? 0;
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $duration = $_POST['duration'] ?? 0;
        
        if ($svc_id && $name && $price && $duration) {
            if ($service->update($svc_id, $name, $description, $price, $duration)) {
                $success_message = 'Service updated successfully!';
                $services = $service->getAll();
            } else {
                $error_message = 'Error updating service.';
            }
        }
    } elseif ($action === 'delete') {
        $svc_id = $_POST['service_id'] ?? 0;
        if ($svc_id && $service->delete($svc_id)) {
            $success_message = 'Service deleted successfully!';
            $services = $service->getAll();
        } else {
            $error_message = 'Error deleting service.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Car Wash Management System</title>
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
                <a href="services.php" class="nav-link active">🛠️ Services</a>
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
                    <h1>Services Management</h1>
                    <?php if (User::isAdmin()): ?>
                    <button class="btn btn-primary" onclick="document.getElementById('addServiceModal').style.display='block'">+ New Service</button>
                    <?php endif; ?>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <div class="section">
                    <?php if (!empty($services)): ?>
                    <div class="service-grid">
                        <?php foreach ($services as $svc): ?>
                        <div class="service-card">
                            <h3><?php echo htmlspecialchars($svc['name']); ?></h3>
                            <p class="description"><?php echo htmlspecialchars($svc['description']); ?></p>
                            <div class="service-details">
                                <div class="detail-row">
                                    <span>Price:</span>
                                    <strong>$<?php echo number_format($svc['price'], 2); ?></strong>
                                </div>
                                <div class="detail-row">
                                    <span>Duration:</span>
                                    <strong><?php echo $svc['duration']; ?> mins</strong>
                                </div>
                            </div>
                            <?php if (User::isAdmin()): ?>
                            <div class="card-actions">
                                <button class="btn btn-small btn-info" onclick="editService(<?php echo htmlspecialchars(json_encode($svc)); ?>)">Edit</button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this service?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="service_id" value="<?php echo $svc['id']; ?>">
                                    <button type="submit" class="btn btn-small btn-danger">Delete</button>
                                </form>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="no-data">No services found</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Service Modal -->
    <?php if (User::isAdmin()): ?>
    <div id="addServiceModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Service</h2>
                <span class="close" onclick="document.getElementById('addServiceModal').style.display='none'">&times;</span>
            </div>
            <form method="POST" class="form">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="name">Service Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="price">Price ($) *</label>
                    <input type="number" id="price" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="duration">Duration (minutes) *</label>
                    <input type="number" id="duration" name="duration" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Service</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('addServiceModal').style.display='none'">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Service Modal -->
    <div id="editServiceModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Service</h2>
                <span class="close" onclick="document.getElementById('editServiceModal').style.display='none'">&times;</span>
            </div>
            <form method="POST" class="form">
                <input type="hidden" name="action" value="update">
                <input type="hidden" id="edit_service_id" name="service_id">
                <div class="form-group">
                    <label for="edit_name">Service Name *</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_price">Price ($) *</label>
                    <input type="number" id="edit_price" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="edit_duration">Duration (minutes) *</label>
                    <input type="number" id="edit_duration" name="duration" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Service</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('editServiceModal').style.display='none'">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script src="js/main.js"></script>
    <script>
        function editService(service) {
            document.getElementById('edit_service_id').value = service.id;
            document.getElementById('edit_name').value = service.name;
            document.getElementById('edit_description').value = service.description;
            document.getElementById('edit_price').value = service.price;
            document.getElementById('edit_duration').value = service.duration;
            document.getElementById('editServiceModal').style.display = 'block';
        }
    </script>
</body>
</html>
