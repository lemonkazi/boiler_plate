# Laravel Passport Setup Guide

This guide will help you set up Laravel Passport for API authentication.

## Installation Steps

### 1. Install Composer Dependencies

The Passport dependency is already added to `composer.json`. Install it:

```bash
composer install
```

### 2. Run Migrations

Make sure your database is configured in `.env`, then run:

```bash
php artisan migrate
```

This will create the necessary OAuth2 tables.

### 3. Install Passport

Run the Passport installation command:

```bash
php artisan passport:install
```

This command will:
- Create encryption keys needed to generate secure access tokens
- Create "personal access" and "password grant" clients

**Important**: Save the generated client credentials. You'll see output like:

```
Personal access client created successfully.
Client ID: 1
Client secret: xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx

Password grant client created successfully.
Client ID: 2
Client secret: xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

### 4. Alternative: Generate Keys Only

If you only need personal access tokens (recommended for this boilerplate):

```bash
php artisan passport:keys
```

This generates the encryption keys without creating OAuth clients.

## Configuration

### Token Lifetimes

Token lifetimes are configured in `app/Providers/AppServiceProvider.php`:

- **Access Tokens**: Expire in 15 days
- **Refresh Tokens**: Expire in 30 days
- **Personal Access Tokens**: Expire in 6 months

You can modify these in the `boot()` method:

```php
Passport::tokensExpireIn(now()->addDays(15));
Passport::refreshTokensExpireIn(now()->addDays(30));
Passport::personalAccessTokensExpireIn(now()->addMonths(6));
```

### Guards

The API guard is configured in `config/auth.php`:

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'api' => [
        'driver' => 'passport',
        'provider' => 'users',
    ],
],
```

## Usage

### Getting an Access Token

#### Option 1: Login API (Recommended)

Use the login endpoint to get a token:

```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

Response:
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@example.com"
  },
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

#### Option 2: Register API

Create a new user and get a token:

```bash
curl -X POST http://localhost:8000/api/v1/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Using the Token

Include the token in the Authorization header:

```bash
curl -X GET http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer {your_token_here}"
```

### Revoking Tokens

To logout and revoke the current token:

```bash
curl -X POST http://localhost:8000/api/v1/logout \
  -H "Authorization: Bearer {your_token_here}"
```

## Testing with Postman

### 1. Create a Collection

1. Open Postman
2. Create a new collection named "Laravel API"
3. Add the base URL as a collection variable: `http://localhost:8000`

### 2. Login and Get Token

Create a POST request:
- URL: `{{base_url}}/api/v1/login`
- Method: POST
- Body (raw JSON):
```json
{
  "email": "admin@example.com",
  "password": "password"
}
```

Add a test script to save the token:
```javascript
if (pm.response.code === 200) {
    var jsonData = pm.response.json();
    pm.collectionVariables.set("token", jsonData.token);
}
```

### 3. Configure Authorization

For subsequent requests:
1. Go to the Authorization tab
2. Select "Bearer Token"
3. Token: `{{token}}`

Or set it at the collection level to apply to all requests.

### 4. Test Protected Endpoints

Create requests for:
- GET `{{base_url}}/api/v1/me` - Get current user
- GET `{{base_url}}/api/v1/products` - List products
- POST `{{base_url}}/api/v1/products` - Create product (admin only)
- PUT `{{base_url}}/api/v1/products/1` - Update product (admin only)
- DELETE `{{base_url}}/api/v1/products/1` - Delete product (admin only)

## Troubleshooting

### Issue: "Unauthenticated" Error

**Solution**: Ensure the token is included in the Authorization header:
```
Authorization: Bearer {token}
```

### Issue: Passport Keys Not Found

**Solution**: Generate the encryption keys:
```bash
php artisan passport:keys
```

### Issue: Token Has Expired

**Solution**: Login again to get a new token. Consider increasing token lifetime in AppServiceProvider.

### Issue: CSRF Token Mismatch (Web Routes Only)

**Solution**: For API routes, CSRF is disabled. For web routes, ensure you're including the CSRF token.

### Issue: Client Credentials Not Found

**Solution**: Reinstall Passport:
```bash
php artisan passport:install --force
```

### Issue: Database Connection Error

**Solution**: Verify database configuration in `.env` and ensure migrations are run:
```bash
php artisan migrate
```

## Security Best Practices

1. **HTTPS in Production**: Always use HTTPS in production to protect tokens
2. **Token Storage**: Store tokens securely (e.g., HTTP-only cookies for web apps)
3. **Token Expiration**: Use appropriate token lifetimes
4. **Refresh Tokens**: Implement refresh token logic for better security
5. **Scopes**: Consider implementing Passport scopes for fine-grained permissions
6. **Rate Limiting**: Implement rate limiting on authentication endpoints

## Advanced Configuration

### Custom Token Lifetimes per User

You can customize token lifetimes when creating tokens:

```php
$token = $user->createToken('Token Name', ['*'], now()->addHour());
```

### Adding API Scopes

Define scopes in `AppServiceProvider`:

```php
Passport::tokensCan([
    'products-read' => 'Read products',
    'products-write' => 'Create and update products',
    'products-delete' => 'Delete products',
]);

Passport::setDefaultScope([
    'products-read',
]);
```

Use scopes in routes:

```php
Route::middleware(['auth:api', 'scope:products-write'])
    ->post('/products', [ProductController::class, 'store']);
```

### Personal Access Tokens

For simple token-based authentication (current implementation):

```php
$token = $user->createToken('API Token')->accessToken;
```

### Password Grant Client

For more advanced OAuth2 flows, use the password grant client credentials from `passport:install`.

## Additional Resources

- [Laravel Passport Documentation](https://laravel.com/docs/passport)
- [OAuth 2.0 Specification](https://oauth.net/2/)
- [JWT.io](https://jwt.io/) - Debug JWT tokens

