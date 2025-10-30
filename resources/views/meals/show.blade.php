@extends('layouts.app')

@section('title', 'Detail jídla')

@section('content')
<div class="animate-fade-in-up max-w-4xl mx-auto">
    <a href="{{ route('meals.index') }}" class="inline-flex items-center space-x-2 text-white hover:text-gray-100 font-medium mb-6 glass-button px-4 py-2 rounded-lg transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>Zpět na seznam</span>
    </a>

    <div class="glass-card rounded-3xl p-8 mb-6">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-4xl font-bold gradient-text mb-2">{{ $meal->name }}</h1>
                <p class="text-gray-600 text-lg">Detail jídla</p>
            </div>
            @if($meal->price)
                <div class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-6 py-3 rounded-2xl shadow-lg">
                    <div class="text-sm font-semibold opacity-90">Cena</div>
                    <div class="text-2xl font-bold">{{ number_format($meal->price, 2, ',', ' ') }} Kč</div>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="glass-card rounded-3xl p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Popis</h3>
            </div>
            <p class="text-gray-700 leading-relaxed">{{ $meal->description ?? 'Není zadán žádný popis' }}</p>
        </div>

        <div class="glass-card rounded-3xl p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Alergeny</h3>
            </div>
            @if($meal->allergens->isEmpty())
                <p class="text-gray-500 italic">Žádné alergeny nejsou přiřazeny</p>
            @else
                <div class="flex flex-wrap gap-2">
                    @foreach($meal->allergens as $allergen)
                        <a href="{{ route('allergens.show', $allergen) }}"
                            class="inline-flex items-center px-3 py-2 rounded-full text-sm font-semibold bg-orange-100 text-orange-800 hover:bg-orange-200 transition-all transform hover:scale-105">
                            {{ $allergen->name }} ({{ $allergen->code }})
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="glass-card rounded-3xl p-6 mb-6">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Ingredience</h3>
        </div>
        @if($meal->ingredients->isEmpty())
            <p class="text-gray-500 italic">Žádné ingredience nejsou přiřazeny</p>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($meal->ingredients as $ingredient)
                    <div class="flex items-center space-x-2 px-4 py-2 bg-green-50 rounded-lg">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-gray-700 font-medium">{{ $ingredient->name }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="glass-card rounded-3xl p-6 mb-6">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <div class="flex items-center space-x-2 text-gray-600 mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-semibold">Vytvořeno</span>
                </div>
                <p class="text-gray-900 font-medium">{{ $meal->created_at->format('d.m.Y H:i') }}</p>
            </div>
            <div>
                <div class="flex items-center space-x-2 text-gray-600 mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span class="text-sm font-semibold">Aktualizováno</span>
                </div>
                <p class="text-gray-900 font-medium">{{ $meal->updated_at->format('d.m.Y H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-3xl p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900">Akce</h3>
            <div class="flex items-center space-x-3">
                <a href="{{ route('meals.edit', $meal) }}"
                    class="inline-flex items-center px-6 py-3 bg-purple-500 hover:bg-purple-600 text-white rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Upravit
                </a>
                <form action="{{ route('meals.destroy', $meal) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat toto jídlo?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Smazat
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
