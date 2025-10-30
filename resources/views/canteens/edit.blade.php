@extends('layouts.app')

@section('title', 'Upravit jídelnu')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Groovy Header -->
    <div class="bg-[var(--color-raccoon-light)] border-chunky rounded-[var(--radius-groovy)] p-8 pattern-dots relative overflow-hidden mb-8">
        <div class="relative z-10 flex items-center space-x-6">
            <x-raccoon size="xl" animation="wiggle" />
            <h1 class="text-5xl font-['Bangers'] text-[var(--color-raccoon-mask)] text-groovy-shadow">
                Upravit jídelnu
            </h1>
        </div>
        <x-raccoon size="lg" animation="float" class="absolute -right-2 -top-2 opacity-20" delay="1s" />
    </div>

    <!-- Groovy Form -->
    <div class="bg-white/90 border-chunky rounded-[var(--radius-groovy)] p-10 backdrop-blur-sm relative">
        <x-raccoon size="md" animation="float" class="absolute -top-6 -right-6 opacity-50" delay="0.5s" />

        <form action="{{ route('canteens.update', $canteen) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Name Field -->
            <div class="relative">
                <label for="name" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">🏢</span>
                    <span>Název *</span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name', $canteen->name) }}"
                       required
                       class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-orange)] focus:shadow-[var(--shadow-glow-orange)] transition-all duration-300 outline-none font-bold">
                @error('name')
                    <div class="mt-3 bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-2xl p-4 animate-wavy">
                        <p class="text-white font-bold flex items-center space-x-2">
                            <span class="text-2xl">⚠️</span>
                            <span>{{ $message }}</span>
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Location Field -->
            <div class="relative">
                <label for="location" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">📍</span>
                    <span>Umístění</span>
                </label>
                <input type="text"
                       name="location"
                       id="location"
                       value="{{ old('location', $canteen->location) }}"
                       class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-yellow)] focus:shadow-[var(--shadow-glow-yellow)] transition-all duration-300 outline-none font-bold">
                @error('location')
                    <div class="mt-3 bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-2xl p-4 animate-wavy">
                        <p class="text-white font-bold flex items-center space-x-2">
                            <span class="text-2xl">⚠️</span>
                            <span>{{ $message }}</span>
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Description Field -->
            <div class="relative">
                <label for="description" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">📝</span>
                    <span>Popis</span>
                </label>
                <textarea name="description"
                          id="description"
                          rows="4"
                          class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-purple)] focus:shadow-[var(--shadow-glow-pink)] transition-all duration-300 outline-none font-bold resize-none">{{ old('description', $canteen->description) }}</textarea>
                @error('description')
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
                <a href="{{ route('canteens.index') }}"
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
