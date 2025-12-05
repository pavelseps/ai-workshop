@extends('layouts.app')

@section('title', 'Přidat alergen')

@section('content')
<div>
    <h1 class="text-2xl font-semibold mb-1">Přidat alergen</h1>
    <p class="text-[#706f6c] mb-4">Vytvoření nového alergenu</p>

    <form method="POST" action="{{ route('allergens.store') }}" class="max-w-2xl">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Číslo alergenu</label>
            <input type="text" name="number" value="{{ old('number') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500" required>
            @error('number')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Popis</label>
            <input type="text" name="description" value="{{ old('description') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700 transition-colors">Uložit</button>
            <a href="{{ route('allergens.index') }}" class="px-4 py-2 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]">Zpět</a>
        </div>
    </form>
</div>
@endsection


