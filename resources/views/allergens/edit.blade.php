@extends('layouts.app')

@section('title', 'Upravit alergen')

@section('content')
<div class="animate-fade-in-up max-w-4xl mx-auto">
    <div class="glass-card rounded-3xl p-8 mb-8">
        <h1 class="text-4xl font-bold gradient-text mb-2">Upravit alergen</h1>
        <p class="text-gray-600">Upravte informace o alergenu {{ $allergen->name }}</p>
    </div>

    <form action="{{ route('allergens.update', $allergen) }}" method="POST" class="glass-card rounded-3xl p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Název *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $allergen->name) }}" required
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
            <label for="code" class="block text-sm font-bold text-gray-700 mb-2">Kód *</label>
            <input type="text" name="code" id="code" value="{{ old('code', $allergen->code) }}" required maxlength="10" placeholder="např. A1, A2, A3..."
                class="glass-input w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
            <p class="mt-1 text-sm text-gray-500">Unikátní kód alergenu (max 10 znaků)</p>
            @error('code')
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
                class="glass-input w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all resize-none">{{ old('description', $allergen->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('allergens.index') }}"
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

