@extends('layouts.app')

@section('title', 'Přidat ingredienci')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-2xl font-semibold mb-1">Přidat ingredenci</h1>
    <p class="text-[#706f6c] mb-4">Vytvoření nové ingredience</p>

    <form method="POST" action="{{ route('ingredients.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Název <span class="text-red-600">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            @error('name')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Poznámka</label>
            <textarea name="note" rows="4" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('note') }}</textarea>
            @error('note')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700 transition-colors">Uložit</button>
            <a href="{{ route('ingredients.index') }}" class="px-4 py-2 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]">Zpět</a>
        </div>
    </form>
</div>
@endsection


