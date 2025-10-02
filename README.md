# Real Estate Management System

A comprehensive real estate management platform built with PHP (MySQLi) and TailwindCSS. Features role-based access control for Admins, Agents, and Buyers.

## Features

- **Role-Based Access Control**: Admin, Agent, and Buyer dashboards
- **Property Management**: Full CRUD operations for properties
- **Advanced Search & Filtering**: Search by location, price, type, bedrooms, etc.
- **Booking System**: Schedule property viewings
- **Inquiry System**: Contact agents about properties
- **Favorites System**: Save properties for later
- **Responsive Design**: Mobile-first design with TailwindCSS
- **Modern UI**: Inspired by Piller (frontend) and Ecme Next (admin panels)

## Tech Stack

- **Backend**: PHP 7.4+ with MySQLi
- **Database**: MySQL/MariaDB
- **Frontend**: TailwindCSS (via CDN)
- **Icons**: Font Awesome 6
- **Server**: Apache (XAMPP/LAMPP)

## Installation

### Prerequisites

- XAMPP/LAMPP installed
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server

### Step 1: Clone/Copy Files

Copy all project files to your XAMPP/LAMPP `htdocs` directory:

```bash
# Example path
/opt/lampp/htdocs/real1/
```

### Step 2: Create Database

1. Start Apache and MySQL services:

```bash
sudo /opt/lampp/lampp start
```

2. Access phpMyAdmin:

```
http://localhost/phpmyadmin
```

3. Create a new database named `real_estate_db`

4. Import the database schema:

```bash
# Via command line
mysql -u root -p real_estate_db < database.sql

# Or use phpMyAdmin import feature
```

### Step 3: Configure Database Connection

The database configuration is already set in `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'real_estate_db');
```

If your database credentials are different, update this file accordingly.

### Step 4: Set Permissions

Ensure the uploads directory is writable:

```bash
chmod -R 777 uploads/
```

### Step 5: Access the Application

Open your browser and navigate to:

```
http://localhost/real1/
```

## Default Accounts

The system comes with 3 pre-configured demo accounts:

### Admin Account
- **Email**: admin@realestate.com
- **Password**: admin123
- **Access**: Full system access, manage users and properties

### Agent Account
- **Email**: agent@realestate.com
- **Password**: agent123
- **Access**: Manage own properties, view inquiries and bookings

### Buyer Account
- **Email**: buyer@realestate.com
- **Password**: buyer123
- **Access**: Browse properties, save favorites, make bookings

## Project Structure

```
real1/
├── config/              # Configuration files
│   ├── config.php      # App configuration
│   ├── database.php    # Database connection
│   └── auth.php        # Authentication functions
├── functions/          # Helper functions
│   ├── helpers.php     # General helpers
│   └── properties.php  # Property-related functions
├── includes/           # Reusable components
│   ├── header.php      # Site header
│   └── footer.php      # Site footer
├── admin/              # Admin panel
│   ├── index.php       # Admin dashboard
│   ├── includes/       # Admin components
│   └── api/            # Admin API endpoints
├── agent/              # Agent panel
│   ├── index.php       # Agent dashboard
│   ├── includes/       # Agent components
│   └── api/            # Agent API endpoints
├── buyer/              # Buyer panel
│   ├── index.php       # Buyer dashboard
│   ├── includes/       # Buyer components
│   └── api/            # Buyer API endpoints
├── assets/             # Static assets
│   ├── css/            # Custom CSS
│   ├── js/             # Custom JavaScript
│   └── images/         # Site images
├── uploads/            # User uploads
│   ├── properties/     # Property images
│   └── profiles/       # Profile pictures
├── api/                # Public API endpoints
├── index.php           # Homepage
├── properties.php      # Property listings
├── property-details.php # Property detail page
├── login.php           # Login page
├── register.php        # Registration page
├── logout.php          # Logout handler
├── database.sql        # Database schema
├── TODO.md             # Development roadmap
└── README.md           # This file
```

## Usage Guide

### For Buyers

1. **Register/Login**: Create an account or use the demo buyer account
2. **Browse Properties**: Search and filter properties by your preferences
3. **View Details**: Click on any property to see full details
4. **Save Favorites**: Click the heart icon to save properties
5. **Book Viewing**: Schedule a property visit
6. **Send Inquiry**: Contact the agent with questions

### For Agents

1. **Login**: Use your agent credentials
2. **Add Property**: List new properties with images and details
3. **Manage Properties**: Edit or delete your listings
4. **View Inquiries**: Respond to buyer inquiries
5. **Manage Bookings**: Approve or reject viewing requests

### For Admins

1. **Login**: Use admin credentials
2. **Manage Users**: Create, edit, or delete user accounts
3. **Manage All Properties**: Full control over all listings
4. **View Analytics**: Monitor bookings and inquiries
5. **System Settings**: Configure site-wide settings

## Security Features

- Prepared statements to prevent SQL injection
- Input sanitization and validation
- Session-based authentication
- Role-based access control
- CSRF protection (to be implemented in production)

## Development

### Adding New Features

1. Review `TODO.md` for the complete development roadmap
2. Create new functions in the `functions/` directory
3. Add API endpoints in the respective `api/` directories
4. Update the UI using TailwindCSS utility classes

### Database Changes

1. Modify `database.sql` with new schema changes
2. Test the changes locally
3. Document the changes in this README

## Troubleshooting

### Database Connection Error

- Verify MySQL is running: `sudo /opt/lampp/lampp status`
- Check database credentials in `config/database.php`
- Ensure the database `real_estate_db` exists

### Permission Denied on Uploads

```bash
chmod -R 777 uploads/
```

### Page Not Found (404)

- Ensure `.htaccess` is configured if using clean URLs
- Verify Apache mod_rewrite is enabled

### Session Issues

- Check that `session_start()` is called in `config/config.php`
- Verify PHP session directory is writable

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

This project is open-source and available for educational purposes.

## Credits

- **Design Inspiration**:
  - Frontend: [Piller Real Estate Template](https://html.themehour.net/piller/demo/index.html)
  - Admin Panels: [Ecme Next Dashboard](https://ecme-next.themenate.net/dashboards/ecommerce)
- **Icons**: Font Awesome 6
- **CSS Framework**: TailwindCSS

## Support

For issues or questions:
1. Check the `TODO.md` file for known limitations
2. Review the code comments in respective files
3. Test with demo accounts first

---

**Version**: 1.0.0
**Last Updated**: 2025-10-02
