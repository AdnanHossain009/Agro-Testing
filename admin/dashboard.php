<?php
require_once '../includes/auth.php';
requireAdmin();
$user = (new Auth())->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AgroRobin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="../index.php" class="logo">🌱 AgroRobin</a>
                <ul class="nav-menu">
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="dashboard.php">Admin Panel</a></li>
                    <li><a href="../dashboard.php">User Dashboard</a></li>
                </ul>
                <div class="user-info">
                    <span>Admin: <?php echo htmlspecialchars($user['name']); ?></span>
                    <a href="../api/logout.php" class="btn btn-secondary">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="container" style="padding: 3rem 0;">
        <div class="mb-3">
            <h1>🔧 Admin Dashboard</h1>
            <p>Manage products, orders, and system settings</p>
        </div>

        <!-- Admin Quick Actions -->
        <div class="products-grid mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: var(--primary-color);">📦 Products</h3>
                    <p>Manage product inventory and pricing</p>
                    <button class="btn btn-primary" onclick="showSection('products')">Manage Products</button>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: var(--success-color);">📋 Orders</h3>
                    <p>View and manage customer orders</p>
                    <button class="btn btn-primary" onclick="showSection('orders')">View Orders</button>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: var(--warning-color);">👥 Users</h3>
                    <p>Manage user accounts and permissions</p>
                    <button class="btn btn-primary" onclick="showSection('users')">Manage Users</button>
                </div>
            </div>
        </div>

        <!-- Products Management Section -->
        <section id="products-section" class="admin-section">
            <div class="card">
                <div class="card-header">
                    <h2>Product Management</h2>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" onclick="showAddProductForm()">Add New Product</button>
                        <button class="btn btn-secondary" onclick="loadAdminProducts()">Refresh</button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Add Product Form -->
                    <div id="add-product-form" class="d-none mb-3">
                        <h3>Add New Product</h3>
                        <form id="product-form">
                            <div class="d-flex gap-2" style="flex-wrap: wrap;">
                                <div class="form-group" style="flex: 1; min-width: 200px;">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" id="product-name" class="form-input" required>
                                </div>
                                <div class="form-group" style="flex: 1; min-width: 150px;">
                                    <label class="form-label">Category</label>
                                    <select id="product-category" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <option value="Chicken">Chicken</option>
                                        <option value="Cow">Cow</option>
                                        <option value="Fish">Fish</option>
                                        <option value="Crops">Crops</option>
                                        <option value="Dairy">Dairy</option>
                                        <option value="Vegetables">Vegetables</option>
                                        <option value="Fruits">Fruits</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex gap-2" style="flex-wrap: wrap;">
                                <div class="form-group" style="flex: 1; min-width: 120px;">
                                    <label class="form-label">Stock Quantity</label>
                                    <input type="number" id="product-stock" class="form-input" step="0.1" min="0" required>
                                </div>
                                <div class="form-group" style="flex: 1; min-width: 120px;">
                                    <label class="form-label">Price per Unit</label>
                                    <input type="number" id="product-price" class="form-input" step="0.01" min="0" required>
                                </div>
                                <div class="form-group" style="flex: 1; min-width: 100px;">
                                    <label class="form-label">Unit</label>
                                    <select id="product-unit" class="form-select" required>
                                        <option value="kg">kg</option>
                                        <option value="liter">liter</option>
                                        <option value="piece">piece</option>
                                        <option value="dozen">dozen</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description (Optional)</label>
                                <textarea id="product-description" class="form-input" rows="2"></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">Add Product</button>
                                <button type="button" class="btn btn-secondary" onclick="hideAddProductForm()">Cancel</button>
                            </div>
                        </form>
                    </div>

                    <!-- Products List -->
                    <div id="admin-products-container">
                        <div class="loading"><div class="spinner"></div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Orders Management Section -->
        <section id="orders-section" class="admin-section d-none">
            <div class="card">
                <div class="card-header">
                    <h2>Order Management</h2>
                    <div class="d-flex gap-2">
                        <select id="order-status-filter" class="form-select" style="width: 150px;">
                            <option value="">All Orders</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <button class="btn btn-secondary" onclick="loadAdminOrders()">Refresh</button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="admin-orders-container">
                        <div class="loading"><div class="spinner"></div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Users Management Section -->
        <section id="users-section" class="admin-section d-none">
            <div class="card">
                <div class="card-header">
                    <h2>User Management</h2>
                    <button class="btn btn-secondary" onclick="loadAdminUsers()">Refresh</button>
                </div>
                <div class="card-body">
                    <div id="admin-users-container">
                        <div class="loading"><div class="spinner"></div></div>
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
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>