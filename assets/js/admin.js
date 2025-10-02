// Admin JavaScript for AgroRobin
class AdminPanel {
    constructor() {
        this.baseURL = 'http://localhost/AgroRobin/';
        this.apiURL = this.baseURL + 'api/';
        this.currentSection = 'products';
        
        this.init();
    }
    
    init() {
        // Load initial section
        this.showSection('products');
        
        // Bind events
        this.bindEvents();
    }
    
    bindEvents() {
        // Product form
        const productForm = document.getElementById('product-form');
        if (productForm) {
            productForm.addEventListener('submit', (e) => this.handleAddProduct(e));
        }
        
        // Order status filter
        const orderFilter = document.getElementById('order-status-filter');
        if (orderFilter) {
            orderFilter.addEventListener('change', () => this.loadAdminOrders());
        }
    }
    
    showSection(section) {
        // Hide all sections
        document.querySelectorAll('.admin-section').forEach(sec => {
            sec.classList.add('d-none');
        });
        
        // Show selected section
        document.getElementById(`${section}-section`).classList.remove('d-none');
        
        this.currentSection = section;
        
        // Load section data
        switch(section) {
            case 'products':
                this.loadAdminProducts();
                break;
            case 'orders':
                this.loadAdminOrders();
                break;
            case 'users':
                this.loadAdminUsers();
                break;
        }
    }
    
    // Product Management
    async loadAdminProducts() {
        const container = document.getElementById('admin-products-container');
        container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
        
        try {
            const response = await this.apiCall('get_products.php', null, 'GET');
            
            if (response.status === 'success') {
                this.renderAdminProducts(response.data);
            } else {
                container.innerHTML = '<div class="alert alert-error">Failed to load products</div>';
            }
        } catch (error) {
            console.error('Load admin products error:', error);
            container.innerHTML = '<div class="alert alert-error">Error loading products</div>';
        }
    }
    
    renderAdminProducts(products) {
        const container = document.getElementById('admin-products-container');
        
        if (products.length === 0) {
            container.innerHTML = '<div class="alert alert-warning">No products found</div>';
            return;
        }
        
        const productsHTML = `
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th>Unit</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${products.map(product => `
                        <tr>
                            <td>#${product.id}</td>
                            <td>${product.name}</td>
                            <td><span class="product-category">${product.category}</span></td>
                            <td class="${this.getStockClass(product.stock_quantity)}">
                                ${product.stock_quantity} ${product.unit}
                            </td>
                            <td>৳${product.price_per_kg}</td>
                            <td>${product.unit}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-primary" style="font-size: 0.8rem; padding: 0.25rem 0.5rem;" 
                                            onclick="adminPanel.showUpdateStockModal(${product.id}, '${product.name}', ${product.stock_quantity})">
                                        Update Stock
                                    </button>
                                    <button class="btn btn-warning" style="font-size: 0.8rem; padding: 0.25rem 0.5rem;" 
                                            onclick="adminPanel.editProduct(${product.id})">
                                        Edit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
        
        container.innerHTML = productsHTML;
    }
    
    showAddProductForm() {
        document.getElementById('add-product-form').classList.remove('d-none');
    }
    
    hideAddProductForm() {
        document.getElementById('add-product-form').classList.add('d-none');
        document.getElementById('product-form').reset();
    }
    
    async handleAddProduct(e) {
        e.preventDefault();
        
        const name = document.getElementById('product-name').value;
        const category = document.getElementById('product-category').value;
        const stock = document.getElementById('product-stock').value;
        const price = document.getElementById('product-price').value;
        const unit = document.getElementById('product-unit').value;
        const description = document.getElementById('product-description').value;
        
        try {
            const response = await this.apiCall('add_product.php', {
                name: name,
                category: category,
                stock_quantity: parseFloat(stock),
                price_per_kg: parseFloat(price),
                unit: unit,
                description: description
            });
            
            if (response.status === 'success') {
                this.showAlert('Product added successfully!', 'success');
                this.hideAddProductForm();
                this.loadAdminProducts();
            } else {
                this.showAlert(response.message, 'error');
            }
        } catch (error) {
            this.showAlert('Failed to add product', 'error');
            console.error('Add product error:', error);
        }
    }
    
    showUpdateStockModal(productId, productName, currentStock) {
        const newStock = prompt(`Update stock for "${productName}"\\nCurrent stock: ${currentStock}\\n\\nEnter new stock quantity:`);
        
        if (newStock !== null && !isNaN(newStock) && newStock >= 0) {
            this.updateStock(productId, parseFloat(newStock));
        }
    }
    
    async updateStock(productId, newStock) {
        try {
            const response = await this.apiCall('update_stock.php', {
                product_id: productId,
                stock_quantity: newStock
            });
            
            if (response.status === 'success') {
                this.showAlert(response.message, 'success');
                this.loadAdminProducts();
            } else {
                this.showAlert(response.message, 'error');
            }
        } catch (error) {
            this.showAlert('Failed to update stock', 'error');
            console.error('Update stock error:', error);
        }
    }
    
