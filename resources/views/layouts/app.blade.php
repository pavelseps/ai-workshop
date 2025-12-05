<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Groovy Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bangers:400" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-groovy-gradient animate-groovy-gradient relative overflow-x-hidden">
    <!-- RACCOONZILLA BACKGROUND ARMY -->
    <!-- EPIC RAINBOW RACCOONZILLA - TOP RIGHT CORNER GLORY! -->
    <x-raccoon type="rainbow-zilla" size="zilla" class="fixed top-4 right-4 opacity-90 pointer-events-none z-50" delay="0s" />

    <!-- Mega Raccoonzilla Bottom Left -->
    <x-raccoon size="megazilla" animation="float" variant="tilt-left" class="fixed -bottom-32 -left-32 opacity-5 pointer-events-none" delay="0s" />

    <!-- Regular Raccoonzilla Top Left -->
    <x-raccoon :zilla="true" animation="float" variant="flip" class="fixed top-4 left-4 opacity-60 pointer-events-none z-50" delay="3s" />

    <!-- Regular Floating Raccoon Army with NEW TYPES! -->
    <x-raccoon type="happy" size="xl" animation="float" variant="normal" class="fixed top-20 left-10 opacity-20 pointer-events-none" delay="0s" />
    <x-raccoon type="cool" size="2xl" animation="wiggle" variant="flip" class="fixed top-32 right-24 opacity-15 pointer-events-none" delay="1s" />
    <x-raccoon type="surprised" size="lg" animation="spin" variant="tilt-right" class="fixed bottom-40 right-20 opacity-18 pointer-events-none" delay="2s" />
    <x-raccoon type="winking" size="md" animation="float" variant="upside-down" class="fixed top-1/2 left-1/4 opacity-12 pointer-events-none" delay="4s" />
    <x-raccoon type="chef2" size="xl" animation="rainbow" variant="normal" class="fixed top-1/3 right-1/3 opacity-15 pointer-events-none" delay="5s" />
    <x-raccoon type="happy" size="lg" animation="wavy" variant="flip" class="fixed bottom-1/3 left-1/3 opacity-10 pointer-events-none" delay="6s" />
    <x-raccoon type="cool" size="md" animation="float" variant="tilt-left" class="fixed top-2/3 right-12 opacity-12 pointer-events-none" delay="7s" />
    <x-raccoon type="surprised" size="sm" animation="wiggle" variant="normal" class="fixed bottom-1/4 left-12 opacity-15 pointer-events-none" delay="8s" />

    <!-- Glitchy/Rainbow Raccoons -->
    <x-raccoon type="winking" size="lg" animation="rainbow" variant="glitch" class="fixed top-48 left-1/2 opacity-10 pointer-events-none" delay="2.5s" />
    <x-raccoon type="happy" size="md" animation="pulse-glow" variant="hue-shift" class="fixed bottom-48 right-1/4 opacity-12 pointer-events-none" delay="3.5s" />

    <!-- Sepia vintage raccoons -->
    <x-raccoon type="chef2" size="xl" animation="float" variant="sepia" class="fixed top-1/4 left-16 opacity-10 pointer-events-none" delay="9s" />
    <x-raccoon type="cool" size="lg" animation="spin" variant="sepia" class="fixed bottom-1/2 right-32 opacity-8 pointer-events-none" delay="10s" />

    <!-- Psychedelic Pattern Overlay -->
    <div class="fixed inset-0 pattern-dots opacity-10 pointer-events-none"></div>

    <!-- Main Content Container -->
    <div class="relative z-10 min-h-screen flex flex-col">
        <!-- Groovy Navigation Header -->
        <nav class="bg-[var(--color-raccoon-mask)] border-b-8 border-[var(--color-groovy-orange)] shadow-2xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-24">
                    <!-- Logo Section with RACCOON ARMY -->
                    <a href="{{ url('/') }}" class="flex items-center space-x-2 group relative">
                        <x-raccoon type="happy" size="sm" animation="wiggle" variant="flip" class="absolute -left-8 -top-2 opacity-60" delay="0.5s" />
                        <x-raccoon type="cool" size="lg" animation="wiggle" variant="normal" class="group-hover:animate-spin transition-all" delay="0s" />
                        <x-raccoon type="surprised" size="xs" animation="float" variant="tilt-left" class="absolute -top-4 left-12 opacity-70" delay="1s" />
                        <span class="text-4xl font-['Bangers'] text-[var(--color-groovy-yellow)] text-groovy-shadow animate-wavy px-2">
                            MealVal
                        </span>
                        <x-raccoon type="winking" size="xs" animation="float" variant="tilt-right" class="absolute -top-4 right-12 opacity-70" delay="1.5s" />
                        <x-raccoon type="chef2" size="md" animation="float" variant="flip" class="opacity-80" delay="0.3s" />
                        <x-raccoon type="happy" size="sm" animation="rainbow" variant="normal" class="absolute -right-8 -bottom-2 opacity-60" delay="0.8s" />
                    </a>

                    <!-- Navigation Links -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('canteens.index') }}"
                           class="px-6 py-3 bg-[var(--color-groovy-orange)] text-white text-lg font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover-glow transition-all duration-300 shadow-lg hover:shadow-[var(--shadow-glow-orange)]">
                            🏢 Jídelny
                        </a>
                        <a href="{{ route('meals.index') }}"
                           class="px-6 py-3 bg-[var(--color-groovy-yellow)] text-[var(--color-raccoon-mask)] text-lg font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover-glow transition-all duration-300 shadow-lg hover:shadow-[var(--shadow-glow-yellow)]">
                            🍜 Jídla
                        </a>
                        <a href="{{ route('menus.index') }}"
                           class="px-6 py-3 bg-[var(--color-groovy-purple)] text-white text-lg font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover-glow transition-all duration-300 shadow-lg hover:shadow-[var(--shadow-glow-pink)]">
                            📋 Jídelníčky
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Session Messages -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-6">
            @if(session('success'))
                <div class="bg-[var(--color-groovy-lime)] border-4 border-[var(--color-raccoon-mask)] rounded-3xl p-6 mb-6 animate-slide-in shadow-lg flex items-center space-x-4">
                    <img src="{{ asset('images/logo.svg') }}" alt="Success Raccoon" class="w-12 h-12 animate-bounce-in">
                    <p class="text-[var(--color-raccoon-mask)] text-xl font-bold flex-1">
                        ✨ {{ session('success') }}
                    </p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-3xl p-6 mb-6 animate-slide-in shadow-lg animate-pulse-glow flex items-center space-x-4">
                    <img src="{{ asset('images/logo.svg') }}" alt="Error Raccoon" class="w-12 h-12 animate-wiggle grayscale">
                    <p class="text-white text-xl font-bold flex-1">
                        ⚠️ {{ session('error') }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Main Content Area -->
        <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12">
            <div class="animate-bounce-in">
                @yield('content')
            </div>
        </main>

        <!-- Groovy Footer with RACCOON PARADE -->
        <footer class="bg-[var(--color-raccoon-mask)] border-t-8 border-[var(--color-groovy-orange)] mt-auto relative overflow-hidden">
            <!-- Footer Background Raccoons -->
            <x-raccoon size="3xl" animation="float" variant="sepia" class="absolute -left-16 -top-12 opacity-5" delay="0s" />
            <x-raccoon size="3xl" animation="float" variant="flip" class="absolute -right-16 -bottom-12 opacity-5" delay="2s" />

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-10">
                <!-- Raccoon Parade -->
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <x-raccoon type="happy" size="sm" animation="spin" variant="normal" delay="0s" />
                    <x-raccoon type="cool" size="md" animation="wiggle" variant="flip" delay="0.2s" />
                    <x-raccoon type="surprised" size="lg" animation="float" variant="tilt-left" delay="0.4s" />
                    <x-raccoon type="winking" size="xl" animation="rainbow" variant="normal" delay="0.6s" />
                    <x-raccoon type="chef2" size="lg" animation="float" variant="tilt-right" delay="0.8s" />
                    <x-raccoon type="happy" size="md" animation="wiggle" variant="upside-down" delay="1s" />
                    <x-raccoon type="cool" size="sm" animation="spin" variant="flip" delay="1.2s" />
                </div>

                <div class="flex items-center justify-center space-x-4">
                    <x-raccoon type="surprised" size="md" animation="spin" variant="normal" class="animate-spin-slow" delay="0s" />
                    <p class="text-[var(--color-groovy-yellow)] text-lg font-bold text-center">
                        © {{ date('Y') }} MealVal — powered by hlad, caffeine a pár divných commitů ☕🍜
                    </p>
                    <x-raccoon type="winking" size="md" animation="spin" variant="flip" class="animate-spin-slow" delay="1s" />
                </div>

                <!-- More Tiny Raccoons -->
                <div class="mt-4 flex items-center justify-center space-x-3">
                    <x-raccoon type="happy" size="xs" animation="float" variant="tilt-left" delay="0s" />
                    <x-raccoon type="cool" size="xs" animation="wiggle" variant="normal" delay="0.3s" />
                    <span class="text-[var(--color-groovy-orange)] text-sm font-bold animate-rainbow px-2">
                        ✨ GROOVY SINCE {{ date('Y') }} ✨
                    </span>
                    <x-raccoon type="winking" size="xs" animation="wiggle" variant="flip" delay="0.6s" />
                    <x-raccoon type="surprised" size="xs" animation="float" variant="tilt-right" delay="0.9s" />
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
