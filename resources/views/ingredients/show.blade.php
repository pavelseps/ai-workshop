@extends('layouts.app')

@section('title', 'Detail ingredience')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-2xl font-semibold mb-1">{{ $ingredient->name }}</h1>
    <p class="text-[#706f6c] mb-4">Detail ingredience</p>

    <div class="rounded-sm border border-[#e3e3e0] bg-white p-4 space-y-3">
        <div>
            <div class="text-sm text-[#706f6c]">Název</div>
            <div class="text-base">{{ $ingredient->name }}</div>
        </div>
        <div>
            <div class="text-sm text-[#706f6c]">Poznámka</div>
            <div class="text-base whitespace-pre-line">{{ $ingredient->note ?? '-' }}</div>
        </div>
    </div>

    <div class="mt-4 flex gap-2">
        <a href="{{ route('ingredients.edit', $ingredient) }}" class="px-3 py-2 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">Upravit</a>
        <a href="{{ route('ingredients.index') }}" class="px-3 py-2 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">Zpět</a>
    </div>
</div>
@endsection


