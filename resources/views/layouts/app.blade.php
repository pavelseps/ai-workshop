<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-[#FDFDFC] text-[#1b1b18] antialiased">
    <nav class="sticky top-0 z-50 bg-white text-[#1b1b18] border-b border-[#e5e7eb]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-14 items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.svg') }}" alt="MealVal Logo" width="32" height="32">
                    <span class="font-semibold">{{ __('common.app_name') }}</span>
                </a>
                <div class="flex items-center gap-2 sm:gap-4 text-sm">
                    <a href="{{ route('canteens.index') }}" class="px-3 py-1 rounded-sm hover:text-[#FF750F] transition-colors">{{ __('common.nav.canteens') }}</a>
                    <a href="{{ route('meals.index') }}" class="px-3 py-1 rounded-sm hover:text-[#FF750F] transition-colors">{{ __('common.nav.meals') }}</a>
                    <a href="{{ route('menus.index') }}" class="px-3 py-1 rounded-sm hover:text-[#FF750F] transition-colors">{{ __('common.nav.menus') }}</a>
                    <a href="{{ route('allergens.index') }}" class="px-3 py-1 rounded-sm hover:text-[#FF750F] transition-colors">{{ __('common.nav.allergens') }}</a>
                    <a href="{{ route('ingredients.index') }}" class="px-3 py-1 rounded-sm hover:text-[#FF750F] transition-colors">{{ __('common.nav.ingredients') }}</a>
                    <span class="mx-1 text-[#e3e3e0]">|</span>
                    <a href="{{ route('locale.switch', 'cs') }}" class="px-2 py-1 rounded-sm hover:text-[#FF750F] transition-colors {{ app()->getLocale() === 'cs' ? 'underline' : '' }}">CS</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-1 rounded-sm hover:text-[#FF750F] transition-colors {{ app()->getLocale() === 'en' ? 'underline' : '' }}">EN</a>
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-3xl mx-auto mt-4 px-4">
            <div class="rounded-sm border border-[#e3e3e0] bg-white p-3 text-sm">
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-3xl mx-auto mt-4 px-4">
            <div class="rounded-sm border border-[#fde2e2] bg-[#fff7f7] p-3 text-sm">
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
        <script>
            window.LaravelRoutes = {
                ingredientsSearch: "{{ route('ingredients.search') }}"
            };
        </script>
        @yield('content')
    </main>

    <footer class="border-t border-[#e5e7eb] bg-white text-[#706f6c]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p>
                    {{ __('common.footer.copyright', ['year' => date('Y'), 'app' => __('common.app_name')]) }} {{ __('common.footer.powered') }}
                </p>
                <p>
                    <a href="{{ route('manual') }}" class="hover:text-[#FF750F] transition-colors">Návod</a>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
