// AgroRobin JavaScript Functionality
class AgroRobin {
    constructor() {
        this.baseURL = 'http://localhost/AgroRobin/';
        this.apiURL = this.baseURL + 'api/';
        this.currentUser = null;
        this.products = [];
        this.cart = [];
        
        this.init();
    }
    
    init() {
        // Check if user is logged in
        this.checkAuthStatus();
        
        // Load products on homepage
        if (document.getElementById('products-container')) {
            this.loadProducts();
        }
        
        // Bind event listeners
        this.bindEvents();
        
        // Auto-refresh products every 30 seconds for real-time updates
        setInterval(() => {
            if (document.getElementById('products-container')) {
                this.loadProducts(false); // Silent refresh
            }
        }, 30000);
    }
    
    bindEvents() {
        // Login form
        const loginForm = document.getElementById('login-form');
        if (loginForm) {
            loginForm.addEventListener('submit', (e) => this.handleLogin(e));
        }
        
        // Register form
        const registerForm = document.getElementById('register-form');
        if (registerForm) {
            registerForm.addEventListener('submit', (e) => this.handleRegister(e));
        }
        
        // Logout button
        const logoutBtn = document.getElementById('logout-btn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', (e) => this.handleLogout(e));
        }
        
        // Product search
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => this.handleSearch(e));
        }
        
        // Category filter
        const categoryFilter = document.getElementById('category-filter');
        if (categoryFilter) {
            categoryFilter.addEventListener('change', (e) => this.handleCategoryFilter(e));
        }
        
        // Load orders if on dashboard
        if (document.getElementById('orders-container')) {
            this.loadOrders();
        }
    }
    
    // Authentication Methods
    async checkAuthStatus() {
        // This would typically check with server, for now check sessionStorage
        const user = sessionStorage.getItem('currentUser');
        if (user) {
            this.currentUser = JSON.parse(user);
            this.updateUIForLoggedInUser();
        }
    }
    
    async handleLogin(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        try {
            const response = await this.apiCall('login.php', {
                email: email,
                password: password
            });
            
            if (response.status === 'success') {
                this.currentUser = response.user;
                sessionStorage.setItem('currentUser', JSON.stringify(response.user));
                this.showAlert('Login successful!', 'success');
                
                // Redirect based on role
                if (response.user.role === 'admin') {
                    window.location.href = 'admin/dashboard.php';
                } else {
                    window.location.href = 'dashboard.php';
                }
            } else {
                this.showAlert(response.message, 'error');
            }
        } catch (error) {
            this.showAlert('Login failed. Please try again.', 'error');
            console.error('Login error:', error);
        }
    }
    
    async handleRegister(e) {
        e.preventDefault();
        
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm-password').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;
        
        if (password !== confirmPassword) {
            this.showAlert('Passwords do not match', 'error');
            return;
        }
        
        try {
            const response = await this.apiCall('register.php', {
                name: name,
                email: email,
                password: password,
                phone: phone,
                address: address
            });
            
            if (response.status === 'success') {
                this.showAlert('Registration successful! Please login.', 'success');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
            } else {
                this.showAlert(response.message, 'error');
            }
        } catch (error) {
            this.showAlert('Registration failed. Please try again.', 'error');
            console.error('Registration error:', error);
        }
    }
    
    async handleLogout(e) {
        e.preventDefault();
        
        try {
            sessionStorage.removeItem('currentUser');
            this.currentUser = null;
            this.showAlert('Logged out successfully', 'success');
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 1000);
        } catch (error) {
            console.error('Logout error:', error);
        }
    }
    
    // Product Methods
    async loadProducts(showLoading = true) {
        const container = document.getElementById('products-container');
        if (!container) return;
        
        if (showLoading) {
            container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
        }
        
        try {
            const search = document.getElementById('product-search')?.value || '';
            const category = document.getElementById('category-filter')?.value || '';
            
            let url = 'get_products.php?';
            if (search) url += `search=${encodeURIComponent(search)}&`;
            if (category) url += `category=${encodeURIComponent(category)}&`;
            
            const response = await this.apiCall(url, null, 'GET');
            
            if (response.status === 'success') {
                this.products = response.data;
                this.renderProducts();
            } else {
                container.innerHTML = '<div class="alert alert-error">Failed to load products</div>';
            }
        } catch (error) {
            console.error('Load products error:', error);
            container.innerHTML = '<div class="alert alert-error">Error loading products</div>';
        }
    }
    
    renderProducts() {
        const container = document.getElementById('products-container');
        if (!container) return;
        
        if (this.products.length === 0) {
            container.innerHTML = '<div class="alert alert-warning">No products found</div>';
            return;
        }
        
        const productsHTML = this.products.map(product => `
            <div class="card product-card">
                <div class="product-image">
                    ${this.getProductIcon(product.category)}
                </div>
                <div class="product-info">
                    <span class="product-category">${product.category}</span>
                    <h3 class="product-name">${product.name}</h3>
                    <p class="product-price">৳${product.price_per_kg}/${product.unit}</p>
                    <p class="product-stock ${this.getStockClass(product.stock_quantity)}">
                        ${this.getStockText(product.stock_quantity)} ${product.unit} available
                    </p>
                    ${product.description ? `<p class="text-light mb-2">${product.description}</p>` : ''}
                    ${this.currentUser ? this.renderBuyButton(product) : '<p class="text-center"><a href="login.php" class="btn btn-primary">Login to Buy</a></p>'}
                </div>
            </div>
        `).join('');
        
        container.innerHTML = `<div class="products-grid">${productsHTML}</div>`;
        
        // Bind buy button events
        this.bindBuyButtonEvents();
    }
    
    renderBuyButton(product) {
        if (product.stock_quantity <= 0) {
            return '<button class="btn btn-secondary" disabled>Out of Stock</button>';
        }
        
        return `
            <div class="d-flex gap-2 align-center">
                <input type="number" class="form-input" id="qty-${product.id}" 
                       min="0.1" max="${product.stock_quantity}" step="0.1" value="1" 
                       style="width: 80px;">
                <button class="btn btn-primary buy-btn" data-product-id="${product.id}">
                    Buy Now
                </button>
            </div>
        `;
    }
    
    bindBuyButtonEvents() {
        const buyButtons = document.querySelectorAll('.buy-btn');
        buyButtons.forEach(btn => {
            btn.addEventListener('click', (e) => this.handleBuyProduct(e));
        });
    }
    
    async handleBuyProduct(e) {
        const productId = e.target.getAttribute('data-product-id');
        const quantityInput = document.getElementById(`qty-${productId}`);
        const quantity = parseFloat(quantityInput.value);
        
        if (!quantity || quantity <= 0) {
            this.showAlert('Please enter a valid quantity', 'error');
            return;
        }
        
        const product = this.products.find(p => p.id == productId);
        if (quantity > product.stock_quantity) {
            this.showAlert(`Only ${product.stock_quantity} ${product.unit} available`, 'error');
            return;
        }
        
        const confirmed = confirm(`Buy ${quantity} ${product.unit} of ${product.name} for ৳${(quantity * product.price_per_kg).toFixed(2)}?`);
        if (!confirmed) return;
        
        try {
            e.target.disabled = true;
            e.target.textContent = 'Processing...';
            
            const response = await this.apiCall('buy_product.php', {
                product_id: productId,
                quantity: quantity,
                delivery_address: '', // Could add modal for address
                notes: ''
            });
            
            if (response.status === 'success') {
                this.showAlert(response.message, 'success');
                quantityInput.value = '1';
                // Refresh products to show updated stock
                this.loadProducts(false);
            } else {
                this.showAlert(response.message, 'error');
            }
        } catch (error) {
            this.showAlert('Purchase failed. Please try again.', 'error');
            console.error('Buy product error:', error);
        } finally {
            e.target.disabled = false;
            e.target.textContent = 'Buy Now';
        }
    }
    
    // Order Methods
    async loadOrders() {
        const container = document.getElementById('orders-container');
        if (!container) return;
        
        container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
        
        try {
            const response = await this.apiCall('get_orders.php', null, 'GET');
            
            if (response.status === 'success') {
                this.renderOrders(response.data);
            } else {
                container.innerHTML = '<div class="alert alert-error">Failed to load orders</div>';
            }
        } catch (error) {
            console.error('Load orders error:', error);
            container.innerHTML = '<div class="alert alert-error">Error loading orders</div>';
        }
    }
    
    renderOrders(orders) {
        const container = document.getElementById('orders-container');
        if (!container) return;
        
        if (orders.length === 0) {
            container.innerHTML = '<div class="alert alert-warning">No orders found</div>';
            return;
        }
        
        const ordersHTML = `
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    ${orders.map(order => `
                        <tr>
                            <td>#${order.id}</td>
                            <td>${order.product_name}</td>
                            <td>${order.quantity} ${order.unit}</td>
                            <td>৳${order.total_price}</td>
                            <td><span class="badge badge-${order.status}">${order.status}</span></td>
                            <td>${new Date(order.order_date).toLocaleDateString()}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
        
        container.innerHTML = ordersHTML;
    }
    
    // Search and Filter Methods
    handleSearch(e) {
        clearTimeout(this.searchTimeout);
        this.searchTimeout = setTimeout(() => {
            this.loadProducts();
        }, 500);
    }
    
    handleCategoryFilter(e) {
        this.loadProducts();
    }
    
    // Utility Methods
    async apiCall(endpoint, data = null, method = 'POST') {
        const url = this.apiURL + endpoint;
        
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            }
        };
        
        if (data && method === 'POST') {
            options.body = JSON.stringify(data);
        }
        
        const response = await fetch(url, options);
        return await response.json();
    }
    
    showAlert(message, type = 'info') {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type}`;
        alertDiv.textContent = message;
        
        // Insert at top of main content
        const main = document.querySelector('main') || document.body;
        main.insertBefore(alertDiv, main.firstChild);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
    
    updateUIForLoggedInUser() {
        const userInfo = document.getElementById('user-info');
        if (userInfo && this.currentUser) {
            userInfo.innerHTML = `
                <span>Welcome, ${this.currentUser.name}</span>
                <button id="logout-btn" class="btn btn-secondary">Logout</button>
            `;
            
            // Re-bind logout event
            document.getElementById('logout-btn').addEventListener('click', (e) => this.handleLogout(e));
        }
    }
    
    getProductIcon(category) {
        const icons = {
            'Chicken': '🐔',
            'Cow': '🐄',
            'Fish': '🐟',
            'Crops': '🌾',
            'Rice': '🌾',
            'Wheat': '🌾',
            'Dairy': '🥛',
            'Vegetables': '🥕',
            'Fruits': '🍎'
        };
        return icons[category] || '🌱';
    }
    
    getStockClass(stock) {
        if (stock <= 0) return 'stock-out';
        if (stock <= 10) return 'stock-low';
        return 'stock-available';
    }
    
    getStockText(stock) {
        if (stock <= 0) return 'Out of stock';
        if (stock <= 10) return `Low stock: ${stock}`;
        return stock;
    }
}

// Initialize AgroRobin when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.agroRobin = new AgroRobin();
});

// Helper functions for forms
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePassword(password) {
    return password.length >= 6;
}

function formatPrice(price) {
    return `৳${parseFloat(price).toFixed(2)}`;
}

function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString('en-BD');
}