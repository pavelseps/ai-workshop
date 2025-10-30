@extends('layouts.app')

@section('title', 'Detail jídelníčku')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Back Link -->
    <a href="{{ route('menus.index') }}"
       class="inline-flex items-center space-x-2 px-6 py-3 bg-[var(--color-raccoon-dark)] text-[var(--color-groovy-yellow)] text-lg font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow shadow-lg transition-all">
        <span class="text-2xl">←</span>
        <span>Zpět na seznam</span>
    </a>

    <!-- Groovy Header Card -->
    <div class="bg-[var(--color-groovy-purple)] border-chunky rounded-[var(--radius-groovy)] p-10 pattern-waves relative overflow-hidden">
        <x-raccoon size="2xl" animation="wiggle" class="absolute -right-8 -top-8 opacity-20" />
        <div class="relative z-10">
            <h1 class="text-6xl font-['Bangers'] text-white text-groovy-shadow mb-4">
                Jídelníček {{ $menu->date->format('d.m.Y') }}
            </h1>
            <p class="text-2xl text-[var(--color-raccoon-light)] font-bold flex items-center space-x-2">
                <span class="text-3xl">📋</span>
                <span>Informace o jídelníčku</span>
            </p>
        </div>
    </div>

    <!-- Date Card -->
    <div class="bg-[var(--color-groovy-cyan)] border-chunky rounded-[var(--radius-groovy)] p-8 hover-grow relative overflow-hidden">
        <div class="pattern-dots absolute inset-0 opacity-10"></div>
        <div class="relative z-10 flex items-center space-x-6">
            <span class="text-6xl">📅</span>
            <div>
                <h3 class="text-xl font-bold text-[var(--color-raccoon-mask)] mb-2">Datum</h3>
                <p class="text-4xl font-bold text-[var(--color-raccoon-dark)]">
                    {{ $menu->date->format('d.m.Y') }}
                </p>
                <p class="text-2xl text-[var(--color-groovy-purple)] font-bold uppercase mt-2">
                    {{ $menu->date->locale('cs')->isoFormat('dddd') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Canteen & Meal Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Canteen Card -->
        <div class="bg-[var(--color-groovy-orange)] border-groovy rounded-[var(--radius-groovy)] p-6 hover-grow relative overflow-hidden">
            <div class="pattern-dots absolute inset-0 opacity-10"></div>
            <div class="relative z-10">
                <h3 class="text-xl font-bold text-white mb-3 flex items-center space-x-2">
                    <span class="text-2xl">🏢</span>
                    <span>Jídelna</span>
                </h3>
                <a href="{{ route('canteens.show', $menu->canteen) }}"
                   class="text-2xl font-bold text-[var(--color-raccoon-mask)] hover:text-white transition-colors block">
                    {{ $menu->canteen->name }}
                </a>
                @if($menu->canteen->location)
                    <p class="text-lg text-[var(--color-raccoon-dark)] mt-2">
                        📍 {{ $menu->canteen->location }}
                    </p>
                @endif
            </div>
        </div>

        <!-- Meal Card -->
        <div class="bg-[var(--color-groovy-yellow)] border-groovy rounded-[var(--radius-groovy)] p-6 hover-grow relative overflow-hidden">
            <div class="pattern-dots absolute inset-0 opacity-10"></div>
            <div class="relative z-10">
                <h3 class="text-xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-2xl">🍜</span>
                    <span>Jídlo</span>
                </h3>
                <a href="{{ route('meals.show', $menu->meal) }}"
                   class="text-2xl font-bold text-[var(--color-raccoon-dark)] hover:text-[var(--color-raccoon-mask)] transition-colors block">
                    {{ $menu->meal->name }}
                </a>
                @if($menu->meal->price)
                    <p class="text-2xl font-bold text-[var(--color-groovy-orange)] mt-2">
                        💰 {{ number_format($menu->meal->price, 2, ',', ' ') }} Kč
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Meal Description Card -->
    @if($menu->meal->description)
        <div class="bg-[var(--color-groovy-lime)] border-groovy rounded-[var(--radius-groovy)] p-8 relative overflow-hidden">
            <x-raccoon size="lg" animation="float" class="absolute -bottom-4 -right-4 opacity-20" delay="1s" />
            <div class="relative z-10">
                <h3 class="text-2xl font-bold text-[var(--color-raccoon-mask)] mb-4 flex items-center space-x-2">
                    <span class="text-3xl">📝</span>
                    <span>Popis jídla</span>
                </h3>
                <p class="text-xl text-[var(--color-raccoon-dark)] leading-relaxed">
                    {{ $menu->meal->description }}
                </p>
            </div>
        </div>
    @endif

    <!-- Timestamps Card -->
    <div class="bg-white/90 border-groovy rounded-[var(--radius-groovy)] p-6 backdrop-blur-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Created At -->
            <div class="flex items-center space-x-4">
                <span class="text-4xl">🕐</span>
                <div>
                    <h3 class="text-lg font-bold text-[var(--color-raccoon-mask)]">Vytvořeno</h3>
                    <p class="text-xl text-[var(--color-raccoon-dark)]">
                        {{ $menu->created_at->format('d.m.Y H:i') }}
                    </p>
                </div>
            </div>

            <!-- Updated At -->
            <div class="flex items-center space-x-4">
                <span class="text-4xl">🔄</span>
                <div>
                    <h3 class="text-lg font-bold text-[var(--color-raccoon-mask)]">Aktualizováno</h3>
                    <p class="text-xl text-[var(--color-raccoon-dark)]">
                        {{ $menu->updated_at->format('d.m.Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center justify-center space-x-6 p-6 bg-[var(--color-raccoon-light)] border-groovy rounded-[var(--radius-groovy)]">
        <a href="{{ route('menus.edit', $menu) }}"
           class="px-10 py-4 bg-[var(--color-groovy-cyan)] text-[var(--color-raccoon-mask)] text-2xl font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover:shadow-[var(--shadow-glow-cyan)] shadow-lg transition-all">
            ✏️ Upravit
        </a>
        <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tento jídelníček?');" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="px-10 py-4 bg-[var(--color-groovy-pink)] text-white text-2xl font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover:shadow-[var(--shadow-glow-pink)] shadow-lg transition-all animate-pulse-glow">
                🗑️ Smazat
            </button>
        </form>
    </div>

    <!-- Decorative Raccoons -->
    <div class="flex justify-center space-x-12 py-6">
        <x-raccoon size="lg" animation="float" delay="0s" />
        <x-raccoon size="xl" animation="wiggle" delay="1s" />
        <x-raccoon size="lg" animation="float" delay="2s" />
    </div>
</div>
@endsection
