# Laravel Course

My practice project for learning Laravel 13. Each commit covers one lesson, so the git history doubles as a log of what I've learned.

## What I've learned so far

| Lesson | What it covers | Where to look |
| --- | --- | --- |
| Passing data to views | Sending data from a route to a Blade view, reading request input with `request()` | `app/Http/Controllers/IdeaController.php`, `resources/views/ideas/index.blade.php` |
| Blade directives | Conditions and loops with `@if` and `@foreach` (and `@forelse` / `@empty`, now only in the git history) | `resources/views/ideas/index.blade.php` |
| Blade components | A shared layout with `@props` and `{{ $slot }}`, reusable cards that merge attributes, a navbar and a theme toggle | `resources/views/components/` |
| Forms | Handling a `POST` form, protecting it with `@csrf`, storing data in the session (since replaced by the database), redirecting | `resources/views/ideas/create.blade.php`, `app/Http/Controllers/IdeaController.php` |
| Database and migrations | Creating the `ideas` table, then adding a `state` column with a default value in a second migration | `database/migrations/` |
| Eloquent | Reading, creating, updating and deleting records with a model | `app/Models/Idea.php`, `app/Http/Controllers/IdeaController.php` |
| HTTP requests and REST | RESTful routes, route model binding, sending `PATCH` and `DELETE` from forms with `@method` | `routes/web.php`, `resources/views/ideas/` |
| Controllers | Moving route logic out of closures and into a controller with the seven RESTful actions | `app/Http/Controllers/IdeaController.php`, `routes/web.php` |
| Request validation | Validating input with rules, showing messages with `@error` in a reusable component | `resources/views/components/forms/error.blade.php`, `resources/views/ideas/` |
| Form request classes | Moving validation rules into their own class, shared by the store and update actions | `app/Http/Requests/IdeaRequest.php` |
| Styling with daisyUI | Ready-made components and themes, plus a light/dark toggle that remembers your choice in `localStorage` | `resources/views/components/theme-toggle.blade.php`, `resources/css/app.css` |
| Authentication | Registering, logging in and logging out, the `auth` and `guest` middleware, `@auth` / `@guest` in Blade | `app/Http/Controllers/Auth/`, `resources/views/auth/`, `routes/web.php` |
| Eloquent relationships | A user has many ideas and an idea belongs to a user, linked by a foreign key | `app/Models/User.php`, `app/Models/Idea.php` |
| Authorization with gates | A `role` column, a `view-admin` gate, `Gate::authorize()` and `@can` in Blade | `app/Providers/AppServiceProvider.php`, `routes/web.php` |
| Authorization with policies | Letting only the owner view, edit or delete an idea, checked with `Gate::authorize()` | `app/Policies/IdeaPolicy.php`, `app/Http/Controllers/IdeaController.php` |
| Frontend assets with Vite | Installing Tailwind CSS and daisyUI with npm and loading them with `@vite` instead of a CDN | `vite.config.js`, `resources/css/app.css`, `resources/views/components/layout.blade.php` |
| Notifications | Emailing a user when they publish an idea, and viewing the email locally in Mailpit | `app/Notifications/IdeaPublished.php`, `app/Http/Controllers/IdeaController.php` |
| Queues | Sending the email in the background with `ShouldQueue`, writing a job class, running a queue worker | `app/Notifications/IdeaPublished.php`, `app/Jobs/UpdateIdeaStatistics.php` |

## Pages

| Route | Description | Access |
| --- | --- | --- |
| `GET /` | Home page, with links to create and view ideas. | Everyone |
| `GET /about` | Short description of the app. | Everyone |
| `GET /contact` | Contact form (sending messages isn't built yet). | Everyone |
| `GET /register` | Form to create an account. | Guests |
| `POST /register` | Creates the account and logs you in. | Guests |
| `GET /login` | Login form. | Guests |
| `POST /login` | Logs you in. | Guests |
| `DELETE /logout` | Logs you out. | Logged in |
| `GET /ideas` | Lists your own ideas. | Logged in |
| `GET /ideas/create` | Form to add a new idea. | Logged in |
| `POST /ideas` | Saves a new idea to your account and emails you about it. | Logged in |
| `GET /ideas/{idea}` | Shows a single idea. | Owner only |
| `GET /ideas/{idea}/edit` | Form to edit or delete an idea. | Owner only |
| `PATCH /ideas/{idea}` | Updates an idea's description. | Owner only |
| `DELETE /ideas/{idea}` | Deletes an idea. | Owner only |
| `GET /admin` | Placeholder admin page. Members get a 404, guests a 403. | Admins |

Ideas are stored in the `ideas` database table. Each one belongs to a user, and has a `description` and a `state`, which starts as `pending`. The description is required and must be at least 10 characters long.

Opening someone else's idea gives a 403 error. Guests are sent to the login page.

## Making an admin

New users get the `member` role. To make one an admin, open `php artisan tinker` and run this with their email:

```php
App\Models\User::where('email', 'you@example.com')->update(['role' => 'admin']);
```

## Tech stack

- PHP 8.3+
- Laravel 13
- SQLite
- Blade templates
- Tailwind CSS 4 and daisyUI 5 (`light` and `sunset` themes)
- Vite
- Mailpit (optional, for viewing emails locally)

## Getting started

```bash
git clone <repo-url> laravel-course
cd laravel-course

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan migrate

composer run dev
```

Then open the app at the URL that `composer run dev` prints (usually http://localhost:8000).

`composer run dev` starts the PHP server, the queue worker, the logs and Vite together. If you use `php artisan serve` instead, you also need to run these yourself:

```bash
npm run dev              # or `npm run build` after each CSS change
php artisan queue:work   # sends the queued emails
```

## Viewing emails

By default, emails are written to `storage/logs/laravel.log`. To see them in [Mailpit](https://mailpit.axllent.org) instead, start Mailpit and change these lines in `.env`:

```ini
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
```

Restart `composer run dev`, create an idea, then open http://localhost:8025.

## Running tests

```bash
php artisan test
```

## Resources

- [Laravel documentation](https://laravel.com/docs)
- [Laracasts](https://laracasts.com)
