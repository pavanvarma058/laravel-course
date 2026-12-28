@props([
    'title' => 'Laracasts'
])

<!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }}</title>
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
        <style>
            :root:has(input.theme-controller[value=dark]:checked) {
                --color-base-100: #121212;
                --color-base-200: #1e1e1e;
                --color-base-300: #2a2a2a;
                --color-base-content: #e5e5e5;
                --color-neutral: #262626;
                --color-neutral-content: #e5e5e5;
            }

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
