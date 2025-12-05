@extends('layouts.app')

@section('title', 'Upravit jídelníček')

@section('content')
<div>
    <h1 class="text-2xl font-semibold mb-1">Upravit jídelníček</h1>

    <form action="{{ route('menus.update', $menu) }}" method="POST" class="mt-4 max-w-2xl">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="canteen_id" class="block text-sm font-medium mb-1">Jídelna *</label>
            <select name="canteen_id" id="canteen_id" required class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-orange-500">
                <option value="">Vyberte jídelnu</option>
                @foreach($canteens as $canteen)
                    <option value="{{ $canteen->id }}" {{ old('canteen_id', $menu->canteen_id) == $canteen->id ? 'selected' : '' }}>
                        {{ $canteen->name }}@if($canteen->location) ({{ $canteen->location }}) @endif
                    </option>
                @endforeach
            </select>
            @error('canteen_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="meal_id" class="block text-sm font-medium mb-1">Jídlo *</label>
            <select name="meal_id" id="meal_id" required class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-orange-500">
                <option value="">Vyberte jídlo</option>
                @foreach($meals as $meal)
                    <option value="{{ $meal->id }}" {{ old('meal_id', $menu->meal_id) == $meal->id ? 'selected' : '' }}>
                        {{ $meal->name }}@if($meal->price) - {{ number_format($meal->price, 2, ',', ' ') }} Kč @endif
                    </option>
                @endforeach
            </select>
            @error('meal_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="date" class="block text-sm font-medium mb-1">Datum *</label>
            <input type="date" name="date" id="date" value="{{ old('date', $menu->date->format('Y-m-d')) }}" required class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            @error('date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <a href="{{ route('menus.index') }}" class="px-4 py-2 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]">Zrušit</a>
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700">Uložit změny</button>
        </div>
    </form>
</div>
@endsection
