# Task Management System - Backend (Laravel)

## 🚀 Laravel API Backend

This is the backend API for the Task Management System built with Laravel 10.

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- SQLite (or MySQL/PostgreSQL)

## 🔧 Installation

```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database with test users
php artisan db:seed
```

## 🏃 Running the Server

```bash
php artisan serve
```

The API will be available at: http://127.0.0.1:8000

## 📚 API Documentation

See `../API_DOCUMENTATION.md` for complete API reference.

## 🔐 Test Accounts

- Admin: admin@example.com / password
- Manager: manager@example.com / password
- User: user@example.com / password

## 🗄️ Database

Using SQLite by default. Database file: `database/database.sqlite`

To use MySQL/PostgreSQL, update `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## 📊 Available Commands

```bash
# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# List all routes
php artisan route:list

# Run tests
php artisan test

# Fresh migration with seed
php artisan migrate:fresh --seed
```

## 🔒 Security

- All passwords are hashed with bcrypt
- API authentication via Laravel Sanctum
- CORS configured for frontend
- Rate limiting enabled (60 requests/minute)

## 📁 Structure

```
backend/
├── app/
│   ├── Http/Controllers/  # API Controllers
│   ├── Models/            # Eloquent Models
│   ├── Policies/          # Authorization
│   └── Providers/         # Service Providers
├── config/                # Configuration files
├── database/
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── routes/
│   └── api.php           # API routes
└── storage/              # Logs and cache
```

## 🌐 API Endpoints

### Authentication
- POST /api/auth/register
- POST /api/auth/login
- POST /api/auth/logout
- GET /api/auth/me

### Tasks
- GET /api/tasks
- POST /api/tasks
- GET /api/tasks/{id}
- PUT /api/tasks/{id}
- DELETE /api/tasks/{id}

### Users (Admin only)
- GET /api/users
- POST /api/users
- GET /api/users/{id}
- PUT /api/users/{id}
- DELETE /api/users/{id}

### Reports
- GET /api/reports/task-statistics
- GET /api/reports/user-productivity
- GET /api/reports/export-tasks

See full documentation in `../API_DOCUMENTATION.md`

## 🐛 Troubleshooting

See `../TROUBLESHOOTING.md` for common issues and solutions.

## 📝 License

MIT License
