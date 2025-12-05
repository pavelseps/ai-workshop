@extends('layouts.app')

@section('title', 'Jídelníčky')

@section('content')
<div class="space-y-8">
    <!-- Groovy Header -->
    <div class="bg-[var(--color-groovy-purple)] border-chunky rounded-[var(--radius-groovy)] p-8 pattern-waves relative overflow-hidden">
        <div class="relative z-10 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <x-raccoon size="2xl" animation="wiggle" />
                <div>
                    <h1 class="text-6xl font-['Bangers'] text-white text-groovy-shadow">
                        Jídelníčky
                    </h1>
                    <p class="text-xl text-[var(--color-raccoon-light)] font-bold mt-2">
                        Seznam všech jídelníčků
                    </p>
                </div>
            </div>
            <a href="{{ route('menus.create') }}"
               class="px-8 py-4 bg-sunset-gradient text-white text-2xl font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover-glow shadow-lg animate-pulse-glow">
                ✨ Přidat jídelníček
            </a>
        </div>
        <x-raccoon size="xl" animation="float" class="absolute -right-4 -bottom-4 opacity-30" delay="1s" />
    </div>

    @if($menus->isEmpty())
        <!-- Empty State -->
        <div class="bg-[var(--color-groovy-cyan)] border-chunky rounded-[var(--radius-groovy)] p-16 text-center">
            <x-raccoon size="2xl" animation="float" class="mx-auto mb-6 grayscale" />
            <p class="text-3xl font-bold text-[var(--color-raccoon-mask)]">
                Zatím nejsou žádné jídelníčky.
            </p>
            <p class="text-xl text-[var(--color-raccoon-dark)] mt-4">
                Pojďme naplánovat první menu! 📅
            </p>
        </div>
    @else
        <!-- Groovy Table Container -->
        <div class="bg-white/90 border-chunky rounded-[var(--radius-groovy)] overflow-hidden backdrop-blur-sm">
            <table class="w-full">
                <thead>
                    <tr class="bg-[var(--color-raccoon-mask)] text-[var(--color-groovy-yellow)] border-b-4 border-[var(--color-groovy-orange)]">
                        <th class="px-6 py-4 text-left">
                            <a href="{{ route('menus.index', ['sort_by' => 'date', 'sort_direction' => $sortBy === 'date' && $sortDirection === 'asc' ? 'desc' : 'asc']) }}"
                               class="text-2xl font-bold hover:text-[var(--color-groovy-orange)] transition-colors flex items-center space-x-2 group">
                                <span>Datum</span>
                                @if($sortBy === 'date')
                                    <span class="text-3xl animate-bounce">
                                        @if($sortDirection === 'asc')
                                            ↑
                                        @else
                                            ↓
                                        @endif
                                    </span>
                                @else
                                    <span class="text-xl opacity-50 group-hover:opacity-100 transition-opacity">⇅</span>
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-4 text-left text-2xl font-bold">Jídelna</th>
                        <th class="px-6 py-4 text-left text-2xl font-bold">Jídlo</th>
                        <th class="px-6 py-4 text-left text-2xl font-bold">Cena</th>
                        <th class="px-6 py-4 text-center text-2xl font-bold">Akce</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $index => $menu)
                        <tr class="border-b-2 border-[var(--color-raccoon-tan)] hover:bg-[var(--color-groovy-purple)]/20 transition-all duration-300 {{ $index % 2 === 0 ? 'bg-[var(--color-raccoon-light)]' : 'bg-white' }}">
                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-2">
                                    <span class="text-2xl">📅</span>
                                    <div>
                                        <span class="text-xl font-bold text-[var(--color-raccoon-mask)] block">
                                            {{ $menu->date->format('d.m.Y') }}
                                        </span>
                                        <span class="text-sm text-[var(--color-groovy-purple)] font-bold uppercase">
                                            {{ $menu->date->locale('cs')->isoFormat('dddd') }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-2">
                                    <span class="text-2xl">🏢</span>
                                    <div>
                                        <span class="text-lg font-bold text-[var(--color-raccoon-mask)] block">
                                            {{ $menu->canteen->name }}
                                        </span>
                                        @if($menu->canteen->location)
                                            <span class="text-sm text-[var(--color-raccoon-dark)]">
                                                {{ $menu->canteen->location }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-lg font-bold text-[var(--color-raccoon-mask)] flex items-center space-x-2">
                                    <span class="text-2xl">🍜</span>
                                    <span>{{ $menu->meal->name }}</span>
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-xl font-bold text-[var(--color-groovy-orange)]">
                                    @if($menu->meal->price)
                                        {{ number_format($menu->meal->price, 2, ',', ' ') }} Kč
                                    @else
                                        -
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('menus.show', $menu) }}"
                                       class="px-4 py-2 bg-[var(--color-groovy-cyan)] text-[var(--color-raccoon-mask)] text-sm font-bold rounded-full border-2 border-[var(--color-raccoon-mask)] hover-grow hover:shadow-[var(--shadow-glow-cyan)] transition-all">
                                        👁️ Detail
                                    </a>
                                    <a href="{{ route('menus.edit', $menu) }}"
                                       class="px-4 py-2 bg-[var(--color-groovy-orange)] text-white text-sm font-bold rounded-full border-2 border-[var(--color-raccoon-mask)] hover-grow hover:shadow-[var(--shadow-glow-orange)] transition-all">
                                        ✏️ Upravit
                                    </a>
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tento jídelníček?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-4 py-2 bg-[var(--color-groovy-pink)] text-white text-sm font-bold rounded-full border-2 border-[var(--color-raccoon-mask)] hover-grow hover:shadow-[var(--shadow-glow-pink)] transition-all">
                                            🗑️ Smazat
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Decorative Raccoon -->
        <div class="flex justify-center mt-8">
            <x-raccoon size="lg" animation="float" />
        </div>
    @endif
</div>
@endsection
