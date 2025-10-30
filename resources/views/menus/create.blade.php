@extends('layouts.app')

@section('title', 'Přidat jídelníček')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <x-button variant="ghost" href="{{ route('menus.index') }}">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Zpět na seznam
        </x-button>
    </div>

    <div>
        <h1 class="text-3xl font-bold text-neutral-900">Přidat jídelníček</h1>
        <p class="mt-1 text-neutral-600">Vytvořte nový jídelníček pro konkrétní datum a jídelnu</p>
    </div>

    <!-- Form Card -->
    <x-card>
        <form action="{{ route('menus.store') }}" method="POST" class="space-y-6">
            @csrf

            <x-input
                label="Datum"
                name="date"
                type="date"
                :value="old('date', date('Y-m-d'))"
                :error="$errors->first('date')"
                required
            />

            <x-select
                label="Jídelna"
                name="canteen_id"
                :error="$errors->first('canteen_id')"
                required
            >
                <option value="">Vyberte jídelnu</option>
                @foreach($canteens as $canteen)
                    <option value="{{ $canteen->id }}" {{ old('canteen_id') == $canteen->id ? 'selected' : '' }}>
                        {{ $canteen->name }}
                        @if($canteen->location)
                            ({{ $canteen->location }})
                        @endif
                    </option>
                @endforeach
            </x-select>

            <x-select
                label="Jídlo"
                name="meal_id"
                :error="$errors->first('meal_id')"
                required
            >
                <option value="">Vyberte jídlo</option>
                @foreach($meals as $meal)
                    <option value="{{ $meal->id }}" {{ old('meal_id') == $meal->id ? 'selected' : '' }}>
                        {{ $meal->name }}
                        @if($meal->price)
                            - {{ number_format($meal->price, 2, ',', ' ') }} Kč
                        @endif
                    </option>
                @endforeach
            </x-select>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-200">
                <x-button variant="secondary" href="{{ route('menus.index') }}">
                    Zrušit
                </x-button>
                <x-button variant="primary" type="submit">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Vytvořit jídelníček
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
