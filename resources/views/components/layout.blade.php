@props([
    'title' => 'Laracasts'
])

<!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="night">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }}</title>
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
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
        <main class="max-w-3xl mx-auto">
            {{ $slot }}
        </main>
    </body>
</html>
