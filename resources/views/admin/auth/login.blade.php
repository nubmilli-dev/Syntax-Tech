<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-background">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Admin Login | Syntax Technology</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: { 600: '#334155', 900: '#0f172a' },
                            accent: { 500: '#06b6d4', 600: '#0891b2' },
                            surface: '#ffffff',
                            background: '#f8fafc',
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
    @endif
</head>
<body class="h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 text-primary-900 font-body">

    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-heading font-extrabold text-primary-900">
                SYNTAX <span class="text-accent-500">ADMIN</span>
            </h2>
            <p class="mt-2 text-center text-sm text-slate-500">
                Sign in to access the control center
            </p>
        </div>
        
        <form class="mt-8 space-y-6 bg-surface p-8 rounded-xl shadow-sm border border-slate-200" action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            
            @if ($errors->any())
                <div class="bg-error/10 border border-error/20 rounded-md p-4 mb-4 text-sm text-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm placeholder-slate-400 focus:outline-none focus:ring-accent-500 focus:border-accent-500 sm:text-sm" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm placeholder-slate-400 focus:outline-none focus:ring-accent-500 focus:border-accent-500 sm:text-sm">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-accent-600 focus:ring-accent-500 border-slate-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-slate-900">
                        Remember me
                    </label>
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2.5 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary-900 hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-900 transition-colors">
                    Sign in
                </button>
            </div>
        </form>
    </div>

</body>
</html>
