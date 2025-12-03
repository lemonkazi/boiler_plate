# Laravel Boilerplate with AdminLTE & Passport

A comprehensive Laravel boilerplate featuring AdminLTE for the admin panel, Laravel Passport for API authentication, and a clean architecture following SOLID principles.

## Features

- **AdminLTE Integration**: Modern and responsive admin panel UI
- **Laravel Passport**: Secure API authentication with OAuth2
- **SOLID Principles**: Clean architecture with proper separation of concerns
- **API Versioning**: RESTful API with version control (`/api/v1/*`)
- **Role-Based Access Control**: Admin and User roles with middleware protection
- **Product Module**: Complete CRUD example for both Web and API
- **Form Request Validations**: Dedicated validation classes for clean controllers
- **API Resources**: Consistent and standardized API responses
- **Repository Pattern**: Interface-based data layer with Eloquent implementation
- **Service Layer**: Business logic separation from controllers
- **DTOs**: Data Transfer Objects for type-safe data handling

## Architecture

The project follows SOLID principles with a clean folder structure:

```
app/
├── Domain/                    # Domain Layer (Entities, Interfaces)
│   ├── Entities/             # Domain Models (Product, Role)
│   └── Repositories/         # Repository Interfaces
├── Application/              # Application Layer (Business Logic)
│   ├── Services/            # Service Classes (ProductService, AuthService)
│   └── DTOs/                # Data Transfer Objects
├── Infrastructure/           # Infrastructure Layer (Implementations)
│   └── Repositories/        # Repository Implementations
├── Http/
│   ├── Controllers/
│   │   ├── API/V1/          # API Controllers (Versioned)
│   │   └── Web/             # Web Controllers (AdminLTE)
│   ├── Requests/
│   │   ├── API/V1/          # API Form Requests
│   │   └── Web/             # Web Form Requests
│   ├── Resources/V1/        # API Resources
│   └── Middleware/          # Custom Middleware (AdminMiddleware)
└── Models/                  # Eloquent Models (User)
```

## SOLID Principles Implementation

### Single Responsibility Principle (SRP)
- Each class has one responsibility
- Controllers only handle HTTP requests/responses
- Services contain business logic
- Repositories handle data persistence
- DTOs transfer data between layers

### Open/Closed Principle (OCP)
- Services are open for extension but closed for modification
- New features can be added without modifying existing code

### Liskov Substitution Principle (LSP)
- Repository implementations can be substituted without affecting functionality
- Interface-based programming ensures compatibility

### Interface Segregation Principle (ISP)
- Repository interfaces contain only necessary methods
- Clients don't depend on interfaces they don't use

### Dependency Inversion Principle (DIP)
- High-level modules depend on abstractions (interfaces)
- Controllers depend on Services, Services depend on Repository interfaces
- Concrete implementations are injected through Laravel's service container

## Requirements

- PHP >= 8.2
- Composer
- MySQL/PostgreSQL/SQLite
- Node.js & NPM (optional, for asset compilation)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd boiler_plate
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Update your database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Install Laravel Passport

Run the Passport installation command:

```bash
php artisan passport:install
```

**Important**: Save the generated client credentials securely. You'll need them for API authentication.

Alternatively, you can use personal access tokens (recommended for this boilerplate):

```bash
php artisan passport:keys
```

### 5. Run Migrations

Create database tables:

```bash
php artisan migrate
```

### 6. Seed Database

Seed roles and create an admin user:

```bash
php artisan db:seed
```

This will create:
- **Admin Role**: Full access to admin panel and API
- **User Role**: Limited access (can be customized)
- **Admin User**: 
  - Email: `admin@example.com`
  - Password: `password`

### 7. Storage Link (Optional)

If you plan to upload files:

```bash
php artisan storage:link
```

### 8. Start Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Usage

### Web Admin Panel

1. Navigate to `http://localhost:8000/login`
2. Login with admin credentials:
   - Email: `admin@example.com`
   - Password: `password`
3. Access the dashboard and manage products

### API Endpoints

#### Authentication

**Register User**
```http
POST /api/v1/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Login**
```http
POST /api/v1/login
Content-Type: application/json

