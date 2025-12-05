@extends('layouts.app')

@section('title', 'Upravit jídlo')

@section('content')
<div class="animate-fade-in-up max-w-4xl mx-auto">
    <div class="glass-card rounded-3xl p-8 mb-8">
        <h1 class="text-4xl font-bold gradient-text mb-2">Upravit jídlo</h1>
        <p class="text-gray-600">Upravte informace o jídle {{ $meal->name }}</p>
    </div>

    <form action="{{ route('meals.update', $meal) }}" method="POST" class="glass-card rounded-3xl p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Název *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $meal->name) }}" required
                class="glass-input w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
            @error('name')
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Popis</label>
            <textarea name="description" id="description" rows="4"
                class="glass-input w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all resize-none">{{ old('description', $meal->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="price" class="block text-sm font-bold text-gray-700 mb-2">Cena (Kč)</label>
            <div class="relative">
                <input type="number" name="price" id="price" value="{{ old('price', $meal->price) }}" step="0.01" min="0"
                    class="glass-input w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">Kč</span>
            </div>
            @error('price')
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-3">Alergeny</label>
            @php
                $allergens = \App\Models\Allergen::orderBy('name')->get();
                $selectedAllergens = old('allergens', $meal->allergens->pluck('id')->toArray());
            @endphp
            @if($allergens->isEmpty())
                <div class="glass-input px-4 py-3 rounded-xl">
                    <p class="text-gray-600">Nejsou k dispozici žádné alergeny. <a href="{{ route('allergens.create') }}" class="text-purple-600 hover:text-purple-700 font-semibold underline">Přidat alergen</a></p>
                </div>
            @else
                <div class="glass-input rounded-xl p-4 space-y-2">
                    @foreach($allergens as $allergen)
                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-purple-50/50 transition-colors cursor-pointer">
                            <input type="checkbox" name="allergens[]" id="allergen_{{ $allergen->id }}" value="{{ $allergen->id }}"
                                {{ in_array($allergen->id, $selectedAllergens) ? 'checked' : '' }}
                                class="w-5 h-5 text-purple-600 rounded focus:ring-purple-500">
                            <span class="flex items-center space-x-2 flex-1">
                                <span class="text-gray-900 font-medium">{{ $allergen->name }}</span>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800">{{ $allergen->code }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
            @error('allergens')
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-3">Ingredience</label>
            <div id="ingredients-container" class="space-y-2 mb-3">
                @php
                    $oldIngredients = old('ingredients', $meal->ingredients->pluck('name')->toArray());
                @endphp
                @if(empty($oldIngredients))
                    <div class="ingredient-item flex items-center space-x-2">
                        <input type="text" name="ingredients[]" placeholder="Název ingredience"
                            class="glass-input flex-1 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
                    </div>
                @else
                    @foreach($oldIngredients as $index => $ingredient)
                        <div class="ingredient-item flex items-center space-x-2">
                            <input type="text" name="ingredients[]" placeholder="Název ingredience" value="{{ $ingredient }}"
                                class="glass-input flex-1 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
                            @if($index > 0)
                                <button type="button" onclick="removeIngredient(this)"
                                    class="px-4 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl font-medium transition-all duration-200 transform hover:scale-105">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" onclick="addIngredient()"
                class="glass-button px-6 py-2.5 rounded-xl text-white font-medium hover:scale-105 transition-all duration-300 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Přidat ingredienci</span>
            </button>
            @error('ingredients')
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <script>
            function addIngredient() {
                const container = document.getElementById('ingredients-container');
                const newItem = document.createElement('div');
                newItem.className = 'ingredient-item flex items-center space-x-2';
                newItem.innerHTML = `
                    <input type="text" name="ingredients[]" placeholder="Název ingredience"
                        class="glass-input flex-1 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
                    <button type="button" onclick="removeIngredient(this)"
                        class="px-4 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl font-medium transition-all duration-200 transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                `;
                container.appendChild(newItem);
            }

            function removeIngredient(button) {
                button.parentElement.remove();
            }
        </script>

        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('meals.index') }}"
                class="px-8 py-3 rounded-xl font-semibold text-gray-700 hover:bg-gray-100 transition-all duration-200">
                Zrušit
            </a>
            <button type="submit"
                class="btn-primary px-8 py-3 rounded-xl font-semibold shadow-lg flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Uložit změny</span>
            </button>
        </div>
    </form>
</div>
@endsection
