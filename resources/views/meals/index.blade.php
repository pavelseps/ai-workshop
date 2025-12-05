@extends('layouts.app')

@section('title', 'Jídla')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-neutral-900">Jídla</h1>
            <p class="mt-1 text-neutral-600">Seznam všech jídel</p>
        </div>
        <x-button variant="primary" href="{{ route('meals.create') }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Přidat jídlo
        </x-button>
    </div>

    @if($meals->isEmpty())
        <x-card>
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <h3 class="mt-2 text-lg font-medium text-neutral-900">Žádná jídla</h3>
                <p class="mt-1 text-neutral-600">Začněte přidáním prvního jídla.</p>
                <div class="mt-6">
                    <x-button variant="primary" href="{{ route('meals.create') }}">
                        Přidat jídlo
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
                                    <a href="{{ route('meals.index', ['sort_by' => 'name', 'sort_order' => $sortBy === 'name' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}"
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
                                    Popis
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">
                                    <a href="{{ route('meals.index', ['sort_by' => 'price', 'sort_order' => $sortBy === 'price' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}"
                                       class="flex items-center gap-1 hover:text-primary-900 transition-colors">
                                        Cena
                                        @if($sortBy === 'price')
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
                                    Alergeny
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Akce</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-neutral-200">
                            @foreach($meals as $meal)
                                <tr class="hover:bg-neutral-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-neutral-900">{{ $meal->name }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-neutral-600">{{ Str::limit($meal->description, 50) ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-neutral-900 font-semibold">
                                            @if($meal->price)
                                                {{ number_format($meal->price, 2, ',', ' ') }} Kč
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($meal->allergens->isNotEmpty())
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($meal->allergens->take(3) as $allergen)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-warning-100 text-warning-800">
                                                        {{ $allergen->name }}
                                                    </span>
                                                @endforeach
                                                @if($meal->allergens->count() > 3)
                                                    <span class="text-xs text-neutral-500">+{{ $meal->allergens->count() - 3 }} další</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-sm text-neutral-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <x-button variant="ghost" size="sm" href="{{ route('meals.show', $meal) }}">
                                                Detail
                                            </x-button>
                                            <x-button variant="ghost" size="sm" href="{{ route('meals.edit', $meal) }}">
                                                Upravit
                                            </x-button>
                                            <form action="{{ route('meals.destroy', $meal) }}" method="POST"
                                                  onsubmit="return confirm('Opravdu chcete smazat toto jídlo?');">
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
            @foreach($meals as $meal)
                <x-card>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-neutral-900">{{ $meal->name }}</h3>
                                @if($meal->price)
                                    <p class="text-base font-bold text-primary-900 mt-1">
                                        {{ number_format($meal->price, 2, ',', ' ') }} Kč
                                    </p>
                                @endif
                            </div>
                        </div>
                        @if($meal->description)
                            <p class="text-sm text-neutral-600">{{ Str::limit($meal->description, 100) }}</p>
                        @endif
                        @if($meal->allergens->isNotEmpty())
                            <div class="flex flex-wrap gap-1">
                                @foreach($meal->allergens as $allergen)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-warning-100 text-warning-800">
                                        {{ $allergen->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                        <div class="flex flex-wrap gap-2 pt-2">
                            <x-button variant="ghost" size="sm" href="{{ route('meals.show', $meal) }}">
                                Detail
                            </x-button>
                            <x-button variant="ghost" size="sm" href="{{ route('meals.edit', $meal) }}">
                                Upravit
                            </x-button>
                            <form action="{{ route('meals.destroy', $meal) }}" method="POST"
                                  onsubmit="return confirm('Opravdu chcete smazat toto jídlo?');">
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
