@extends('layouts.app')

@section('title', 'Detail alergenu')

@section('content')
<div class="animate-fade-in-up max-w-4xl mx-auto">
    <a href="{{ route('allergens.index') }}" class="inline-flex items-center space-x-2 text-white hover:text-gray-100 font-medium mb-6 glass-button px-4 py-2 rounded-lg transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>Zpět na seznam</span>
    </a>

    <div class="glass-card rounded-3xl p-8 mb-6">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-4xl font-bold gradient-text mb-2">{{ $allergen->name }}</h1>
                <p class="text-gray-600 text-lg">Detail alergenu</p>
            </div>
            <div class="bg-gradient-to-r from-orange-400 to-red-500 text-white px-6 py-3 rounded-2xl shadow-lg">
                <div class="text-sm font-semibold opacity-90">Kód</div>
                <div class="text-2xl font-bold">{{ $allergen->code }}</div>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-3xl p-6 mb-6">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Popis</h3>
        </div>
        <p class="text-gray-700 leading-relaxed">{{ $allergen->description ?? 'Není zadán žádný popis' }}</p>
    </div>

    <div class="glass-card rounded-3xl p-6 mb-6">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Jídla obsahující tento alergen</h3>
        </div>
        @if($allergen->meals->isEmpty())
            <p class="text-gray-500 italic">Tento alergen zatím není přiřazen k žádnému jídlu.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($allergen->meals as $meal)
                    <a href="{{ route('meals.show', $meal) }}"
                        class="flex items-center justify-between px-4 py-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <span class="text-gray-900 font-medium">{{ $meal->name }}</span>
                        @if($meal->price)
                            <span class="text-green-600 font-semibold">{{ number_format($meal->price, 2, ',', ' ') }} Kč</span>
                        @endif
                    </a>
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
                <p class="text-gray-900 font-medium">{{ $allergen->created_at->format('d.m.Y H:i') }}</p>
            </div>
            <div>
                <div class="flex items-center space-x-2 text-gray-600 mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span class="text-sm font-semibold">Aktualizováno</span>
                </div>
                <p class="text-gray-900 font-medium">{{ $allergen->updated_at->format('d.m.Y H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-3xl p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900">Akce</h3>
            <div class="flex items-center space-x-3">
                <a href="{{ route('allergens.edit', $allergen) }}"
                    class="inline-flex items-center px-6 py-3 bg-purple-500 hover:bg-purple-600 text-white rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Upravit
                </a>
                <form action="{{ route('allergens.destroy', $allergen) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tento alergen?');" class="inline">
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

