<nav class="bg-gradient-primary shadow-xl border-b border-primary-950/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo and Brand -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="bg-white/10 backdrop-blur-sm p-2 rounded-lg group-hover:bg-white/20 transition-all duration-200">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-white text-shadow">MealVal</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:block">
                <div class="flex items-center gap-2">
                    <a href="{{ route('canteens.index') }}"
                       class="px-4 py-2 rounded-lg text-white/90 hover:bg-white/10 hover:text-white transition-all duration-200 font-medium {{ request()->routeIs('canteens.*') ? 'bg-white/15 text-white' : '' }}">
                        Jídelny
                    </a>
                    <a href="{{ route('meals.index') }}"
                       class="px-4 py-2 rounded-lg text-white/90 hover:bg-white/10 hover:text-white transition-all duration-200 font-medium {{ request()->routeIs('meals.*') ? 'bg-white/15 text-white' : '' }}">
                        Jídla
                    </a>
                    <a href="{{ route('menus.index') }}"
                       class="px-4 py-2 rounded-lg text-white/90 hover:bg-white/10 hover:text-white transition-all duration-200 font-medium {{ request()->routeIs('menus.*') ? 'bg-white/15 text-white' : '' }}">
                        Jídelníčky
                    </a>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button type="button" id="mobile-menu-button" class="p-2 rounded-lg text-white hover:bg-white/10 transition-all duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-white/10">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('canteens.index') }}"
               class="block px-4 py-2 rounded-lg text-white/90 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('canteens.*') ? 'bg-white/15 text-white' : '' }}">
                Jídelny
            </a>
            <a href="{{ route('meals.index') }}"
               class="block px-4 py-2 rounded-lg text-white/90 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('meals.*') ? 'bg-white/15 text-white' : '' }}">
                Jídla
            </a>
            <a href="{{ route('menus.index') }}"
               class="block px-4 py-2 rounded-lg text-white/90 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('menus.*') ? 'bg-white/15 text-white' : '' }}">
                Jídelníčky
            </a>
        </div>
    </div>
</nav>
