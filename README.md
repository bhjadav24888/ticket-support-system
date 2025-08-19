# Mini Ticket Support System

A simple ticket support system with user authentication and role-based access control.

## Features

- User authentication (login/logout)
- Admin and user roles
- Ticket creation and management
- Ticket replies
- Admin can close tickets
- Secure session management
- CSRF protection
- Input validation and sanitization
- Basic logging

## Installation

1. Clone the repository or download the source code
2. Import the database schema from `migrations/ticket_system.sql`
3. Configure database settings in `app/config.php`
 (change define('DB_HOST', 'localhost:3307') to define('DB_HOST', 'localhost') or replace with your port number);
4. Point your web server to the `public` directory(ex. http://localhost/ticket-system/public/)

## Default Credentials

**Admin:**
- Email: admin@example.com
- Password: admin123

**Regular User:**
- Email: user@example.com
- Password: user123

## Requirements

- PHP 8.x or higher
- MySQL 8.x or higher
- PDO extension for PHP
- mod_rewrite enabled for Apache (or equivalent for other servers)

## Security Notes

- Always change the default credentials in production
- Set a strong secret key in `app/config.php`
- Ensure the `logs` directory is not publicly accessible
- Consider using HTTPS in production

## License
MIT License