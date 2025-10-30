@extends('layouts.app')

@section('title', 'Detail alergenu')

@section('content')
<div>
    <h1 class="text-2xl font-semibold mb-1">Detail alergenu</h1>
    <p class="text-[#706f6c] mb-4">Informace o alergenu</p>

    <div class="rounded-sm border border-[#e3e3e0] bg-white p-4 max-w-2xl">
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm">
            <dt class="text-[#706f6c]">Číslo</dt>
            <dd class="sm:col-span-2">{{ $allergen->number }}</dd>

            <dt class="text-[#706f6c]">Popis</dt>
            <dd class="sm:col-span-2">{{ $allergen->description ?? '-' }}</dd>
        </dl>
    </div>

    <div class="mt-4 flex gap-2">
        <a href="{{ route('allergens.edit', $allergen) }}" class="px-3 py-1 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">Upravit</a>
        <a href="{{ route('allergens.index') }}" class="px-3 py-1 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">Zpět</a>
    </div>
</div>
@endsection


