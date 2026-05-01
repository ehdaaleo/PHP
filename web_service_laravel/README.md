# Laravel Posts API

Laravel implementation of the `API_Lab_2.pdf` REST API.

## Setup

Update `.env` with your MySQL password:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_service_laravel
DB_USERNAME=root
DB_PASSWORD=root
```

Create the database:

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS web_service_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

Run migrations and seed the demo user:

```bash
php artisan migrate:fresh --seed
```

Start Laravel:

```bash
php artisan serve
```

## Demo User

- Email: `demo@example.com`
- Password: `password123`

## Endpoints

```text
POST   /api/login
GET    /api/posts
GET    /api/posts/{id}
POST   /api/posts
PUT    /api/posts/{id}
DELETE /api/posts/{id}
```

Protected routes require:

```text
Authorization: Bearer YOUR_TOKEN
```

Example login:

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"demo@example.com","password":"password123"}'
```

Example create:

```bash
curl -X POST http://127.0.0.1:8000/api/posts \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"title":"First post","content":"Created using Laravel."}'
```

Responses use this structure:

```json
{
  "success": true,
  "data": {},
  "message": "Post created successfully."
}
```
