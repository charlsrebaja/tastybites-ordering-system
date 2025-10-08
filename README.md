# 🍔 TastyBites - Food Ordering System

A complete, responsive food ordering system built with HTML, Tailwind CSS, JavaScript, PHP (native), and MySQL. Designed to run on XAMPP with a modern UI using Tailwind CSS and shadcn-inspired components.

![PHP](https://img.shields.io/badge/PHP-7.4+-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)
![Tailwind](https://img.shields.io/badge/Tailwind-3.x-38bdf8)
![License](https://img.shields.io/badge/License-MIT-green)

## ✨ Features

### 👥 User Features
- **User Authentication**
  - Secure registration and login system
  - Password hashing with PHP `password_hash()`
  - Role-based access (Admin & Customer)
  - Session management

- **Menu Browsing**
  - Browse all available food items
  - Filter by categories (Burgers, Pizza, Pasta, Drinks, Desserts, Salads)
  - Search functionality
  - Price range filtering
  - Sort options (newest, price, name)

- **Shopping Cart**
  - Add items to cart
  - Update quantities
  - Remove items
  - Real-time cart count updates
  - Persistent cart (stored in database)

- **Order Management**
  - Complete checkout process
  - Multiple payment methods (Cash, Card, Online)
  - Order tracking
  - Order history with detailed views
  - Real-time order status updates

### 👨‍💼 Admin Features
- **Dashboard**
  - Overview statistics (Total Orders, Revenue, Customers)
  - Recent orders display
  - Popular items analytics
  - Order status distribution charts

- **Order Management**
  - View all orders
  - Update order status
  - Filter orders by status and date
  - Cancel/Complete orders

- **Menu Management** (In Progress)
  - Add, edit, delete food items
  - Upload food images
  - Manage categories
  - Set availability status

- **User Management** (In Progress)
  - View all customers
  - Manage user accounts
  - View user statistics

- **Reports** (In Progress)
  - Daily/Monthly sales reports
  - Revenue analytics
  - Popular items reports

## 🚀 Getting Started

### Prerequisites

Before you begin, ensure you have the following installed:

- **XAMPP** (v7.4 or higher)
  - Download from: https://www.apachefriends.org/
  - Includes Apache, MySQL, and PHP

### Installation Steps

#### 1. Install XAMPP

1. Download XAMPP from the official website
2. Run the installer and follow the setup wizard
3. Install to the default directory (e.g., `C:\xampp` on Windows)
4. Start Apache and MySQL from the XAMPP Control Panel

#### 2. Clone/Download the Project

```bash
# Clone the repository (if using Git)
git clone <repository-url> C:/xampp/htdocs/food-ordering

# Or manually download and extract to:
# C:/xampp/htdocs/food-ordering
```

#### 3. Create the Database

1. Open your web browser
2. Navigate to: `http://localhost/phpmyadmin`
3. Click on "New" to create a new database
4. Name it: `food_ordering_system`
5. Click "Create"

#### 4. Import Database Schema

**Method 1: Using phpMyAdmin**
1. Select the `food_ordering_system` database
2. Click on the "Import" tab
3. Click "Choose File" and select: `database/food_ordering_db.sql`
4. Click "Go" to import

**Method 2: Using MySQL Command Line**
```bash
# Navigate to XAMPP MySQL bin directory
cd C:\xampp\mysql\bin

# Import the SQL file
mysql -u root -p food_ordering_system < C:\xampp\htdocs\food-ordering\database\food_ordering_db.sql
```

#### 5. Configure Database Connection

The database configuration is already set up in `config/db.php` with default XAMPP settings:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Default XAMPP has no password
define('DB_NAME', 'food_ordering_system');
```

If you have a different MySQL password, update the `DB_PASS` value.

#### 6. Access the Application

Open your web browser and navigate to:

```
http://localhost/food-ordering
```

## 🔐 Default Login Credentials

### Admin Account
- **Email:** admin@foodorder.com
- **Password:** admin123

### Customer Account (Sample)
- **Email:** juan@example.com
- **Password:** password123

## 📁 Project Structure

```
food-ordering/
├── api/                          # API endpoints
│   ├── add_to_cart.php          # Add items to cart
│   └── get_cart_count.php       # Get cart item count
├── admin/                        # Admin panel
│   ├── dashboard.php            # Admin dashboard
│   ├── manage_food.php          # Food management (Coming)
│   ├── manage_orders.php        # Order management (Coming)
│   ├── manage_users.php         # User management (Coming)
│   └── reports.php              # Reports (Coming)
├── auth/                         # Authentication
│   ├── login.php                # Login page
│   ├── register.php             # Registration page
│   └── logout.php               # Logout handler
├── config/                       # Configuration files
│   ├── db.php                   # Database connection
│   └── config.php               # Site configuration & helpers
├── customer/                     # Customer pages
│   ├── menu.php                 # Browse menu
│   ├── cart.php                 # Shopping cart
│   ├── checkout.php             # Checkout page
│   └── orders.php               # Order history
├── database/                     # Database files
│   └── food_ordering_db.sql     # Database schema
├── includes/                     # Shared components
│   ├── header.php               # Header with navigation
│   └── footer.php               # Footer
├── assets/                       # Static assets
│   ├── css/                     # Custom CSS (if any)
│   ├── js/                      # Custom JavaScript
│   └── images/                  # Images
│       └── uploads/             # Uploaded images
├── index.php                     # Landing page
├── about.php                     # About page (Coming)
├── contact.php                   # Contact page (Coming)
└── README.md                     # This file
```

## 🎨 Technologies Used

### Frontend
- **HTML5** - Semantic markup
- **Tailwind CSS 3.x** - Utility-first CSS framework
- **JavaScript (ES6+)** - Client-side interactivity
- **Font Awesome 6.x** - Icon library
- **Google Fonts** - Typography (Inter, Poppins)
- **Alpine.js** - Lightweight JavaScript framework for dropdowns

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Database management
- **Native PHP** - No frameworks, pure PHP code

### Design
- **Responsive Design** - Mobile-first approach
- **Modern UI/UX** - Clean, intuitive interface
- **Color Palette** - Amber/Orange theme for food branding

## 🔧 Configuration

### Site Settings (`config/config.php`)

```php
// Site Information
define('SITE_NAME', 'TastyBites');
define('SITE_URL', 'http://localhost/food-ordering');

// File Upload Settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024);  // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Order Settings
define('DELIVERY_FEE', 50);
define('MIN_ORDER_AMOUNT', 100);

// Pagination
define('ITEMS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 10);
```

### Database Tables

The system uses the following database tables:

1. **users** - User accounts (admin & customers)
2. **categories** - Food categories
3. **food_items** - Menu items
4. **orders** - Customer orders
5. **order_items** - Items in each order
6. **cart** - Shopping cart items
7. **messages** - Contact form messages

## 🔒 Security Features

- **Password Hashing** - Using PHP `password_hash()` with bcrypt
- **SQL Injection Prevention** - Prepared statements with mysqli
- **XSS Protection** - Input sanitization with `htmlspecialchars()`
- **CSRF Protection** - Session-based validation
- **Input Validation** - Server-side and client-side validation
- **Role-Based Access Control** - Admin and customer roles

## 📱 Responsive Design

The system is fully responsive and works on:
- 📱 Mobile devices (320px+)
- 📱 Tablets (768px+)
- 💻 Desktops (1024px+)
- 🖥️ Large screens (1440px+)

## 🎯 Key Features Implementation

### Shopping Cart
- Items stored in database for persistence
- Real-time updates using JavaScript fetch API
- Quantity management
- Total calculation with delivery fee

### Order Processing
1. Customer adds items to cart
2. Proceeds to checkout
3. Fills delivery details
4. Selects payment method
5. Confirms order
6. Order stored in database
7. Cart cleared
8. Redirect to order history

### Admin Dashboard
- Real-time statistics
- Recent orders monitoring
- Popular items tracking
- Order status distribution

## 🐛 Troubleshooting

### Common Issues

**1. Database Connection Error**
```
Solution: Check if MySQL is running in XAMPP Control Panel
Verify database credentials in config/db.php
```

**2. Blank Page / White Screen**
```
Solution: Enable error reporting
Add to config/config.php:
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

**3. Images Not Displaying**
```
Solution: Check file permissions on assets/images/uploads/
Ensure the directory exists and is writable
```

**4. Session Issues**
```
Solution: Clear browser cookies and cache
Check PHP session configuration in php.ini
```

**5. CSS Not Loading**
```
Solution: Verify Tailwind CSS CDN is accessible
Check internet connection
Clear browser cache
```

## 📊 Sample Data

The database comes pre-populated with:
- 1 Admin account
- 3 Sample customers
- 6 Food categories
- 24 Food items
- 3 Sample orders

## 🚧 Upcoming Features

- [ ] Complete admin food management (CRUD)
- [ ] Complete admin order management
- [ ] Complete admin user management
- [ ] Sales reports and analytics
- [ ] Contact form with email integration
- [ ] Advanced search with live results
- [ ] Dark mode toggle
- [ ] Order success modal with animations
- [ ] Email notifications
- [ ] SMS notifications integration
- [ ] Real-time order tracking
- [ ] Customer reviews and ratings
- [ ] Loyalty points system
- [ ] Discount coupons
- [ ] Multi-language support

## 📝 API Endpoints

### Cart API
- `POST /api/add_to_cart.php` - Add item to cart
- `GET /api/get_cart_count.php` - Get cart item count

### Order API (Coming)
- `POST /api/cancel_order.php` - Cancel an order
- `POST /api/update_order_status.php` - Update order status

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👨‍💻 Author

**Kilo Code**
- Full-stack web developer
- Specialized in PHP, JavaScript, and modern web technologies

## 🙏 Acknowledgments

- **Tailwind CSS** - For the amazing utility-first CSS framework
- **Font Awesome** - For the comprehensive icon library
- **Unsplash** - For high-quality placeholder images
- **XAMPP Team** - For the excellent local development environment

## 📞 Support

For support, email support@tastybites.com or create an issue in the repository.

## 🌟 Star This Project

If you find this project helpful, please give it a ⭐ on GitHub!

---

**Note:** This is a demonstration project for educational purposes. For production use, additional security measures and optimizations are recommended.

## 📸 Screenshots

### Landing Page
![Landing Page](docs/screenshots/landing.png)

### Menu Page
![Menu Page](docs/screenshots/menu.png)

### Shopping Cart
![Shopping Cart](docs/screenshots/cart.png)

### Admin Dashboard
![Admin Dashboard](docs/screenshots/admin.png)

---

Made with ❤️ and ☕ by Kilo Code