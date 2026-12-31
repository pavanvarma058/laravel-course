@props([
    'title' => 'Laracasts'
])

<!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            nav > a{
                color: white;
            }

            .max-w-400 {
                max-width: 400px;
                margin: auto;
            }
        </style>
    </head>
    <body class="">
        <x-nav />
        <main class="max-w-3xl mx-auto mt-6">
            {{ $slot }}
        </main>
    </body>
</html>
