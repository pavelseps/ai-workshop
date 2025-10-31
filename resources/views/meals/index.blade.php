@extends('layouts.app')

@section('title', 'Jídla')

@section('content')
<div class="space-y-8">
    <!-- Groovy Header -->
    <div class="bg-[var(--color-groovy-yellow)] border-chunky rounded-[var(--radius-groovy)] p-8 pattern-dots relative overflow-hidden">
        <div class="relative z-10 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <x-raccoon size="2xl" animation="wiggle" />
                <div>
                    <h1 class="text-6xl font-['Bangers'] text-[var(--color-raccoon-mask)] text-groovy-shadow">
                        Jídla
                    </h1>
                    <p class="text-xl text-[var(--color-raccoon-dark)] font-bold mt-2">
                        Seznam všech jídel
                    </p>
                </div>
            </div>
            <a href="{{ route('meals.create') }}"
               class="px-8 py-4 bg-sunset-gradient text-white text-2xl font-bold rounded-full border-4 border-[var(--color-raccoon-mask)] hover-grow hover-glow shadow-lg animate-pulse-glow">
                ✨ Přidat jídlo
            </a>
        </div>
        <x-raccoon size="xl" animation="float" class="absolute -right-4 -bottom-4 opacity-30" delay="1s" />
    </div>

    @if($meals->isEmpty())
        <!-- Empty State -->
        <div class="bg-[var(--color-groovy-orange)] border-chunky rounded-[var(--radius-groovy)] p-16 text-center">
            <x-raccoon size="2xl" animation="float" class="mx-auto mb-6 grayscale" />
            <p class="text-3xl font-bold text-white">
                Zatím nejsou žádná jídla.
            </p>
            <p class="text-xl text-[var(--color-raccoon-light)] mt-4">
                Pojďme přidat první jídlo a rozjet tu kuchyni! 🍳
            </p>
        </div>
    @else
        <!-- Groovy Table Container -->
        <div class="bg-white/90 border-chunky rounded-[var(--radius-groovy)] overflow-hidden backdrop-blur-sm">
            <table class="w-full">
                <thead>
                    <tr class="bg-[var(--color-raccoon-mask)] text-[var(--color-groovy-yellow)] border-b-4 border-[var(--color-groovy-orange)]">
                        <th class="px-6 py-4 text-left">
                            <a href="{{ route('meals.index', ['sort_by' => 'name', 'sort_direction' => $sortBy === 'name' && $sortDirection === 'asc' ? 'desc' : 'asc']) }}"
                               class="text-2xl font-bold hover:text-[var(--color-groovy-orange)] transition-colors flex items-center space-x-2 group">
                                <span>Název</span>
                                @if($sortBy === 'name')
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
                        <th class="px-6 py-4 text-left text-2xl font-bold">Popis</th>
                        <th class="px-6 py-4 text-left text-2xl font-bold">Alergeny & Ingredience</th>
                        <th class="px-6 py-4 text-left">
                            <a href="{{ route('meals.index', ['sort_by' => 'price', 'sort_direction' => $sortBy === 'price' && $sortDirection === 'asc' ? 'desc' : 'asc']) }}"
                               class="text-2xl font-bold hover:text-[var(--color-groovy-orange)] transition-colors flex items-center space-x-2 group">
                                <span>Cena</span>
                                @if($sortBy === 'price')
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
                        <th class="px-6 py-4 text-center text-2xl font-bold">Akce</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meals as $index => $meal)
                        <tr class="border-b-2 border-[var(--color-raccoon-tan)] hover:bg-[var(--color-groovy-yellow)]/30 transition-all duration-300 {{ $index % 2 === 0 ? 'bg-[var(--color-raccoon-light)]' : 'bg-white' }}">
                            <td class="px-6 py-5">
                                <span class="text-xl font-bold text-[var(--color-raccoon-mask)] flex items-center space-x-2">
                                    <span class="text-2xl">🍜</span>
                                    <span>{{ $meal->name }}</span>
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-lg text-[var(--color-raccoon-dark)]">
                                    {{ Str::limit($meal->description, 50) ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="space-y-2">
                                    @if($meal->allergens->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($meal->allergens->take(3) as $allergen)
                                                <span class="inline-flex items-center px-2 py-1 bg-[var(--color-groovy-red)] border-2 border-[var(--color-raccoon-mask)] rounded-lg text-white text-xs font-bold">
                                                    ⚠️ {{ $allergen->name }}
                                                </span>
                                            @endforeach
                                            @if($meal->allergens->count() > 3)
                                                <span class="inline-flex items-center px-2 py-1 bg-gray-400 border-2 border-[var(--color-raccoon-mask)] rounded-lg text-white text-xs font-bold">
                                                    +{{ $meal->allergens->count() - 3 }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                    @if($meal->ingredients->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($meal->ingredients->take(3) as $ingredient)
                                                <span class="inline-flex items-center px-2 py-1 bg-[var(--color-groovy-lime)] border-2 border-[var(--color-raccoon-mask)] rounded-lg text-[var(--color-raccoon-mask)] text-xs font-bold">
                                                    {{ $ingredient->name }}
                                                </span>
                                            @endforeach
                                            @if($meal->ingredients->count() > 3)
                                                <span class="inline-flex items-center px-2 py-1 bg-gray-400 border-2 border-[var(--color-raccoon-mask)] rounded-lg text-white text-xs font-bold">
                                                    +{{ $meal->ingredients->count() - 3 }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                    @if($meal->allergens->isEmpty() && $meal->ingredients->isEmpty())
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-xl font-bold text-[var(--color-groovy-orange)]">
                                    @if($meal->price)
                                        {{ number_format($meal->price, 2, ',', ' ') }} Kč
                                    @else
                                        -
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('meals.show', $meal) }}"
                                       class="px-4 py-2 bg-[var(--color-groovy-cyan)] text-[var(--color-raccoon-mask)] text-sm font-bold rounded-full border-2 border-[var(--color-raccoon-mask)] hover-grow hover:shadow-[var(--shadow-glow-cyan)] transition-all">
                                        👁️ Detail
                                    </a>
                                    <a href="{{ route('meals.edit', $meal) }}"
                                       class="px-4 py-2 bg-[var(--color-groovy-orange)] text-white text-sm font-bold rounded-full border-2 border-[var(--color-raccoon-mask)] hover-grow hover:shadow-[var(--shadow-glow-orange)] transition-all">
                                        ✏️ Upravit
                                    </a>
                                    <form action="{{ route('meals.destroy', $meal) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat toto jídlo?');" class="inline">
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
