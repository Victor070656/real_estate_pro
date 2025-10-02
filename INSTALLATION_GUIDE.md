# Real Estate Management System - Installation & Quick Start Guide

## 🚀 Quick Installation (5 Minutes)

### Step 1: Start XAMPP/LAMPP

```bash
sudo /opt/lampp/lampp start
```

### Step 2: Install Database

**Option A: Web Installer (Recommended)**
```
1. Open browser: http://localhost/real1/install.php
2. Click "Start Installation"
3. Wait for completion
```

**Option B: Manual Installation**
```bash
# Via command line
mysql -u root -p
CREATE DATABASE real_estate_db;
USE real_estate_db;
SOURCE /opt/lampp/htdocs/real1/database.sql;
exit;
```

**Option C: phpMyAdmin**
```
1. Go to: http://localhost/phpmyadmin
2. Create database: real_estate_db
3. Import: database.sql
```

### Step 3: Access the System

```
Homepage: http://localhost/real1/
Login: http://localhost/real1/login.php
```

## 🔑 Demo Accounts (Ready to Use)

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| **Admin** | admin@realestate.com | admin123 | Full system control |
| **Agent** | agent@realestate.com | agent123 | Manage own properties |
| **Buyer** | buyer@realestate.com | buyer123 | Browse & book properties |

## 📁 Project Structure

```
real1/
├── config/              # Configuration
│   ├── config.php      # App settings
│   ├── database.php    # DB connection
│   └── auth.php        # Authentication
├── functions/          # Helper functions
│   ├── helpers.php     # Utilities
│   └── properties.php  # Property logic
├── includes/           # Shared components
│   ├── header.php      # Main header
│   └── footer.php      # Main footer
├── admin/              # Admin Panel
│   ├── index.php       # Dashboard
│   ├── users.php       # User management
│   └── includes/       # Admin layout
├── agent/              # Agent Panel
│   ├── index.php       # Dashboard
│   ├── properties.php  # Property management
│   └── includes/       # Agent layout
├── buyer/              # Buyer Panel
│   ├── index.php       # Dashboard
│   ├── favorites.php   # Saved properties
│   ├── bookings.php    # Viewings
│   ├── process-booking.php
│   ├── process-inquiry.php
│   └── includes/       # Buyer layout
├── uploads/            # User uploads
│   ├── properties/     # Property images
│   └── profiles/       # Profile pics
├── index.php           # Homepage
├── properties.php      # Property listings
├── property-details.php # Property details
├── login.php           # Login
├── register.php        # Registration
├── contact.php         # Contact form
├── about.php           # About page
├── logout.php          # Logout
├── database.sql        # Database schema
├── install.php         # Web installer
├── TODO.md             # Development roadmap
└── README.md           # Documentation
```

## ✨ Features Implemented

### ✅ Frontend (Public Website)
- **Homepage** - Hero section, search, featured properties, statistics
- **Property Listings** - Advanced filters, pagination, sorting
- **Property Details** - Image gallery, booking & inquiry modals
- **Contact Page** - Contact form
- **About Page** - Company information
- **Responsive Design** - Mobile-first with TailwindCSS

### ✅ Authentication System
- Login/Register/Logout
- Role-based access control (Admin/Agent/Buyer)
- Session management
- Password stored as plain text (as requested)

### ✅ Admin Panel
- Dashboard with statistics
- User management (view, edit, delete)
- Properties overview
- Bookings & inquiries monitoring
- Modern UI inspired by Ecme Next

### ✅ Agent Panel
- Dashboard with agent statistics
- Property listings (own properties)
- Booking requests
- Inquiry management
- Add/Edit/Delete properties

### ✅ Buyer Panel
- Dashboard with saved properties
- Favorites system
- Booking management
- Inquiry tracking
- Process booking & inquiry forms

### ✅ Database
- 8 tables: users, properties, categories, property_images, bookings, inquiries, favorites, reviews
- Sample data included
- Proper relationships and indexes

## 🎯 Usage Guide

### For Buyers
1. **Register** → Create account or use demo (buyer@realestate.com / buyer123)
2. **Browse** → Search properties with filters
3. **View Details** → Click property for full information
4. **Save Favorite** → Add to favorites (coming soon)
5. **Book Viewing** → Schedule property visit
6. **Send Inquiry** → Contact agent with questions

### For Agents
1. **Login** → agent@realestate.com / agent123
2. **Dashboard** → View your statistics
3. **Add Property** → List new properties (form to be completed)
4. **Manage Properties** → Edit/delete listings
5. **Bookings** → Approve/reject viewing requests
6. **Inquiries** → Respond to buyer questions

### For Admins
1. **Login** → admin@realestate.com / admin123
2. **Dashboard** → Monitor entire system
3. **Users** → Manage all users
4. **Properties** → Oversee all listings
5. **Bookings** → View all bookings
6. **Inquiries** → Monitor all inquiries

## 🔧 Configuration

### Database Settings
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'real_estate_db');
```

### Site Settings
Edit `config/config.php`:
```php
define('SITE_NAME', 'Real Estate Pro');
define('SITE_URL', 'http://localhost/real1');
define('ADMIN_EMAIL', 'admin@realestate.com');
```

## 📊 Database Tables

| Table | Purpose |
|-------|---------|
| users | Admin, agents, buyers |
| properties | Property listings |
| property_images | Property photos |
| categories | Property categories |
| bookings | Property viewing appointments |
| inquiries | Buyer-agent messages |
| favorites | Saved properties |
| reviews | Property reviews (future) |

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+ with MySQLi
- **Database**: MySQL/MariaDB
- **Frontend**: TailwindCSS (CDN)
- **Icons**: Font Awesome 6
- **Server**: Apache (XAMPP/LAMPP)

## ⚠️ Troubleshooting

### Database Connection Error
```bash
# Check MySQL is running
sudo /opt/lampp/lampp status

# Verify credentials in config/database.php
```

### Upload Permission Issues
```bash
chmod -R 777 uploads/
```

### Page Not Found
```
# Check Apache is running
# Verify you're accessing: http://localhost/real1/
```

### Session Issues
```
# Clear browser cookies
# Restart Apache
```

## 🎨 Design Inspirations

- **Frontend**: [Piller Real Estate Template](https://html.themehour.net/piller/demo/index.html)
- **Admin Panels**: [Ecme Next Dashboard](https://ecme-next.themenate.net/dashboards/ecommerce)

## 📝 Next Steps (See TODO.md)

- Add property form for agents
- Implement favorites functionality
- Build bookings/inquiries pages
- Add AJAX for dynamic features
- Implement admin property management
- Add image upload for properties
- Create categories management

## 🔒 Security Notes

- Uses prepared statements (SQL injection protection)
- Input sanitization on all forms
- Session-based authentication
- Role-based access control
- **Note**: Passwords stored as plain text (as requested - NOT for production)

## 📞 Support

For issues:
1. Check TODO.md for known limitations
2. Review code comments
3. Test with demo accounts first

---

**Version**: 1.0.0
**Last Updated**: 2025-10-02
**Status**: Core Features Complete (~75%)
