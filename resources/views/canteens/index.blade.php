@extends('layouts.app')

@section('title', 'Jídelny')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-neutral-900">Jídelny</h1>
            <p class="mt-1 text-neutral-600">Seznam všech jídelen</p>
        </div>
        <x-button variant="primary" href="{{ route('canteens.create') }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Přidat jídelnu
        </x-button>
    </div>

    @if($canteens->isEmpty())
        <x-card>
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h3 class="mt-2 text-lg font-medium text-neutral-900">Žádné jídelny</h3>
                <p class="mt-1 text-neutral-600">Začněte přidáním první jídelny.</p>
                <div class="mt-6">
                    <x-button variant="primary" href="{{ route('canteens.create') }}">
                        Přidat jídelnu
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
                                    <a href="{{ route('canteens.index', ['sort_by' => 'name', 'sort_order' => $sortBy === 'name' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}"
                                       class="flex items-center gap-1 hover:text-primary-900 transition-colors">
                                        Název
                                        @if($sortBy === 'name')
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
                                    <a href="{{ route('canteens.index', ['sort_by' => 'location', 'sort_order' => $sortBy === 'location' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}"
                                       class="flex items-center gap-1 hover:text-primary-900 transition-colors">
                                        Umístění
                                        @if($sortBy === 'location')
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
                                    Popis
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Akce</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-neutral-200">
                            @foreach($canteens as $canteen)
                                <tr class="hover:bg-neutral-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-neutral-900">{{ $canteen->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-neutral-600">{{ $canteen->location ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-neutral-600">{{ Str::limit($canteen->description, 50) ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <x-button variant="ghost" size="sm" href="{{ route('canteens.show', $canteen) }}">
                                                Detail
                                            </x-button>
                                            <x-button variant="ghost" size="sm" href="{{ route('canteens.edit', $canteen) }}">
                                                Upravit
                                            </x-button>
                                            <form action="{{ route('canteens.destroy', $canteen) }}" method="POST"
                                                  onsubmit="return confirm('Opravdu chcete smazat tuto jídelnu?');">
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
            @foreach($canteens as $canteen)
                <x-card>
                    <div class="space-y-3">
                        <div>
                            <h3 class="text-lg font-semibold text-neutral-900">{{ $canteen->name }}</h3>
                            @if($canteen->location)
                                <p class="text-sm text-neutral-600 mt-1">📍 {{ $canteen->location }}</p>
                            @endif
                        </div>
                        @if($canteen->description)
                            <p class="text-sm text-neutral-600">{{ Str::limit($canteen->description, 100) }}</p>
                        @endif
                        <div class="flex flex-wrap gap-2 pt-2">
                            <x-button variant="ghost" size="sm" href="{{ route('canteens.show', $canteen) }}">
                                Detail
                            </x-button>
                            <x-button variant="ghost" size="sm" href="{{ route('canteens.edit', $canteen) }}">
                                Upravit
                            </x-button>
                            <form action="{{ route('canteens.destroy', $canteen) }}" method="POST"
                                  onsubmit="return confirm('Opravdu chcete smazat tuto jídelnu?');">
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
