@extends('layouts.app')

@section('title', 'Upravit jídelníček')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Groovy Header -->
    <div class="bg-[var(--color-groovy-purple)] border-chunky rounded-[var(--radius-groovy)] p-8 pattern-waves relative overflow-hidden mb-8">
        <div class="relative z-10 flex items-center space-x-6">
            <x-raccoon size="xl" animation="wiggle" />
            <h1 class="text-5xl font-['Bangers'] text-white text-groovy-shadow">
                Upravit jídelníček
            </h1>
        </div>
        <x-raccoon size="lg" animation="float" class="absolute -right-2 -top-2 opacity-20" delay="1s" />
    </div>

    <!-- Groovy Form -->
    <div class="bg-white/90 border-chunky rounded-[var(--radius-groovy)] p-10 backdrop-blur-sm relative">
        <x-raccoon size="md" animation="float" class="absolute -top-6 -right-6 opacity-50" delay="0.5s" />

        <form action="{{ route('menus.update', $menu) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Canteen Field -->
            <div class="relative">
                <label for="canteen_id" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">🏢</span>
                    <span>Jídelna *</span>
                </label>
                <select name="canteen_id"
                        id="canteen_id"
                        required
                        class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-orange)] focus:shadow-[var(--shadow-glow-orange)] transition-all duration-300 outline-none font-bold">
                    <option value="">Vyberte jídelnu</option>
                    @foreach($canteens as $canteen)
                        <option value="{{ $canteen->id }}" {{ old('canteen_id', $menu->canteen_id) == $canteen->id ? 'selected' : '' }}>
                            {{ $canteen->name }}
                            @if($canteen->location)
                                ({{ $canteen->location }})
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('canteen_id')
                    <div class="mt-3 bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-2xl p-4 animate-wavy">
                        <p class="text-white font-bold flex items-center space-x-2">
                            <span class="text-2xl">⚠️</span>
                            <span>{{ $message }}</span>
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Meal Field -->
            <div class="relative">
                <label for="meal_id" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">🍜</span>
                    <span>Jídlo *</span>
                </label>
                <select name="meal_id"
                        id="meal_id"
                        required
                        class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-yellow)] focus:shadow-[var(--shadow-glow-yellow)] transition-all duration-300 outline-none font-bold">
                    <option value="">Vyberte jídlo</option>
                    @foreach($meals as $meal)
                        <option value="{{ $meal->id }}" {{ old('meal_id', $menu->meal_id) == $meal->id ? 'selected' : '' }}>
                            {{ $meal->name }}
                            @if($meal->price)
                                - {{ number_format($meal->price, 2, ',', ' ') }} Kč
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('meal_id')
                    <div class="mt-3 bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-2xl p-4 animate-wavy">
                        <p class="text-white font-bold flex items-center space-x-2">
                            <span class="text-2xl">⚠️</span>
                            <span>{{ $message }}</span>
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Date Field -->
            <div class="relative">
                <label for="date" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">📅</span>
                    <span>Datum *</span>
                </label>
                <input type="date"
                       name="date"
                       id="date"
                       value="{{ old('date', $menu->date->format('Y-m-d')) }}"
                       required
                       class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-purple)] focus:shadow-[var(--shadow-glow-pink)] transition-all duration-300 outline-none font-bold">
                @error('date')
                    <div class="mt-3 bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-2xl p-4 animate-wavy">
                        <p class="text-white font-bold flex items-center space-x-2">
                            <span class="text-2xl">⚠️</span>
                            <span>{{ $message }}</span>
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between pt-6 border-t-4 border-[var(--color-raccoon-tan)]">
                <a href="{{ route('menus.index') }}"
                   class="px-8 py-4 bg-gray-400 text-white text-xl font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow shadow-lg transition-all">
                    ← Zrušit
                </a>
                <button type="submit"
                        class="px-12 py-4 bg-psychedelic-gradient text-white text-2xl font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover-glow shadow-lg animate-pulse-glow">
                    💾 Uložit změny
                </button>
            </div>
        </form>
    </div>

    <!-- Decorative Raccoons -->
    <div class="mt-8 flex justify-center space-x-8">
        <x-raccoon size="md" animation="float" delay="0s" />
        <x-raccoon size="lg" animation="wiggle" delay="1s" />
        <x-raccoon size="md" animation="float" delay="2s" />
    </div>
</div>
@endsection
