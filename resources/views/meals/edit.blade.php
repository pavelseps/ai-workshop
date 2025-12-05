@extends('layouts.app')

@section('title', 'Upravit jídlo')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Groovy Header -->
    <div class="bg-[var(--color-groovy-yellow)] border-chunky rounded-[var(--radius-groovy)] p-8 pattern-dots relative overflow-hidden mb-8">
        <div class="relative z-10 flex items-center space-x-6">
            <x-raccoon size="xl" animation="wiggle" />
            <h1 class="text-5xl font-['Bangers'] text-[var(--color-raccoon-mask)] text-groovy-shadow">
                Upravit jídlo
            </h1>
        </div>
        <x-raccoon size="lg" animation="float" class="absolute -right-2 -top-2 opacity-20" delay="1s" />
    </div>

    <!-- Groovy Form -->
    <div class="bg-white/90 border-chunky rounded-[var(--radius-groovy)] p-10 backdrop-blur-sm relative">
        <x-raccoon size="md" animation="float" class="absolute -top-6 -right-6 opacity-50" delay="0.5s" />

        <form action="{{ route('meals.update', $meal) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Name Field -->
            <div class="relative">
                <label for="name" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">🍜</span>
                    <span>Název *</span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name', $meal->name) }}"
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

            <!-- Description Field -->
            <div class="relative">
                <label for="description" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">📝</span>
                    <span>Popis</span>
                </label>
                <textarea name="description"
                          id="description"
                          rows="4"
                          class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-purple)] focus:shadow-[var(--shadow-glow-pink)] transition-all duration-300 outline-none font-bold resize-none">{{ old('description', $meal->description) }}</textarea>
                @error('description')
                    <div class="mt-3 bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-2xl p-4 animate-wavy">
                        <p class="text-white font-bold flex items-center space-x-2">
                            <span class="text-2xl">⚠️</span>
                            <span>{{ $message }}</span>
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Price Field -->
            <div class="relative">
                <label for="price" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">💰</span>
                    <span>Cena (Kč)</span>
                </label>
                <input type="number"
                       name="price"
                       id="price"
                       value="{{ old('price', $meal->price) }}"
                       step="0.01"
                       min="0"
                       class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-yellow)] focus:shadow-[var(--shadow-glow-yellow)] transition-all duration-300 outline-none font-bold">
                @error('price')
                    <div class="mt-3 bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-2xl p-4 animate-wavy">
                        <p class="text-white font-bold flex items-center space-x-2">
                            <span class="text-2xl">⚠️</span>
                            <span>{{ $message }}</span>
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Allergens Field -->
            <div class="relative">
                <label class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">⚠️</span>
                    <span>Alergeny</span>
                </label>
                <div class="grid grid-cols-2 gap-4">
                    @foreach($allergens as $allergen)
                        <label class="flex items-center space-x-3 px-4 py-3 border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] hover:bg-white hover:border-[var(--color-groovy-red)] hover:shadow-[var(--shadow-glow-red)] transition-all duration-300 cursor-pointer">
                            <input type="checkbox"
                                   name="allergens[]"
                                   value="{{ $allergen->id }}"
                                   {{ in_array($allergen->id, old('allergens', $meal->allergens->pluck('id')->toArray())) ? 'checked' : '' }}
                                   class="w-6 h-6 border-4 border-[var(--color-raccoon-mask)] rounded-lg accent-[var(--color-groovy-red)] cursor-pointer">
                            <span class="font-bold text-lg text-[var(--color-raccoon-mask)]">{{ $allergen->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('allergens')
                    <div class="mt-3 bg-[var(--color-groovy-pink)] border-4 border-[var(--color-raccoon-mask)] rounded-2xl p-4 animate-wavy">
                        <p class="text-white font-bold flex items-center space-x-2">
                            <span class="text-2xl">⚠️</span>
                            <span>{{ $message }}</span>
                        </p>
                    </div>
                @enderror
            </div>

            <!-- Ingredients Field -->
            <div class="relative">
                <label for="ingredient-input" class="block text-2xl font-bold text-[var(--color-raccoon-mask)] mb-3 flex items-center space-x-2">
                    <span class="text-3xl">🥕</span>
                    <span>Ingredience</span>
                </label>
                <p class="text-sm text-gray-600 mb-3">Zadejte ingredienci a stiskněte Enter</p>

                <div data-tag-input="ingredients">
                    <!-- Tags display area -->
                    <div data-tags-container class="flex flex-wrap gap-3 mb-4 min-h-[3rem]"></div>

                    <!-- Input field -->
                    <input type="text"
                           id="ingredient-input"
                           data-tag-input-field
                           placeholder="Zadejte ingredienci..."
                           class="w-full px-6 py-4 text-xl border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] bg-[var(--color-raccoon-light)] focus:bg-white focus:border-[var(--color-groovy-green)] focus:shadow-[var(--shadow-glow-yellow)] transition-all duration-300 outline-none font-bold">

                    <!-- Hidden inputs container with existing ingredients -->
                    <div data-tag-hidden-inputs>
                        @foreach(old('ingredients', $meal->ingredients->pluck('name')->toArray()) as $ingredient)
                            <input type="hidden" name="ingredients[]" value="{{ $ingredient }}">
                        @endforeach
                    </div>
                </div>

                @error('ingredients')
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
                <a href="{{ route('meals.index') }}"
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
