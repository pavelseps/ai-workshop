@extends('layouts.app')

@section('title', 'Detail jídelníčku')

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

    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-neutral-900">Jídelníček</h1>
            <div class="mt-2 flex items-center gap-2 text-lg text-neutral-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $menu->date->format('d.m.Y') }} ({{ $menu->date->locale('cs')->isoFormat('dddd') }})
            </div>
        </div>
        <div class="flex gap-2">
            <x-button variant="primary" href="{{ route('menus.edit', $menu) }}">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Upravit
            </x-button>
            <form action="{{ route('menus.destroy', $menu) }}" method="POST"
                  onsubmit="return confirm('Opravdu chcete smazat tento jídelníček?');">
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

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Canteen Card -->
        <x-card>
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-primary-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-neutral-500">Jídelna</h3>
                        <a href="{{ route('canteens.show', $menu->canteen) }}" class="text-lg font-semibold text-primary-900 hover:text-primary-800 transition-colors">
                            {{ $menu->canteen->name }}
                        </a>
                    </div>
                </div>
                @if($menu->canteen->location || $menu->canteen->description)
                    <div class="pt-4 border-t border-neutral-200">
                        @if($menu->canteen->location)
                            <p class="text-sm text-neutral-600 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $menu->canteen->location }}
                            </p>
                        @endif
                        @if($menu->canteen->description)
                            <p class="text-sm text-neutral-600 mt-2">{{ $menu->canteen->description }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </x-card>

        <!-- Meal Card -->
        <x-card>
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 flex-1">
                        <div class="flex-shrink-0 w-10 h-10 bg-success-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-success-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-neutral-500">Jídlo</h3>
                            <a href="{{ route('meals.show', $menu->meal) }}" class="text-lg font-semibold text-primary-900 hover:text-primary-800 transition-colors">
                                {{ $menu->meal->name }}
                            </a>
                        </div>
                    </div>
                    @if($menu->meal->price)
                        <div class="flex-shrink-0">
                            <p class="text-2xl font-bold text-primary-900">{{ number_format($menu->meal->price, 2, ',', ' ') }} Kč</p>
                        </div>
                    @endif
                </div>
                @if($menu->meal->description)
                    <div class="pt-4 border-t border-neutral-200">
                        <p class="text-sm text-neutral-600">{{ $menu->meal->description }}</p>
                    </div>
                @endif
            </div>
        </x-card>
    </div>

    <!-- Metadata Card -->
    <x-card>
        <h3 class="text-lg font-semibold text-neutral-900 mb-4">Metadata</h3>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-neutral-500 mb-1">Vytvořeno</dt>
                <dd class="text-base text-neutral-900">{{ $menu->created_at->format('d.m.Y H:i') }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-neutral-500 mb-1">Aktualizováno</dt>
                <dd class="text-base text-neutral-900">{{ $menu->updated_at->format('d.m.Y H:i') }}</dd>
            </div>
        </dl>
    </x-card>
</div>
@endsection