{
    "email": "admin@example.com",
    "password": "password"
}
```

Response:
```json
{
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@example.com",
        "role": {
            "id": 1,
            "name": "admin"
        }
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

**Logout**
```http
POST /api/v1/logout
Authorization: Bearer {token}
```

**Get Current User**
```http
GET /api/v1/me
Authorization: Bearer {token}
```

#### Products API

**List Products**
```http
GET /api/v1/products?per_page=15
Authorization: Bearer {token}
```

**Get Single Product**
```http
GET /api/v1/products/{id}
Authorization: Bearer {token}
```

**Create Product (Admin Only)**
```http
POST /api/v1/products
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Product Name",
    "description": "Product description",
    "price": 99.99,
    "stock": 100,
    "is_active": true
}
```

**Update Product (Admin Only)**
```http
PUT /api/v1/products/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Updated Product Name",
    "price": 89.99,
    "stock": 150
}
```

**Delete Product (Admin Only)**
```http
DELETE /api/v1/products/{id}
Authorization: Bearer {token}
```

## Testing with Postman

1. Create a new request collection
2. Login to get an access token
3. Set the token in the Authorization header for subsequent requests:
   - Type: Bearer Token
   - Token: {your_access_token}

## Customization

### Adding New Modules

1. **Create Entity** in `app/Domain/Entities/`
2. **Create Repository Interface** in `app/Domain/Repositories/`
3. **Create Repository Implementation** in `app/Infrastructure/Repositories/`
4. **Bind Interface to Implementation** in `app/Providers/RepositoryServiceProvider.php`
5. **Create DTO** in `app/Application/DTOs/`
6. **Create Service** in `app/Application/Services/`
7. **Create Form Requests** in `app/Http/Requests/API/V1/` and `app/Http/Requests/Web/`
8. **Create Resources** in `app/Http/Resources/V1/`
9. **Create Controllers** in `app/Http/Controllers/API/V1/` and `app/Http/Controllers/Web/`
10. **Add Routes** in `routes/api.php` and `routes/web.php`
11. **Create Views** in `resources/views/admin/{module}/`

### Adding New Roles

1. Add role constants to `app/Domain/Entities/Role.php`
2. Update the seeder `database/seeders/RoleSeeder.php`
3. Add role checking methods to `app/Models/User.php` if needed
4. Create role-specific middleware if required

## Security

- **Password Hashing**: All passwords are hashed using Laravel's bcrypt
- **API Authentication**: Secured with Laravel Passport OAuth2
- **CSRF Protection**: Enabled for all web routes
- **Role-Based Access**: Middleware protection for admin routes
- **Form Request Validation**: Input validation at the request level
- **Authorization**: Form requests handle authorization logic

## Passport Configuration

### Token Lifetimes

You can customize token lifetimes in `app/Providers/AppServiceProvider.php`:

```php
use Laravel\Passport\Passport;

public function boot(): void
{
    Passport::tokensExpireIn(now()->addDays(15));
    Passport::refreshTokensExpireIn(now()->addDays(30));
    Passport::personalAccessTokensExpireIn(now()->addMonths(6));
}
```

### API Scopes

To add API scopes, update `app/Providers/AppServiceProvider.php`:

```php
Passport::tokensCan([
    'products-read' => 'Read products',
    'products-write' => 'Create and update products',
]);
```

## Troubleshooting

### Passport Installation Issues

If you encounter issues with Passport:

```bash
# Clear config cache
php artisan config:clear

# Regenerate Passport keys
php artisan passport:keys --force

# Reinstall Passport
php artisan passport:install --force
```

### Database Connection Issues

Verify your `.env` database credentials and ensure the database exists:

```bash
# For MySQL
mysql -u root -p
CREATE DATABASE your_database;
```

### Permission Issues

If you encounter permission errors:

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## Development

### Running Tests

```bash
php artisan test
```

### Code Style

This project follows PSR-12 coding standards. Use Laravel Pint:

```bash
./vendor/bin/pint
```

## Production Deployment

### Optimization Commands

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Environment Variables

Ensure these are set in production `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Credits

- **Laravel**: https://laravel.com
- **AdminLTE**: https://adminlte.io
- **Laravel Passport**: https://laravel.com/docs/passport

## Support

For issues and questions, please open an issue on the repository.
