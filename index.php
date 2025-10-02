<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroRobin - Fresh Agricultural Products</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">🌱 AgroRobin</a>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="user-info" id="user-info">
                    <a href="login.php" class="btn btn-primary">Login</a>
                    <a href="register.php" class="btn btn-secondary">Register</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h1>Fresh Agricultural Products</h1>
                <p>Direct from farm to your table - Quality guaranteed, prices transparent</p>
                <a href="#products" class="btn btn-primary">Shop Now</a>
            </div>
        </section>

        <section class="container" style="padding: 3rem 0;">
            <div class="text-center mb-3">
                <h2>Available Products</h2>
                <p>Browse our fresh selection of agricultural products with real-time stock availability</p>
            </div>

            <!-- Search and Filter -->
            <div class="d-flex gap-2 mb-3" style="flex-wrap: wrap;">
                <input type="text" id="product-search" class="form-input" placeholder="Search products..." style="flex: 1; min-width: 200px;">
                <select id="category-filter" class="form-select" style="min-width: 150px;">
                    <option value="">All Categories</option>
                    <option value="Chicken">Chicken</option>
                    <option value="Cow">Cow</option>
                    <option value="Fish">Fish</option>
                    <option value="Crops">Crops</option>
                    <option value="Dairy">Dairy</option>
                    <option value="Vegetables">Vegetables</option>
                    <option value="Fruits">Fruits</option>
                </select>
            </div>

            <!-- Products Container -->
            <div id="products-container">
                <div class="loading">
                    <div class="spinner"></div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="container" style="padding: 3rem 0; background-color: var(--light-green); margin: 3rem 0; border-radius: 10px;">
            <div class="text-center">
                <h2>About AgroRobin</h2>
                <p style="max-width: 600px; margin: 0 auto;">
                    AgroRobin connects farmers directly with consumers, ensuring fresh agricultural products at fair prices. 
                    Our platform provides real-time stock updates, secure transactions, and quality assurance for all your agricultural needs.
                </p>
            </div>
            <div class="products-grid mt-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3>🚚 Fresh Delivery</h3>
                        <p>Direct from farm to your doorstep with guaranteed freshness</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <h3>📊 Real-time Stock</h3>
                        <p>Live inventory updates so you know exactly what's available</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <h3>💰 Fair Prices</h3>
                        <p>Transparent pricing that benefits both farmers and consumers</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="container" style="padding: 3rem 0;">
            <div class="text-center">
                <h2>Contact Us</h2>
                <p>Get in touch for any questions or support</p>
                <div class="d-flex justify-center gap-3 mt-2" style="flex-wrap: wrap;">
                    <div class="card" style="min-width: 250px;">
                        <div class="card-body text-center">
                            <h4>📞 Phone</h4>
                            <p>+880 1234-567890</p>
                        </div>
                    </div>
                    <div class="card" style="min-width: 250px;">
                        <div class="card-body text-center">
                            <h4>📧 Email</h4>
                            <p>info@agrorobin.com</p>
                        </div>
                    </div>
                    <div class="card" style="min-width: 250px;">
                        <div class="card-body text-center">
                            <h4>📍 Address</h4>
                            <p>Dhaka, Bangladesh</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer style="background-color: var(--primary-color); color: white; text-align: center; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <p>&copy; 2025 AgroRobin. All rights reserved.</p>
            <p>Connecting farms to tables with technology and trust</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>