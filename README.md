# ZETSE

**Live demo:** https://zetse-production.up.railway.app

A task manager built with Laravel. Register an account, keep your own task list, mark things done and see what is still pending, all from one dashboard.

Every account has its own private list: each task is tied to the user who created it, and every task query is scoped to the logged-in user.

## Features

**Accounts**

- Register, log in and log out (Laravel Breeze, restyled with Bootstrap)
- Settings page: update your name and email, change your password, delete your account

**Tasks**

- Add a task with a title and an optional description
- View, edit and delete your tasks
- Mark a task as done in one click; completed tasks are locked from editing
- Every task lookup is scoped to the logged-in user, so opening another user's task by URL returns 404

**Dashboard**

- Total, completed and pending task counts
- Completion progress for your list
- The five most recent tasks, with a link to the full list

**Finding tasks**

- Filter by All, Pending or Completed
- Sort by newest or oldest first
- Search by title as you type, with no button to press
- Filter, sort and search work together, so you can search inside Completed only

**Notifications**

- A bell in the header with a badge showing how many tasks are still open and older than 24 hours
- The dropdown lists those tasks and links straight to each one, and the bell shakes when there are any

## Tech stack

| Layer | Technology |
| --- | --- |
| Framework | Laravel 12 |
| Language | PHP 8.2+ |
| Database | MySQL |
| Views | Blade templates |
| Authentication | Laravel Breeze |
| UI | Bootstrap 5.3 and Bootstrap Icons (CDN) |
| Font | Inter (Google Fonts) |

## Screenshots

_Screenshots will be added here._

<!--
Put the PNGs in a screenshots/ folder in the repo, then delete these comment marks.

| Dashboard | My Tasks |
| --- | --- |
| ![Dashboard](screenshots/dashboard.png) | ![My Tasks](screenshots/my-tasks.png) |

| Add task | Settings |
| --- | --- |
| ![Add task](screenshots/add-task.png) | ![Settings](screenshots/settings.png) |
-->

## Getting started

Requirements: PHP 8.2+, Composer and MySQL. Node and npm are only needed if you change the Breeze assets; the interface loads Bootstrap from a CDN.

```bash
# 1. clone the repository
git clone https://github.com/ibrahimhany7/ZETSE.git
cd ZETSE

# 2. install PHP dependencies
composer install

# 3. create your environment file
cp .env.example .env
php artisan key:generate

# 4. set your database name, user and password in .env, then create the tables
php artisan migrate

# 5. start the app
php artisan serve
```

Open http://127.0.0.1:8000, register an account and you land on your dashboard.

## How it works

**Data model.** The `tasks` table holds `id`, `user_id`, `title`, `description`, `is_done` (boolean, default false) and timestamps. `User` has many `Task`, and each task belongs to one user.

**Owner scoping.** The controller never loads a task by its ID alone. It loads it through the logged-in user's relationship:

```php
$task = auth()->user()->tasks()->findOrFail($id);
```

A task that belongs to someone else is never loaded, so Laravel returns a 404 instead of showing or editing it.

**Filters, sorting and search.** These arrive as query parameters, for example `?status=completed&sort=asc&search=report`, and are applied to one query with `->when()`:

```php
$tasks = auth()->user()->tasks()
    ->when($status == 'pending', fn ($q) => $q->where('is_done', 0))
    ->when($status == 'completed', fn ($q) => $q->where('is_done', 1))
    ->when($search, fn ($q) => $q->where('title', 'like', '%'.$search.'%'))
    ->orderBy('created_at', $sort == 'asc' ? 'asc' : 'desc')
    ->get();
```

**Overdue bell.** The header counts your open tasks created more than a day ago:

```php
$lateTasks = auth()->user()->tasks()
    ->where('is_done', false)
    ->where('created_at', '<', now()->subDay())
    ->get();
```

## Routes

| Method | URI | Name | Action |
| --- | --- | --- | --- |
| GET | `/` | `tasks.index` | Dashboard |
| GET | `/viewall` | `tasks.viewall` | All tasks with filter, sort and search |
| GET | `/add` | `tasks.create` | Add task form |
| POST | `/store` | `tasks.store` | Save a new task |
| POST | `/tasks/{id}/done` | | Mark a task as done |
| GET | `/view/{id}` | `tasks.view` | Show one task |
| GET | `/edit/{id}` | `tasks.edit` | Edit task form |
| PUT | `/update/{id}` | `tasks.update` | Save task changes |
| DELETE | `/delete/{id}` | `tasks.delete` | Delete a task |
| GET | `/profile` | `profile.edit` | Settings page |
| PATCH | `/profile` | `profile.update` | Save profile changes |
| DELETE | `/profile` | `profile.destroy` | Delete the account |

All of these sit behind the `auth` middleware. Login, registration and password reset routes are in `routes/auth.php`.

## Project structure

```
app/Http/Controllers/TaskController.php    tasks: list, create, show, edit, update, delete, done
app/Http/Controllers/ProfileController.php profile and account settings
app/Http/Controllers/Auth/                 Breeze authentication controllers
app/Models/Task.php                        task model, belongs to a user
app/Models/User.php                        user model, has many tasks
resources/views/                           dashboard, task list, add/edit/show, settings, auth screens
resources/views/layout/                    shared layout, sidebar and notification bell
routes/web.php                             application routes
routes/auth.php                            authentication routes
database/migrations/                       users and tasks tables
```


## Author

**Ibrahiem Hany**, junior PHP and Laravel developer, Tanta, Egypt

- GitHub: [github.com/ibrahimhany7](https://github.com/ibrahimhany7)
- LinkedIn: [linkedin.com/in/ibrahiem-hany](https://linkedin.com/in/ibrahiem-hany)
