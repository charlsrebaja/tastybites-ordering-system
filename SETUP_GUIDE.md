# 🚀 Quick Setup Guide - TastyBites Food Ordering System

This is a step-by-step guide to get the Food Ordering System up and running on your local XAMPP server.

## ⚡ Quick Start (5 Minutes)

### Step 1: Install XAMPP (2 minutes)

1. Download XAMPP from: https://www.apachefriends.org/
2. Run the installer
3. Install to default location: `C:\xampp` (Windows) or `/Applications/XAMPP` (Mac)
4. Open XAMPP Control Panel
5. Start **Apache** and **MySQL** services

### Step 2: Copy Project Files (1 minute)

1. Copy the entire `food-ordering` folder to XAMPP's `htdocs` directory:
   - Windows: `C:\xampp\htdocs\food-ordering`
   - Mac: `/Applications/XAMPP/htdocs/food-ordering`
   - Linux: `/opt/lampp/htdocs/food-ordering`

### Step 3: Create Database (1 minute)

1. Open your browser
2. Go to: `http://localhost/phpmyadmin`
3. Click "New" in the left sidebar
4. Enter database name: `food_ordering_system`
5. Click "Create"

### Step 4: Import Database (1 minute)

1. Select the `food_ordering_system` database you just created
2. Click the "Import" tab at the top
3. Click "Choose File"
4. Navigate to: `food-ordering/database/food_ordering_db.sql`
5. Click "Go" button at the bottom
6. Wait for success message

### Step 5: Access the Application (30 seconds)

1. Open your browser
2. Go to: `http://localhost/food-ordering`
3. You should see the landing page!

## 🎉 You're Done!

### Test Login Credentials

**Admin Account:**
- Email: `admin@foodorder.com`
- Password: `admin123`

**Customer Account:**
- Email: `juan@example.com`
- Password: `password123`

## 🔍 Verify Installation

### Check if everything is working:

1. ✅ **Landing Page** - You should see the TastyBites homepage
2. ✅ **Registration** - Try creating a new account at `/auth/register.php`
3. ✅ **Login** - Login with customer credentials
4. ✅ **Menu** - Browse the menu at `/customer/menu.php`
5. ✅ **Cart** - Add items to cart
6. ✅ **Checkout** - Complete an order
7. ✅ **Admin** - Login as admin and view dashboard

## 🐛 Troubleshooting

### Issue: "Connection failed" error

**Solution:**
1. Make sure MySQL is running in XAMPP Control Panel
2. Check if the database name is correct: `food_ordering_system`
3. Verify credentials in `config/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Default is empty
   define('DB_NAME', 'food_ordering_system');
   ```

### Issue: Blank white page

**Solution:**
1. Enable error display in `config/config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
2. Check Apache error logs in XAMPP
3. Verify PHP version is 7.4 or higher

### Issue: CSS not loading

**Solution:**
1. Check your internet connection (Tailwind CSS loads from CDN)
2. Clear browser cache (Ctrl + F5)
3. Check if the file paths in `includes/header.php` are correct

### Issue: Images not showing

**Solution:**
1. We're using Unsplash placeholder images
2. Check your internet connection
3. Images will load from external URLs

### Issue: Can't access admin panel

**Solution:**
1. Make sure you're logged in with admin credentials
2. Email: `admin@foodorder.com`
3. Password: `admin123`

## 📂 Project Structure

```
food-ordering/
├── api/              # API endpoints
├── admin/            # Admin panel pages
├── auth/             # Login/Register pages
├── config/           # Configuration files
├── customer/         # Customer pages
├── database/         # SQL files
├── includes/         # Shared components
├── assets/           # Static files
└── index.php         # Landing page
```

## 🔧 Configuration

### Changing Site Settings

Edit `config/config.php`:

```php
// Site Information
define('SITE_NAME', 'TastyBites');  // Change site name
define('SITE_URL', 'http://localhost/food-ordering');  // Change if needed

// Order Settings
define('DELIVERY_FEE', 50);  // Delivery fee in pesos
define('MIN_ORDER_AMOUNT', 100);  // Minimum order amount
```

### Changing Database Settings

Edit `config/db.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Add password if you set one
define('DB_NAME', 'food_ordering_system');
```

## 📚 Learning Resources

### PHP & MySQL
- PHP Official Documentation: https://www.php.net/docs.php
- MySQL Tutorial: https://www.mysqltutorial.org/

### Tailwind CSS
- Tailwind Documentation: https://tailwindcss.com/docs
- Tailwind Components: https://tailwindui.com/components

### JavaScript
- MDN Web Docs: https://developer.mozilla.org/en-US/docs/Web/JavaScript
- JavaScript.info: https://javascript.info/

## 🎯 Next Steps

Now that your system is running, you can:

1. **Explore the Customer Interface**
   - Browse the menu
   - Add items to cart
   - Place an order

2. **Test the Admin Panel**
   - View dashboard statistics
   - Monitor orders
   - Manage the system

3. **Customize the System**
   - Change colors in Tailwind config
   - Add your own food items
   - Modify the layout

4. **Add More Features**
   - Payment gateway integration
   - Email notifications
   - SMS alerts
   - Real-time tracking

## 💡 Tips

- Always backup your database before making changes
- Use XAMPP's phpMyAdmin to manage data easily
- Check the browser console for JavaScript errors
- Review PHP error logs in XAMPP for server issues
- Test on different screen sizes for responsive design

## 🆘 Need Help?

If you encounter any issues:

1. Check the main [README.md](README.md) for detailed documentation
2. Review the troubleshooting section above
3. Check XAMPP error logs
4. Verify all files are in the correct location

## ✨ Features Overview

### Customer Features
- ✅ User Registration & Login
- ✅ Browse Menu with Filters
- ✅ Shopping Cart
- ✅ Checkout & Order Placement
- ✅ Order History & Tracking

### Admin Features
- ✅ Dashboard with Statistics
- 🚧 Food Management (Coming Soon)
- 🚧 Order Management (Coming Soon)
- 🚧 User Management (Coming Soon)
- 🚧 Reports & Analytics (Coming Soon)

---

**Congratulations! You've successfully set up the TastyBites Food Ordering System!** 🎉

Enjoy exploring and customizing your new food ordering platform!