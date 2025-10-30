<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
        <div>
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/logo.svg') }}" alt="MealVal Logo" width="40" height="40">
                <span>MealVal</span>
            </a>
            <a href="{{ route('canteens.index') }}">Jídelny</a>
            <a href="{{ route('meals.index') }}">Jídla</a>
            <a href="{{ route('menus.index') }}">Jídelníčky</a>
        </div>
    </nav>

    @if(session('success'))
        <div>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer>
        <p>© {{ date('Y') }} MealVal — powered by hlad, caffeine a pár divných commitů. ☕🍜</p>
    </footer>

    @stack('scripts')
</body>
</html>
