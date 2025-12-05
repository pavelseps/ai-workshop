@extends('layouts.app')

@section('title', 'Upravit jídelníček')

@section('content')
<div class="animate-fade-in-up max-w-4xl mx-auto">
    <div class="glass-card rounded-3xl p-8 mb-8">
        <h1 class="text-4xl font-bold gradient-text mb-2">Upravit jídelníček</h1>
        <p class="text-gray-600">Upravte informace o jídelníčku</p>
    </div>

    <form action="{{ route('menus.update', $menu) }}" method="POST" class="glass-card rounded-3xl p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="canteen_id" class="block text-sm font-bold text-gray-700 mb-2">Jídelna *</label>
            <select name="canteen_id" id="canteen_id" required
                class="glass-input w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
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
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="meal_id" class="block text-sm font-bold text-gray-700 mb-2">Jídlo *</label>
            <select name="meal_id" id="meal_id" required
                class="glass-input w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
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
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="date" class="block text-sm font-bold text-gray-700 mb-2">Datum *</label>
            <input type="date" name="date" id="date" value="{{ old('date', $menu->date->format('Y-m-d')) }}" required
                class="glass-input w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
            @error('date')
                <p class="mt-2 text-sm text-red-600 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('menus.index') }}"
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
