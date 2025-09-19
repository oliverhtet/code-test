# Vending Machine System

A PHP-based vending machine web application with MVC architecture, user authentication, product management, and RESTful API.

## Features

- User authentication with session management and role-based access (Admin/User)
- Product CRUD operations (Admin only for create/edit/delete)
- Purchase functionality with transaction logging
- RESTful API with JWT authentication
- Client-side and server-side validation
- Unit tests with PHPUnit

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer

## Installation

1. Clone or download the project files.

2. Install dependencies:
   ```
   composer install
   ```

3. Set up the database:
   - Create a MySQL database named `vending_machine`.
   - Run the SQL script in `database_setup.sql` to create tables and insert sample data.

4. Configure environment variables:
   - Copy `.env` and update the values:
     ```
     DB_HOST=localhost
     DB_NAME=vending_machine
     DB_USER=your_db_user
     DB_PASS=your_db_password
     JWT_SECRET=your_secure_jwt_secret
     ```

## Running the Application

1. Start a PHP development server:
   ```
   php -S localhost:8000 -t .
   ```

2. Open your browser and go to `http://localhost:8000`.

3. Login with sample credentials:
   - Admin: username `admin`, password `password`
   - User: username `user`, password `password`

## API Usage

### Authentication
- POST `/api/auth.php`
  - Body: `{"username": "admin", "password": "password"}`
  - Returns: `{"token": "jwt_token"}`

### Products
- GET `/api/index.php/products` (requires JWT token in Authorization header)
- POST `/api/index.php/products` (requires JWT token, body: `{"name": "Product", "price": 1.99, "quantity": 10}`)

## Testing

Run unit tests:
```
composer test
```

## File Structure

- `index.php`: Entry point
- `config/database.php`: Database connection
- `models/`: Data models
- `controllers/`: Business logic
- `views/`: HTML templates
- `routes/web.php`: Routing
- `helpers/Auth.php`: Authentication helpers
- `middlewares/AuthMiddleware.php`: Access control
- `api/`: REST API endpoints
- `tests/`: Unit tests

## Deployment

Deploy to a web server with PHP and MySQL support. Ensure the document root points to the project directory and `index.php` handles requests.
