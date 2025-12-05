@extends('layouts.app')

@section('title', 'Jídelníčky')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-neutral-900">Jídelníčky</h1>
            <p class="mt-1 text-neutral-600">Seznam všech jídelníčků</p>
        </div>
        <x-button variant="primary" href="{{ route('menus.create') }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Přidat jídelníček
        </x-button>
    </div>

    @if($menus->isEmpty())
        <x-card>
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="mt-2 text-lg font-medium text-neutral-900">Žádné jídelníčky</h3>
                <p class="mt-1 text-neutral-600">Začněte přidáním prvního jídelníčku.</p>
                <div class="mt-6">
                    <x-button variant="primary" href="{{ route('menus.create') }}">
                        Přidat jídelníček
                    </x-button>
                </div>
            </div>
        </x-card>
    @else
        <!-- Desktop Table -->
        <div class="hidden md:block">
            <x-card :padding="false">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-neutral-200">
                        <thead class="bg-neutral-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">
                                    <a href="{{ route('menus.index', ['sort_by' => 'date', 'sort_order' => $sortBy === 'date' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}"
                                       class="flex items-center gap-1 hover:text-primary-900 transition-colors">
                                        Datum
                                        @if($sortBy === 'date')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                @if($sortOrder === 'asc')
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                @endif
                                            </svg>
                                        @endif
                                    </a>
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">
                                    Jídelna
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">
                                    Jídlo
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">
                                    Cena
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Akce</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-neutral-200">
                            @foreach($menus as $menu)
                                <tr class="hover:bg-neutral-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-neutral-900">{{ $menu->date->format('d.m.Y') }}</div>
                                        <div class="text-sm text-neutral-600">{{ $menu->date->locale('cs')->isoFormat('dddd') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-neutral-900">{{ $menu->canteen->name }}</div>
                                        @if($menu->canteen->location)
                                            <div class="text-sm text-neutral-600">{{ $menu->canteen->location }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-neutral-900">{{ $menu->meal->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-neutral-900 font-semibold">
                                            @if($menu->meal->price)
                                                {{ number_format($menu->meal->price, 2, ',', ' ') }} Kč
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <x-button variant="ghost" size="sm" href="{{ route('menus.show', $menu) }}">
                                                Detail
                                            </x-button>
                                            <x-button variant="ghost" size="sm" href="{{ route('menus.edit', $menu) }}">
                                                Upravit
                                            </x-button>
                                            <form action="{{ route('menus.destroy', $menu) }}" method="POST"
                                                  onsubmit="return confirm('Opravdu chcete smazat tento jídelníček?');">
                                                @csrf
                                                @method('DELETE')
                                                <x-button variant="danger" size="sm" type="submit">
                                                    Smazat
                                                </x-button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden space-y-4">
            @foreach($menus as $menu)
                <x-card>
                    <div class="space-y-3">
                        <div>
                            <div class="flex items-center gap-2 text-primary-900 font-semibold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $menu->date->format('d.m.Y') }} ({{ $menu->date->locale('cs')->isoFormat('dddd') }})
                            </div>
                        </div>
                        <div class="pt-2 border-t border-neutral-200">
                            <p class="text-sm text-neutral-600">Jídelna</p>
                            <p class="text-base font-medium text-neutral-900">{{ $menu->canteen->name }}</p>
                            @if($menu->canteen->location)
                                <p class="text-sm text-neutral-600">{{ $menu->canteen->location }}</p>
                            @endif
                        </div>
                        <div class="pt-2 border-t border-neutral-200">
                            <p class="text-sm text-neutral-600">Jídlo</p>
                            <p class="text-base font-medium text-neutral-900">{{ $menu->meal->name }}</p>
                            @if($menu->meal->price)
                                <p class="text-base font-bold text-primary-900">{{ number_format($menu->meal->price, 2, ',', ' ') }} Kč</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2 pt-2 border-t border-neutral-200">
                            <x-button variant="ghost" size="sm" href="{{ route('menus.show', $menu) }}">
                                Detail
                            </x-button>
                            <x-button variant="ghost" size="sm" href="{{ route('menus.edit', $menu) }}">
                                Upravit
                            </x-button>
                            <form action="{{ route('menus.destroy', $menu) }}" method="POST"
                                  onsubmit="return confirm('Opravdu chcete smazat tento jídelníček?');">
                                @csrf
                                @method('DELETE')
                                <x-button variant="danger" size="sm" type="submit">
                                    Smazat
                                </x-button>
                            </form>
                        </div>
                    </div>
                </x-card>
            @endforeach
        </div>
    @endif
</div>
@endsection
