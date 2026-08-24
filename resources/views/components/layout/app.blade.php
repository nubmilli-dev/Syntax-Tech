@props([
    'title' => 'Syntax Technology | Creative, Skills and Digital Solutions',
    'description' => 'Print. Learn. Build. Syntax Technology provides premium printing & advertising, computer training, and custom software solutions in Ethiopia.',
    'image' => null
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">

    <!-- Open Graph / SEO -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    @if($image)
        <meta property="og:image" content="{{ asset($image) }}">
    @endif
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Fallback for local preview in non-Laravel container -->
        <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: {
                                600: '#334155',
                                900: '#0f172a'
                            },
                            secondary: {
                                500: '#f59e0b',
                                600: '#d97706'
                            },
                            accent: {
                                500: '#06b6d4'
                            },
                            surface: '#ffffff',
                            background: '#fafafa',
                            success: '#10b981',
                            warning: '#f59e0b',
                            error: '#ef4444'
                        },
                        fontFamily: {
                            heading: ['"Plus Jakarta Sans"', 'sans-serif'],
                            body: ['Inter', 'sans-serif']
                        }
                    }
                }
            }
        </script>
        <style>
            body {
                background-color: #fafafa;
                color: #0f172a;
                font-family: 'Inter', sans-serif;
            }
            h1, h2, h3, h4, h5, h6 {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    @endif
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen flex flex-col bg-background text-primary-900 font-body">
    
    <!-- Skip to content for accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:p-4 focus:bg-surface focus:text-primary-900">
        Skip to main content
    </a>

    <x-layout.header />

    <main id="main-content" class="flex-grow">
        {{ $slot }}
    </main>

    <x-layout.footer />

</body>
</html>
