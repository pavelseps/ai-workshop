@extends('layouts.app')

@section('title', 'Detail jídelny')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Back Link -->
    <a href="{{ route('canteens.index') }}"
       class="inline-flex items-center space-x-2 px-6 py-3 bg-[var(--color-raccoon-dark)] text-[var(--color-groovy-yellow)] text-lg font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow shadow-lg transition-all">
        <span class="text-2xl">←</span>
        <span>Zpět na seznam</span>
    </a>

    <!-- Groovy Header Card -->
    <div class="bg-[var(--color-raccoon-light)] border-chunky rounded-[var(--radius-groovy)] p-10 pattern-waves relative overflow-hidden">
        <x-raccoon size="2xl" animation="wiggle" class="absolute -right-8 -top-8 opacity-20" />
        <div class="relative z-10">
            <h1 class="text-6xl font-['Bangers'] text-[var(--color-raccoon-mask)] text-groovy-shadow mb-4">
                {{ $canteen->name }}
            </h1>
            <p class="text-2xl text-[var(--color-raccoon-dark)] font-bold flex items-center space-x-2">
                <span class="text-3xl">🏢</span>
                <span>Informace o jídelně</span>
            </p>
        </div>
    </div>

    <!-- Info Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Name Card -->
        <div class="bg-[var(--color-groovy-orange)] border-groovy rounded-[var(--radius-groovy)] p-6 hover-grow relative overflow-hidden">
            <div class="pattern-dots absolute inset-0 opacity-10"></div>
            <div class="relative z-10">
                <h3 class="text-xl font-bold text-white mb-3 flex items-center space-x-2">
                    <span class="text-2xl">🏷️</span>
                    <span>Název</span>
                </h3>
                <p class="text-2xl font-bold text-[var(--color-raccoon-mask)]">
                    {{ $canteen->name }}
                </p>
            </div>
        </div>

        <!-- Location Card -->
        <div class="bg-[var(--color-groovy-yellow)] border-groovy rounded-[var(--radius-groovy)] p-6 hover-grow relative overflow-hidden">
            <div class="pattern-dots absolute inset-0 opacity-10"></div>
            <div class="relative z-10">
                <h3 class="text-xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-2xl">📍</span>
                    <span>Umístění</span>
                </h3>
                <p class="text-2xl font-bold text-[var(--color-raccoon-dark)]">
                    {{ $canteen->location ?? 'Není zadáno' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Description Card -->
    <div class="bg-[var(--color-groovy-purple)] border-chunky rounded-[var(--radius-groovy)] p-8 relative overflow-hidden">
        <x-raccoon size="lg" animation="float" class="absolute -bottom-4 -left-4 opacity-20" delay="1s" />
        <div class="relative z-10">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center space-x-2">
                <span class="text-3xl">📝</span>
                <span>Popis</span>
            </h3>
            <p class="text-xl text-[var(--color-raccoon-light)] leading-relaxed">
                {{ $canteen->description ?? 'Není zadán žádný popis' }}
            </p>
        </div>
    </div>

    <!-- Timestamps Card -->
    <div class="bg-white/90 border-groovy rounded-[var(--radius-groovy)] p-6 backdrop-blur-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Created At -->
            <div class="flex items-center space-x-4">
                <span class="text-4xl">🕐</span>
                <div>
                    <h3 class="text-lg font-bold text-[var(--color-raccoon-mask)]">Vytvořeno</h3>
                    <p class="text-xl text-[var(--color-raccoon-dark)]">
                        {{ $canteen->created_at->format('d.m.Y H:i') }}
                    </p>
                </div>
            </div>

            <!-- Updated At -->
            <div class="flex items-center space-x-4">
                <span class="text-4xl">🔄</span>
                <div>
                    <h3 class="text-lg font-bold text-[var(--color-raccoon-mask)]">Aktualizováno</h3>
                    <p class="text-xl text-[var(--color-raccoon-dark)]">
                        {{ $canteen->updated_at->format('d.m.Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center justify-center space-x-6 p-6 bg-[var(--color-raccoon-light)] border-groovy rounded-[var(--radius-groovy)]">
        <a href="{{ route('canteens.edit', $canteen) }}"
           class="px-10 py-4 bg-[var(--color-groovy-cyan)] text-[var(--color-raccoon-mask)] text-2xl font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover:shadow-[var(--shadow-glow-cyan)] shadow-lg transition-all">
            ✏️ Upravit
        </a>
        <form action="{{ route('canteens.destroy', $canteen) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tuto jídelnu?');" class="inline">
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
