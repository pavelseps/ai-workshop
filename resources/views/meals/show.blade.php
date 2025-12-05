@extends('layouts.app')

@section('title', 'Detail jídla')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <x-button variant="ghost" href="{{ route('meals.index') }}">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Zpět na seznam
        </x-button>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-neutral-900">{{ $meal->name }}</h1>
            @if($meal->price)
                <p class="mt-2 text-2xl font-bold text-primary-900">
                    {{ number_format($meal->price, 2, ',', ' ') }} Kč
                </p>
            @endif
        </div>
        <div class="flex gap-2">
            <x-button variant="primary" href="{{ route('meals.edit', $meal) }}">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Upravit
            </x-button>
            <form action="{{ route('meals.destroy', $meal) }}" method="POST"
                  onsubmit="return confirm('Opravdu chcete smazat toto jídlo?');">
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="submit">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Smazat
                </x-button>
            </form>
        </div>
    </div>

    <!-- Information Card -->
    <x-card>
        <div class="space-y-6">
            <div>
                <h2 class="text-xl font-semibold text-neutral-900 mb-4">Základní informace</h2>
                <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Název</dt>
                        <dd class="text-base text-neutral-900">{{ $meal->name }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Cena</dt>
                        <dd class="text-base text-neutral-900 font-semibold">
                            @if($meal->price)
                                {{ number_format($meal->price, 2, ',', ' ') }} Kč
                            @else
                                Není zadána
                            @endif
                        </dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Popis</dt>
                        <dd class="text-base text-neutral-900">{{ $meal->description ?? 'Není zadán žádný popis' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Allergens Section -->
            <div class="border-t border-neutral-200 pt-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-3">Alergeny</h3>
                @if($meal->allergens->isNotEmpty())
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach($meal->allergens as $allergen)
                            <div class="flex items-start gap-3 p-3 bg-warning-50 border border-warning-200 rounded-lg">
                                <svg class="w-5 h-5 text-warning-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <p class="font-medium text-warning-900">{{ $allergen->name }}</p>
                                    <p class="text-sm text-warning-700 mt-0.5">{{ $allergen->description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-neutral-600">Žádné alergeny</p>
                @endif
            </div>

            <!-- Ingredients Section -->
            <div class="border-t border-neutral-200 pt-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-3">Suroviny</h3>
                @if($meal->ingredients->isNotEmpty())
                    <div class="space-y-2">
                        @foreach($meal->ingredients as $ingredient)
                            <div class="flex items-center justify-between p-3 bg-neutral-50 rounded-lg">
                                <span class="text-neutral-900">{{ $ingredient->name }}</span>
                                <span class="text-neutral-600 font-medium">
                                    {{ $ingredient->quantity }} {{ $ingredient->unit->value }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-neutral-600">Žádné suroviny</p>
                @endif
            </div>

            <!-- Metadata -->
            <div class="border-t border-neutral-200 pt-6">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Vytvořeno</dt>
                        <dd class="text-base text-neutral-900">{{ $meal->created_at->format('d.m.Y H:i') }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Aktualizováno</dt>
                        <dd class="text-base text-neutral-900">{{ $meal->updated_at->format('d.m.Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </x-card>
</div>
@endsection
