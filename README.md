# AB Studio - Complete Web Application

A full-featured web application for AB Studio - Sri Lanka's #1 Creative Graphic Design Agency.

## Features

### Fixed Issues
1. **Registration & Admin Login Loop** - Fixed with proper PHP session management
2. **Order Form Redirection** - Fixed to properly redirect to payment page

### New Features
3. **Payment Receipt Upload System** - Users can upload payment receipts (Image/PDF)
4. **Portfolio Management System** - Admin can upload, manage, and display portfolio items

## File Structure

```
/
├── admin.php              # Admin dashboard with portfolio management
├── index.php              # Home page
├── login.php              # User login page
├── logout.php             # Logout handler
├── payment.php            # Payment page with receipt upload
├── register.php           # User registration page
├── db-config.php          # Database configuration
├── database.sql           # SQL to create all tables
├── includes/
│   ├── header.php         # Common header template
│   ├── footer.php         # Common footer template
│   ├── auth.php           # Authentication helper functions
│   └── firebase-config.php # Firebase configuration
├── api/
│   ├── check-session.php       # Check PHP session status
│   ├── delete-portfolio.php    # Delete portfolio item
│   ├── get-orders.php          # Get orders (admin only)
│   ├── get-payments.php        # Get payments (admin only)
│   ├── get-portfolio.php       # Get portfolio items
│   ├── get-stats.php           # Get dashboard stats
│   ├── get-users.php           # Get users (admin only)
│   ├── php-login.php           # PHP login handler
│   ├── portfolio-upload.php    # Upload portfolio image
│   ├── save-order.php          # Save order to database
│   ├── save-payment.php        # Save payment record
│   ├── social-login.php        # Social login handler
│   ├── update-order-status.php # Update order status
│   ├── update-payment-status.php # Update payment status
│   └── upload-receipt.php      # Upload payment receipt
├── assets/
│   ├── css/
│   │   ├── style.css      # Main stylesheet
│   │   ├── auth.css       # Authentication pages styles
│   │   └── admin.css      # Admin dashboard styles
│   └── js/
│       ├── main.js        # Main JavaScript
│       ├── admin.js       # Admin dashboard JavaScript
│       └── payment.js     # Payment page JavaScript
└── uploads/
    ├── receipts/          # Uploaded payment receipts
    └── portfolio/         # Uploaded portfolio images
```

## Setup Instructions

### 1. Database Setup

1. Create a MySQL database named `abstudio_db`
2. Import the `database.sql` file:
   ```bash
   mysql -u root -p abstudio_db < database.sql
   ```
3. Update database credentials in `db-config.php` if needed

### 2. Configuration

1. **Database Configuration** (`db-config.php`):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'abstudio_db');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   ```

2. **Firebase Configuration** (`includes/firebase-config.php`):
   - Update the Firebase config with your actual credentials
   - Get your Firebase config from Firebase Console > Project Settings

### 3. File Permissions

Ensure the following directories are writable by the web server:
```bash
chmod 755 uploads/
chmod 755 uploads/receipts/
chmod 755 uploads/portfolio/
```

### 4. Default Admin Credentials

- **Email**: admin@abstudio.lk
- **Password**: admin123

**IMPORTANT**: Change the default password immediately after first login!

## API Endpoints

### Public Endpoints
- `GET /api/get-portfolio.php` - Get portfolio items
- `POST /api/social-login.php` - Social login

### Protected Endpoints (Admin Only)
- `GET /api/get-orders.php` - Get all orders
- `GET /api/get-payments.php` - Get all payments
- `GET /api/get-users.php` - Get all users
- `GET /api/get-stats.php` - Get dashboard statistics
- `POST /api/save-order.php` - Save new order
- `POST /api/save-payment.php` - Save payment record
- `POST /api/upload-receipt.php` - Upload payment receipt
- `POST /api/portfolio-upload.php` - Upload portfolio item
- `POST /api/delete-portfolio.php` - Delete portfolio item
- `POST /api/update-order-status.php` - Update order status
- `POST /api/update-payment-status.php` - Update payment status

## Security Features

1. **Prepared Statements** - All database queries use prepared statements
2. **Password Hashing** - Passwords are hashed using bcrypt
3. **CSRF Protection** - Forms include CSRF tokens
4. **File Upload Validation** - Uploaded files are validated for type and size
5. **Session Security** - Secure session configuration
6. **Input Sanitization** - All user inputs are sanitized

## Payment Receipt Upload

- Supported formats: JPG, PNG, WebP, PDF
- Maximum file size: 5MB
- Files are stored in `/uploads/receipts/YYYY/MM/`
- Receipt URLs are saved in the database

## Portfolio Management

- Supported image formats: JPG, PNG, WebP, GIF
- Maximum file size: 10MB
- Images are automatically resized and thumbnails are created
- Files are stored in `/uploads/portfolio/YYYY/MM/`

## Browser Compatibility

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Troubleshooting

### Login Issues
1. Check if PHP sessions are enabled
2. Verify database connection
3. Check `api/check-session.php` returns correct data

### Upload Issues
1. Verify directory permissions
2. Check PHP `upload_max_filesize` and `post_max_size`
3. Ensure GD library is installed for image processing

### Database Issues
1. Verify database credentials
2. Check if all tables are created properly
3. Review error logs for specific errors

## License

This project is proprietary software for AB Studio.

## Support

For support, contact: hello@abstudio.lk
