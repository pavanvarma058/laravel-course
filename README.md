# Laravel Course

My practice project for learning Laravel 13. Each commit covers one lesson, so the git history doubles as a log of what I've learned.

## What I've learned so far

| Lesson | What it covers | Where to look |
| --- | --- | --- |
| Passing data to views | Sending data from a route to a Blade view, reading query-string input with `request()` | `routes/web.php`, `resources/views/welcome.blade.php` |
| Blade directives | Looping with `@forelse` / `@empty` | `resources/views/about.blade.php` |
| Blade components | A shared layout with `@props` and `{{ $slot }}`, and a reusable card that merges attributes | `resources/views/components/` |
| Forms | Handling a `POST` form, protecting it with `@csrf`, storing data in the session, redirecting | `resources/views/ideas/index.blade.php`, `routes/web.php` |

## Pages

| Route | Description |
| --- | --- |
| `GET /` | Greeting page. Try `/?person=Jane` to change the name. |
| `GET /about` | Shows a list of tasks. |
| `GET /contact` | Contact page (form coming later). |
| `GET /ideas` | Form to save ideas, plus a list of the saved ones. |
| `POST /ideas` | Saves a new idea to the session. |
| `GET /delete-idea` | Clears all saved ideas. |

Ideas live in the session, not the database, so they disappear when the session ends.

## Tech stack

- PHP 8.3+
- Laravel 13
- Blade templates
- Tailwind CSS 4 (from the browser CDN in the layout)
- Vite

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

## Running tests

```bash
php artisan test
```

## Resources

- [Laravel documentation](https://laravel.com/docs)
- [Laracasts](https://laracasts.com)
