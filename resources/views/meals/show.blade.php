@extends('layouts.app')

@section('title', 'Detail jídla')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('meals.index') }}" class="inline-block mb-4 text-sm text-[#706f6c] hover:underline">&larr; Zpět na seznam</a>
    <h1 class="text-2xl font-semibold mb-1">{{ $meal->name }}</h1>
    <p class="text-[#706f6c] mb-4">Informace o jídle</p>

    <div class="rounded-sm border border-[#e3e3e0] bg-white p-4 space-y-4 mb-6">
        <div>
            <div class="text-sm text-[#706f6c]">Název</div>
            <div class="text-base">{{ $meal->name }}</div>
        </div>
        <div>
            <div class="text-sm text-[#706f6c]">Cena</div>
            <div class="text-base">
                @if($meal->price)
                    {{ number_format($meal->price, 2, ',', ' ') }} Kč
                @else
                    Není zadána
                @endif
            </div>
        </div>
        <div>
            <div class="text-sm text-[#706f6c]">Popis</div>
            <div class="text-base whitespace-pre-line">{{ $meal->description ?? 'Není zadán žádný popis' }}</div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <div class="text-sm text-[#706f6c]">Vytvořeno</div>
                <div class="text-base">{{ $meal->created_at->format('d.m.Y H:i') }}</div>
            </div>
            <div>
                <div class="text-sm text-[#706f6c]">Aktualizováno</div>
                <div class="text-base">{{ $meal->updated_at->format('d.m.Y H:i') }}</div>
            </div>
        </div>
    </div>

    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-2">Ingredience</h2>
        @php $ingredients = $meal->ingredients ?? collect(); @endphp
        @if($ingredients->isEmpty())
            <p class="text-[#706f6c]">Žádné ingredience.</p>
        @else
            <div class="flex flex-wrap gap-2">
                @foreach($ingredients as $ingredient)
                    <span class="inline-flex items-center gap-2 px-2 py-1 bg-[#f5f5f4] border border-[#e3e3e0] rounded-full text-sm">
                        <span>{{ $ingredient->name }}</span>
                    </span>
                @endforeach
            </div>
        @endif
    </div>

    <div class="flex gap-2">
        <a href="{{ route('meals.edit', $meal) }}" class="px-3 py-2 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">Upravit</a>
        <form action="{{ route('meals.destroy', $meal) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat toto jídlo?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded-sm hover:bg-red-700">Smazat</button>
        </form>
    </div>


</div>
@endsection
