<?php
include 'backend/config.php';
include 'backend/classes/User.php';

$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = new User($conn);
    if ($user->login($email, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $login_error = 'Invalid email or password!';
    }
}

if (User::isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Car Wash Management System</title>
    <link rel="stylesheet" href="frontend/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>🚗 Car Wash Management</h1>
                <p>Record-Booking Management System</p>
            </div>

            <?php if ($login_error): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($login_error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <div class="login-footer">
                <p>Demo Credentials:</p>
                <p><strong>Admin:</strong> admin@carwash.local / admin123</p>
                <p><strong>Staff:</strong> john@carwash.local / tech123</p>
            </div>
        </div>
    </div>
</body>
</html>
