# Task Management System

A Laravel-based web application for managing tasks with authentication, CRUD operations, search/filter, and REST API.

## Features

- User authentication (register, login, logout)
- Dashboard with task statistics (total, completed, pending)
- Full CRUD operations on tasks
- Search by title, filter by priority and status
- Pagination
- REST API for task management
- Dark mode toggle
- Profile update
- Clean UI with Tailwind CSS

## Requirements

- PHP ^8.2
- Composer
- Node.js & NPM
- SQLite (default) or MySQL

## Installation

```bash
# Clone the repository
git clone <repo-url>
cd task-management-system

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Build frontend
npm run build

# Copy environment file
cp .env.example .env

# Configure database in .env (SQLite is default)
# For MySQL, update DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database with test data (optional)
php artisan db:seed
```

## Running

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000` in your browser.

**Test credentials** (after seeding):
- Email: `test@example.com`
- Password: `password`

## API Endpoints

All API routes require `Authorization: Bearer <token>` header (Sanctum).

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/tasks` | List tasks (with search, priority, status params) |
| POST | `/api/tasks` | Create task |
| GET | `/api/tasks/{id}` | Show task |
| PUT | `/api/tasks/{id}` | Update task |
| DELETE | `/api/tasks/{id}` | Delete task |
| PATCH | `/api/tasks/{id}/toggle-status` | Toggle task status |

## Tech Stack

- Laravel 11
- Blade + Tailwind CSS
- SQLite / MySQL
- Laravel Breeze (authentication)
- Laravel Sanctum (API tokens)