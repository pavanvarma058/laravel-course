# Laravel Course

My practice project for learning Laravel 13. Each commit covers one lesson, so the git history doubles as a log of what I've learned.

## What I've learned so far

| Lesson | What it covers | Where to look |
| --- | --- | --- |
| Passing data to views | Sending data from a route to a Blade view, reading query-string input with `request()` | `routes/web.php`, `resources/views/welcome.blade.php` |
| Blade directives | Looping with `@forelse` / `@empty` | `resources/views/about.blade.php` |
| Blade components | A shared layout with `@props` and `{{ $slot }}`, and a reusable card that merges attributes | `resources/views/components/` |
| Forms | Handling a `POST` form, protecting it with `@csrf`, storing data in the session (since replaced by the database), redirecting | `resources/views/ideas/create.blade.php`, `app/Http/Controllers/IdeaController.php` |
| Database and migrations | Creating the `ideas` table, then adding a `state` column with a default value in a second migration | `database/migrations/` |
| Eloquent | Reading, creating, updating and deleting records with a model | `app/Models/Idea.php`, `app/Http/Controllers/IdeaController.php` |
| HTTP requests and REST | RESTful routes, route model binding, sending `PATCH` and `DELETE` from forms with `@method` | `routes/web.php`, `resources/views/ideas/` |
| Controllers | Moving route logic out of closures and into a controller with the seven RESTful actions | `app/Http/Controllers/IdeaController.php`, `routes/web.php` |
| Request validation | Validating input with rules, showing messages with `@error` in a reusable component | `resources/views/components/forms/error.blade.php`, `resources/views/ideas/` |
| Form request classes | Moving validation rules into their own class, shared by the store and update actions | `app/Http/Requests/IdeaRequest.php` |

## Pages

| Route | Description |
| --- | --- |
| `GET /` | Greeting page. Try `/?person=Jane` to change the name. |
| `GET /about` | Shows a list of tasks. |
| `GET /contact` | Contact page (form coming later). |
| `GET /ideas` | Lists the saved ideas. |
| `GET /ideas/create` | Form to add a new idea. |
| `POST /ideas` | Saves a new idea to the database. |
| `GET /ideas/{idea}` | Shows a single idea. |
| `GET /ideas/{idea}/edit` | Form to edit or delete an idea. |
| `PATCH /ideas/{idea}` | Updates an idea's description. |
| `DELETE /ideas/{idea}` | Deletes an idea. |

Ideas are stored in the `ideas` database table. Each one has a `description` and a `state`, which starts as `pending`. The description is required and must be at least 10 characters long.

## Tech stack

- PHP 8.3+
- Laravel 13
- SQLite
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
