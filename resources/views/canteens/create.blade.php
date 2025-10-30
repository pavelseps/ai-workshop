@extends('layouts.app')

@section('title', 'Přidat jídelnu')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <x-button variant="ghost" href="{{ route('canteens.index') }}">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Zpět na seznam
        </x-button>
    </div>

    <div>
        <h1 class="text-3xl font-bold text-neutral-900">Přidat jídelnu</h1>
        <p class="mt-1 text-neutral-600">Vyplňte informace o nové jídelně</p>
    </div>

    <!-- Form Card -->
    <x-card>
        <form action="{{ route('canteens.store') }}" method="POST" class="space-y-6">
            @csrf

            <x-input
                label="Název"
                name="name"
                type="text"
                :value="old('name')"
                :error="$errors->first('name')"
                required
                placeholder="Např. Studentská jídelna"
            />

            <x-input
                label="Umístění"
                name="location"
                type="text"
                :value="old('location')"
                :error="$errors->first('location')"
                placeholder="Např. Budova A, 1. patro"
            />

            <x-textarea
                label="Popis"
                name="description"
                :rows="4"
                :error="$errors->first('description')"
                placeholder="Stručný popis jídelny..."
            >{{ old('description') }}</x-textarea>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-200">
                <x-button variant="secondary" href="{{ route('canteens.index') }}">
                    Zrušit
                </x-button>
                <x-button variant="primary" type="submit">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Vytvořit jídelnu
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
