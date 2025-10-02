<?php
require_once 'includes/auth.php';
requireLogin();
$user = (new Auth())->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AgroRobin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">🌱 AgroRobin</a>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <?php if ($user['role'] === 'admin'): ?>
                    <li><a href="admin/dashboard.php">Admin Panel</a></li>
                    <?php endif; ?>
                </ul>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                    <a href="api/logout.php" class="btn btn-secondary">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="container" style="padding: 3rem 0;">
        <div class="mb-3">
            <h1>My Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($user['name']); ?>! Here's your account overview.</p>
        </div>

        <!-- Quick Stats -->
        <div class="products-grid mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: var(--primary-color);">👤 Profile</h3>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Role:</strong> <?php echo ucfirst($user['role']); ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: var(--success-color);">🛒 Quick Shop</h3>
                    <p>Browse and buy fresh products</p>
                    <a href="index.php#products" class="btn btn-primary">Shop Now</a>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: var(--warning-color);">📊 My Orders</h3>
                    <p>View your purchase history</p>
                    <button class="btn btn-primary" onclick="document.getElementById('orders-section').scrollIntoView()">View Orders</button>
                </div>
            </div>
        </div>

        <!-- Orders Section -->
        <section id="orders-section">
            <div class="card">
                <div class="card-header">
                    <h2>My Orders</h2>
                    <p>Track your recent purchases and order history</p>
                </div>
                <div class="card-body">
                    <div id="orders-container">
                        <div class="loading">
                            <div class="spinner"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer style="background-color: var(--primary-color); color: white; text-align: center; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <p>&copy; 2025 AgroRobin. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Set current user for JavaScript
        sessionStorage.setItem('currentUser', JSON.stringify(<?php echo json_encode($user); ?>));
    </script>
    <script src="assets/js/main.js"></script>
</body>
</html>