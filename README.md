# AgroRobin - Agricultural Products Platform

AgroRobin is a web-based platform that connects farmers directly with consumers, offering fresh agricultural products with real-time stock management, secure user authentication, and transparent pricing.

## 🌟 Features

### For Customers
- **Browse Products**: View available agricultural products (chicken, cow, fish, crops, dairy, vegetables)
- **Real-time Stock**: Live inventory updates showing current availability
- **User Authentication**: Secure registration and login system
- **Purchase System**: Buy products with automatic stock reduction
- **Order Tracking**: View purchase history and order status
- **Search & Filter**: Find products by name or category

### For Administrators
- **Product Management**: Add, edit, and update product inventory
- **Order Management**: View and update order statuses
- **User Management**: Monitor user accounts and activity
- **Stock Control**: Real-time stock updates and low-stock alerts
- **Dashboard Analytics**: Overview of sales and inventory

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+ with MySQL
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Server**: XAMPP (Apache + MySQL + PHP)
- **Database**: MySQL 5.7+
- **Architecture**: RESTful API design

## 📋 Prerequisites

- XAMPP Server (Apache + MySQL + PHP)
- Web Browser (Chrome, Firefox, Safari, Edge)
- MySQL Database

## 🚀 Installation & Setup

### 1. XAMPP Setup
1. Download and install [XAMPP](https://www.apachefriends.org/download.html)
2. Start Apache and MySQL services from XAMPP Control Panel

### 2. Project Setup
1. Clone or download the project to your XAMPP htdocs directory:
   ```
   d:\xampp\htdocs\AgroRobin\
   ```

### 3. Database Configuration
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Import the database:
   - Click "Import" tab
   - Choose file: `database/agro_robin.sql`
   - Click "Go" to import

   **OR** run the SQL manually:
   - Create new database named `agro_robin`
   - Copy and paste the contents of `database/agro_robin.sql`
   - Execute the SQL

### 4. Configuration
1. Open `includes/config.php`
2. Verify database settings:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'root');
   define('DB_PASSWORD', ''); // Usually empty for XAMPP
   define('DB_NAME', 'agro_robin');
   ```

### 5. Access the Application
1. **Homepage**: http://localhost/AgroRobin/
2. **Admin Panel**: http://localhost/AgroRobin/admin/dashboard.php

## 👤 Default Accounts

### Admin Account
- **Email**: admin@agrorobin.com
- **Password**: admin123

### Test User Account
You can register a new user account through the registration page.

## 📁 Project Structure

```
AgroRobin/
├── .github/
│   └── copilot-instructions.md
├── admin/
│   └── dashboard.php
├── api/
│   ├── add_product.php
│   ├── buy_product.php
│   ├── get_all_orders.php
│   ├── get_all_users.php
│   ├── get_orders.php
│   ├── get_products.php
│   ├── login.php
│   ├── logout.php
│   ├── register.php
│   ├── update_order_status.php
│   └── update_stock.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   ├── admin.js
│   │   └── main.js
│   └── images/
├── database/
│   └── agro_robin.sql
├── includes/
│   ├── auth.php
│   ├── config.php
│   └── db.php
├── dashboard.php
├── index.php
├── login.php
├── register.php
└── README.md
```

## 🗄️ Database Schema

### Tables
- **users**: User accounts and authentication
- **products**: Product catalog with inventory
- **orders**: Customer orders and transactions
- **transactions**: Payment and transaction records

## 🔧 Usage Guide

### For Customers
1. **Register/Login**: Create account or login to existing account
2. **Browse Products**: View available products on homepage
3. **Search & Filter**: Use search bar or category filter
4. **Purchase**: Select quantity and click "Buy Now"
5. **Track Orders**: View order history in dashboard

### For Administrators
1. **Login**: Use admin credentials to access admin panel
2. **Manage Products**: Add new products or update existing inventory
3. **Monitor Orders**: View all customer orders and update status
4. **User Management**: Monitor user accounts and activity

## 🌐 API Endpoints

### Authentication
- `POST /api/register.php` - User registration
- `POST /api/login.php` - User login
- `GET /api/logout.php` - User logout

### Products
- `GET /api/get_products.php` - Get all products
- `POST /api/add_product.php` - Add new product (Admin)
- `POST /api/update_stock.php` - Update product stock (Admin)

### Orders
- `POST /api/buy_product.php` - Place new order
- `GET /api/get_orders.php` - Get user orders
- `GET /api/get_all_orders.php` - Get all orders (Admin)
- `POST /api/update_order_status.php` - Update order status (Admin)

### Users
- `GET /api/get_all_users.php` - Get all users (Admin)

## 🔒 Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session management for user authentication
- Role-based access control (User/Admin)
- Input validation and sanitization

## 🚀 Deployment

### Local Development
1. Ensure XAMPP is running
2. Access via `http://localhost/AgroRobin/`

### Production Deployment
1. Upload files to web server
2. Create MySQL database and import schema
3. Update `includes/config.php` with production database credentials
4. Ensure proper file permissions
5. Configure SSL certificate for HTTPS

## 🔧 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check XAMPP MySQL service is running
   - Verify database credentials in `includes/config.php`
   - Ensure `agro_robin` database exists

2. **403 Forbidden Error**
   - Check file permissions
   - Ensure Apache service is running
   - Verify .htaccess configuration

3. **API Errors**
   - Check browser console for JavaScript errors
   - Verify API endpoints are accessible
   - Check PHP error logs

### Debug Mode
Enable debug mode in `includes/config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📝 License

This project is open source. Feel free to use and modify for your needs.

## 📞 Support

For support or questions:
- Email: info@agrorobin.com
- Phone: +880 1234-567890

## 🏗️ Future Enhancements

- Payment gateway integration
- Mobile app development
- Advanced analytics dashboard
- Multi-language support
- Email notifications
- SMS alerts for order updates
- Product image uploads
- Customer reviews and ratings
- Inventory alerts for low stock
- Sales reporting and analytics

---

**AgroRobin** - Connecting farms to tables with technology and trust! 🌱