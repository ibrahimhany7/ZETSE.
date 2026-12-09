
# ZETSE

A clean, dark-themed task manager built with Laravel. Create tasks, track what is done and what is still pending, and keep your day organised in one place.

> **Status:** actively in development. Authentication and task management are working; more features are on the way.

---

## Features

- Secure login and registration (Laravel Breeze)
- Create, edit and delete tasks
- Mark tasks as done with one click
- Dashboard with total, completed and pending counts
- Custom dark UI built with Blade and plain CSS (no CSS framework build required)

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel (PHP 8.2+) |
| Database | MySQL |
| Views | Blade templates |
| Auth | Laravel Breeze |
| Styling | Custom CSS |

## Getting started

Requirements: PHP 8.2+, Composer, Node.js and MySQL.

bash
# 1. clone
git clone https://github.com/ibrahimhany7/ZETSE.git
cd ZETSE

# 2. install dependencies
composer install
npm install

# 3. environment
cp .env.example .env
php artisan key:generate

# 4. set your database credentials in .env, then:
php artisan migrate

# 5. build assets and run
npm run dev
php artisan serve


The app runs at `http://127.0.0.1:8000`.

## Project structure


app/Http/Controllers/    TaskController, auth controllers
resources/views/         Blade views (auth, tasks, layouts)
routes/web.php           Application routes
routes/auth.php          Authentication routes
database/migrations/     Users and tasks tables


## Screenshots

_Login and dashboard screenshots will be added here._

## Roadmap

- [x] Authentication
- [x] Tasks CRUD
- [x] Dashboard counters
- [ ] Due dates and reminders
- [ ] Categories and filters
- [ ] Search

## Author

**Ibrahiem Hany** — [github.com/ibrahimhany7](https://github.com/ibrahimhany7)