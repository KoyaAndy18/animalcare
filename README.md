# Animal Care Website

A complete animal care website built with PHP Slim framework, featuring user authentication, product catalog, and pet care resources.

## Features

- **User Authentication**: Registration, login, logout with PHP-Auth (Delight-PHP)
- **Responsive Design**: Bootstrap 5 with custom animal-friendly theme
- **Animal Care Content**: Pet care tips, product showcase, about us pages
- **Database**: MySQL database with automatic table creation
- **Modern Architecture**: PHP Slim 4 framework with dependency injection

## Project Structure

```
animalcare/
├── public/               # Web root directory
│   ├── index.php        # Front controller
│   └── .htaccess        # URL rewriting rules
├── src/                  # Application source code
│   ├── routes/          # Route definitions
│   │   ├── home.php     # Homepage routes
│   │   ├── auth.php     # Authentication routes
│   │   └── about.php    # About/Contact routes
│   ├── middleware/      # Middleware classes
│   │   └── auth.php     # Authentication middleware
│   └── dependencies.php # Dependency injection configuration
├── templates/           # PHP templates
│   ├── layout.php      # Main layout with navbar
│   ├── home.php        # Homepage template
│   ├── about.php       # About/Contact template
│   ├── login.php       # Login form
│   ├── register.php    # Registration form
│   └── dashboard.php   # User dashboard
├── data/               # Database directory
│   └── database.sqlite # SQLite database file
├── vendor/             # Composer dependencies
├── composer.json       # PHP dependencies
└── README.md           # This file
```

## Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher (with PDO MySQL extension)
- Apache with mod_rewrite enabled
- Composer (for dependency management)

## Installation

1. **Clone or extract the project** to your web server directory (e.g., `c:/xampp/htdocs/animalcare`)

2. **Install dependencies**:
   ```bash
   composer install
   ```

3. **Set permissions** (on Linux/Mac):
   ```bash
   chmod 666 data/database.sqlite
   chmod 755 data/
   ```

   On Windows, ensure the web server has write permissions to the `data/` directory.

4. **Configure your web server**:
   
   **Apache**: Ensure mod_rewrite is enabled and point your virtual host to the `public/` directory.
   
   **XAMPP/WAMP**: Place the project in your `htdocs` folder and access via:
   ```
   http://localhost/animalcare/public/
   ```

5. **Test the installation**:
   ```bash
   php test_db.php
   ```

## Accessing the Website

- **Homepage**: `http://localhost/animalcare/public/`
- **About Us**: `http://localhost/animalcare/public/about`
- **Products**: `http://localhost/animalcare/public/products`
- **Login**: `http://localhost/animalcare/public/login`
- **Register**: `http://localhost/animalcare/public/register`

## Default Demo Account

For testing purposes, you can use:
- **Email**: `test@example.com`
- **Password**: `password123`

Or create your own account via the registration form.

## Technical Details

### Authentication System
Uses [PHP-Auth](https://github.com/delight-im/PHP-Auth) which provides:
- Secure password hashing (bcrypt)
- Session management
- Rate limiting
- Email/password validation

### Database
MySQL database with automatic table creation. The PHP-Auth library creates necessary tables (users, users_confirmations, users_remembered, users_resets, users_throttling) when you first register a user.

### Styling
- Bootstrap 5 for responsive layout
- Font Awesome 6 for icons
- Custom CSS with animal-friendly color scheme
- Modern card-based design with hover effects

### Security Features
- SQL injection prevention (via PDO)
- XSS protection (output escaping)
- CSRF protection (in forms)
- Password strength requirements
- Session security headers

## Development

### Adding New Pages
1. Create a route in `src/routes/`
2. Create a template in `templates/`
3. Update navigation in `templates/layout.php`

### Adding New Features
- Use existing middleware for authentication
- Follow dependency injection pattern
- Keep templates separate from business logic

## Testing

Run the MySQL database test:
```bash
php test_mysql.php
```

This will verify:
- MySQL PDO extension availability
- Database connection
- Authentication system initialization with MySQL

## Troubleshooting

### Database Errors
1. Ensure MySQL PDO extension is enabled in php.ini:
   ```ini
   extension=pdo_mysql
   ```

2. Check if MySQL service is running in XAMPP Control Panel

3. Verify database credentials in `src/dependencies.php`:
   - Host: localhost
   - Database: animalcare
   - Username: root
   - Password: (empty)

4. Create the database if it doesn't exist:
   ```sql
   CREATE DATABASE animalcare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

### Page Not Found (404)
1. Ensure Apache mod_rewrite is enabled
2. Check `.htaccess` file exists in `public/` directory
3. Verify web server is configured to allow .htaccess overrides

### Session Issues
1. Check PHP session configuration
2. Verify session directory is writable
3. Ensure no output before session_start()

## License

This project is open source and available for educational and commercial use.

## Support

For issues or questions, please check the troubleshooting section above or consult the PHP-Auth and Slim framework documentation.