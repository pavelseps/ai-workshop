<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <nav class="glass sticky top-0 z-50 mb-8 animate-fade-in-up">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-white drop-shadow-lg">MealVal</span>
                </a>

                <div class="flex items-center space-x-2">
                    <a href="{{ route('canteens.index') }}" class="glass-button px-6 py-2.5 rounded-xl text-white font-medium hover:scale-105 transition-all duration-300">
                        Jídelny
                    </a>
                    <a href="{{ route('meals.index') }}" class="glass-button px-6 py-2.5 rounded-xl text-white font-medium hover:scale-105 transition-all duration-300">
                        Jídla
                    </a>
                    <a href="{{ route('menus.index') }}" class="glass-button px-6 py-2.5 rounded-xl text-white font-medium hover:scale-105 transition-all duration-300">
                        Jídelníčky
                    </a>
                    <a href="{{ route('allergens.index') }}" class="glass-button px-6 py-2.5 rounded-xl text-white font-medium hover:scale-105 transition-all duration-300">
                        Alergeny
                    </a>
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="container mx-auto px-6 mb-6 animate-fade-in-up">
            <div class="glass-card rounded-2xl p-4 flex items-center space-x-3 border-l-4 border-green-500">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <p class="text-gray-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-6 mb-6 animate-fade-in-up">
            <div class="glass-card rounded-2xl p-4 flex items-center space-x-3 border-l-4 border-red-500">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <p class="text-gray-800 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <main class="container mx-auto px-6 flex-grow pb-12">
        @yield('content')
    </main>

    <footer class="glass mt-auto">
        <div class="container mx-auto px-6 py-6">
            <p class="text-center text-white text-sm drop-shadow-lg">
                © {{ date('Y') }} MealVal — powered by hlad, caffeine a pár divných commitů. ☕🍜
            </p>
        </div>
    </footer>
</body>
</html>
