# Quick Setup Instructions

This guide provides step-by-step instructions to get your Laravel application up and running.

## Prerequisites

- PHP >= 8.2
- Composer
- MySQL/PostgreSQL/SQLite
- Git

## Quick Start

### 1. Install Dependencies

```bash
composer install
```

### 2. Environment Setup

Create your `.env` file (if it doesn't exist):

```bash
# On Windows PowerShell
copy .env.example .env

# On Linux/Mac
cp .env.example .env
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Configure Database

Edit `.env` and set your database credentials:

**For SQLite (simplest):**
```env
DB_CONNECTION=sqlite
# Make sure database/database.sqlite exists
```

**For MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Create Database (MySQL users only)

```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE your_database_name;
exit;
```

**For SQLite:**
Make sure the database file exists:
```bash
# On Windows PowerShell
if (!(Test-Path "database\database.sqlite")) { New-Item -ItemType File -Path "database\database.sqlite" }

# On Linux/Mac
touch database/database.sqlite
```

### 6. Run Migrations

```bash
php artisan migrate
```

### 7. Install Laravel Passport

```bash
php artisan passport:install
```

**Important**: Save the client credentials that are displayed!

### 8. Seed Database

```bash
php artisan db:seed
```

This creates:
- Admin role
- User role
- Admin user (admin@example.com / password)

### 9. Start Development Server

```bash
php artisan serve
```

### 10. Access the Application

**Web Admin Panel:**
- URL: http://localhost:8000/login
- Email: admin@example.com
- Password: password

**API Base URL:**
- http://localhost:8000/api/v1

## First Steps After Installation

### 1. Test Web Login

1. Open http://localhost:8000/login
2. Login with admin@example.com / password
3. You should see the admin dashboard

### 2. Test API Authentication

**Get an API Token:**

```bash
curl -X POST http://localhost:8000/api/v1/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@example.com\",\"password\":\"password\"}"
```

**Use the Token:**

```bash
curl -X GET http://localhost:8000/api/v1/products ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 3. Create Your First Product

**Via Web:**
1. Login to admin panel
2. Go to Products menu
3. Click "Add New Product"
4. Fill in the form and save

**Via API:**
```bash
curl -X POST http://localhost:8000/api/v1/products ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE" ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Test Product\",\"description\":\"A test product\",\"price\":99.99,\"stock\":10,\"is_active\":true}"
```

## Common Issues and Solutions

### Issue: "No application encryption key has been specified"

**Solution:**
```bash
php artisan key:generate
```

### Issue: "could not find driver"

**Solution:** Enable the required PHP extension in `php.ini`:
- For MySQL: Uncomment `;extension=pdo_mysql`
- For PostgreSQL: Uncomment `;extension=pdo_pgsql`
- For SQLite: Uncomment `;extension=pdo_sqlite`

Restart your web server after editing php.ini.

### Issue: "Base table or view not found"

**Solution:** Run migrations:
```bash
php artisan migrate
```

### Issue: "Class 'Laravel\Passport\Passport' not found"

**Solution:** Clear config cache and reinstall:
```bash
php artisan config:clear
composer dump-autoload
php artisan passport:install
```

### Issue: "Access denied for user"

**Solution:** Check your database credentials in `.env` file.

### Issue: "SQLSTATE[HY000] [2002] Connection refused"

**Solution:** 
1. Make sure your database server is running
2. Check DB_HOST in .env (use 127.0.0.1 instead of localhost)

### Issue: Permission denied on storage or bootstrap/cache

**Solution:**
```bash
# On Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# On Windows (run as Administrator)
icacls storage /grant Users:F /t
icacls bootstrap\cache /grant Users:F /t
```

## Development Workflow

### Clearing Caches

When you make configuration changes, clear the caches:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Database Reset

To reset the database and reseed:

```bash
php artisan migrate:fresh --seed
```

**Warning:** This will delete all data!

### Creating New Admin Users

Run the seeder again or create manually:

```bash
php artisan tinker

# In tinker console:
$adminRole = App\Domain\Entities\Role::where('name', 'admin')->first();
$user = App\Models\User::create([
    'name' => 'New Admin',
    'email' => 'newadmin@example.com',
    'password' => bcrypt('password'),
    'role_id' => $adminRole->id
]);
exit
```

## Project Structure Overview

```
boiler_plate/
├── app/
│   ├── Domain/              # Business entities and interfaces
│   ├── Application/         # Services and DTOs
│   ├── Infrastructure/      # Repository implementations
│   ├── Http/               # Controllers, Requests, Resources
│   ├── Models/             # Eloquent models
│   └── Providers/          # Service providers
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   └── views/             # Blade templates (AdminLTE)
├── routes/
│   ├── web.php            # Web routes
│   └── api.php            # API routes (v1)
└── public/                # Public assets
```

## Next Steps

1. Read the main [README.md](README.md) for detailed documentation
2. Check [PASSPORT_SETUP.md](PASSPORT_SETUP.md) for API authentication details
3. Explore the code to understand the SOLID architecture
4. Customize the Product module or add your own modules

## Getting Help

- Laravel Documentation: https://laravel.com/docs
- Laravel Passport: https://laravel.com/docs/passport
- AdminLTE Documentation: https://adminlte.io/docs

## What's Next?

Now that your application is set up, you can:

1. **Customize the Product Module**: Add more fields, relationships, etc.
2. **Add New Modules**: Follow the SOLID structure for new features
3. **Customize AdminLTE**: Modify views in `resources/views/`
4. **Add More API Endpoints**: Extend `routes/api.php`
5. **Implement Additional Roles**: Add more roles beyond Admin/User
6. **Add File Uploads**: Implement file storage for products
7. **Add API Documentation**: Use tools like Swagger/OpenAPI
8. **Write Tests**: Add feature and unit tests

Happy coding! 🚀

