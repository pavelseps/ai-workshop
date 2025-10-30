@extends('layouts.app')

@section('title', 'Detail jídelny')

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

    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-neutral-900">{{ $canteen->name }}</h1>
            @if($canteen->location)
                <p class="mt-2 text-lg text-neutral-600 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $canteen->location }}
                </p>
            @endif
        </div>
        <div class="flex gap-2">
            <x-button variant="primary" href="{{ route('canteens.edit', $canteen) }}">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Upravit
            </x-button>
            <form action="{{ route('canteens.destroy', $canteen) }}" method="POST"
                  onsubmit="return confirm('Opravdu chcete smazat tuto jídelnu?');">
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
                <h2 class="text-xl font-semibold text-neutral-900 mb-4">Informace o jídelně</h2>
                <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Název</dt>
                        <dd class="text-base text-neutral-900">{{ $canteen->name }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Umístění</dt>
                        <dd class="text-base text-neutral-900">{{ $canteen->location ?? 'Není zadáno' }}</dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Popis</dt>
                        <dd class="text-base text-neutral-900">{{ $canteen->description ?? 'Není zadán žádný popis' }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Vytvořeno</dt>
                        <dd class="text-base text-neutral-900">{{ $canteen->created_at->format('d.m.Y H:i') }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-neutral-500 mb-1">Aktualizováno</dt>
                        <dd class="text-base text-neutral-900">{{ $canteen->updated_at->format('d.m.Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </x-card>
</div>
@endsection