    // Order Management
    async loadAdminOrders() {
        const container = document.getElementById('admin-orders-container');
        container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
        
        try {
            const status = document.getElementById('order-status-filter')?.value || '';
            let url = 'get_all_orders.php?';
            if (status) url += `status=${encodeURIComponent(status)}`;
            
            const response = await this.apiCall(url, null, 'GET');
            
            if (response.status === 'success') {
                this.renderAdminOrders(response.data);
            } else {
                container.innerHTML = '<div class="alert alert-error">Failed to load orders</div>';
            }
        } catch (error) {
            console.error('Load admin orders error:', error);
            container.innerHTML = '<div class="alert alert-error">Error loading orders</div>';
        }
    }
    
    renderAdminOrders(orders) {
        const container = document.getElementById('admin-orders-container');
        
        if (orders.length === 0) {
            container.innerHTML = '<div class="alert alert-warning">No orders found</div>';
            return;
        }
        
        const ordersHTML = `
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${orders.map(order => `
                        <tr>
                            <td>#${order.id}</td>
                            <td>${order.customer_name}</td>
                            <td>${order.product_name}</td>
                            <td>${order.quantity} ${order.unit}</td>
                            <td>৳${order.total_price}</td>
                            <td><span class="badge badge-${order.status}">${order.status}</span></td>
                            <td>${new Date(order.order_date).toLocaleDateString()}</td>
                            <td>
                                <select class="form-select" style="font-size: 0.8rem;" 
                                        onchange="adminPanel.updateOrderStatus(${order.id}, this.value)">
                                    <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                                    <option value="confirmed" ${order.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                                    <option value="delivered" ${order.status === 'delivered' ? 'selected' : ''}>Delivered</option>
                                    <option value="cancelled" ${order.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                                </select>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
        
        container.innerHTML = ordersHTML;
    }
    
    async updateOrderStatus(orderId, newStatus) {
        try {
            const response = await this.apiCall('update_order_status.php', {
                order_id: orderId,
                status: newStatus
            });
            
            if (response.status === 'success') {
                this.showAlert('Order status updated', 'success');
            } else {
                this.showAlert(response.message, 'error');
                this.loadAdminOrders(); // Refresh to revert changes
            }
        } catch (error) {
            this.showAlert('Failed to update order status', 'error');
            console.error('Update order status error:', error);
            this.loadAdminOrders();
        }
    }
    
    // User Management
    async loadAdminUsers() {
        const container = document.getElementById('admin-users-container');
        container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
        
        try {
            const response = await this.apiCall('get_all_users.php', null, 'GET');
            
            if (response.status === 'success') {
                this.renderAdminUsers(response.data);
            } else {
                container.innerHTML = '<div class="alert alert-error">Failed to load users</div>';
            }
        } catch (error) {
            console.error('Load admin users error:', error);
            container.innerHTML = '<div class="alert alert-error">Error loading users</div>';
        }
    }
    
    renderAdminUsers(users) {
        const container = document.getElementById('admin-users-container');
        
        if (users.length === 0) {
            container.innerHTML = '<div class="alert alert-warning">No users found</div>';
            return;
        }
        
        const usersHTML = `
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${users.map(user => `
                        <tr>
                            <td>#${user.id}</td>
                            <td>${user.name}</td>
                            <td>${user.email}</td>
                            <td>${user.phone || 'N/A'}</td>
                            <td><span class="badge badge-${user.role}">${user.role}</span></td>
                            <td>${new Date(user.created_at).toLocaleDateString()}</td>
                            <td>
                                <button class="btn btn-warning" style="font-size: 0.8rem; padding: 0.25rem 0.5rem;" 
                                        onclick="adminPanel.viewUserDetails(${user.id})">
                                    View Details
                                </button>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
        
        container.innerHTML = usersHTML;
    }
    
    viewUserDetails(userId) {
        // This could open a modal with user details and order history
        alert(`User details for ID: ${userId}\\n\\nThis feature could show:\\n- User profile information\\n- Order history\\n- Activity logs`);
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
        const main = document.querySelector('main');
        main.insertBefore(alertDiv, main.firstChild);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
    
    getStockClass(stock) {
        if (stock <= 0) return 'stock-out';
        if (stock <= 10) return 'stock-low';
        return 'stock-available';
    }
}

// Global functions for template usage
function showSection(section) {
    window.adminPanel.showSection(section);
}

function showAddProductForm() {
    window.adminPanel.showAddProductForm();
}

function hideAddProductForm() {
    window.adminPanel.hideAddProductForm();
}

function loadAdminProducts() {
    window.adminPanel.loadAdminProducts();
}

function loadAdminOrders() {
    window.adminPanel.loadAdminOrders();
}

function loadAdminUsers() {
    window.adminPanel.loadAdminUsers();
}

// Initialize admin panel when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.adminPanel = new AdminPanel();
});