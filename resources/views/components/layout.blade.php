@props([
    'title' => 'Laracasts'
])

<!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }}</title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style>
            nav > a{
                color: white;
            }

            .max-w-400 {
                max-width: 400px;
                margin: auto;
            }

            .card {
                background: #e3e3e3;
                padding: 1rem;
                text-align: center;
            }
        </style>
    </head>
    <body class="bg-gray-700 p-6 max-w-xl mx-auto text-white">
        <nav>
            <a href="/">Home</a>
            <a href="/about">About Us</a>
            <a href="/contact">Contact</a>
            <a href="/ideas">Ideas</a>
        </nav>
        <main>
            {{ $slot }}
        </main>
    </body>
</html>
