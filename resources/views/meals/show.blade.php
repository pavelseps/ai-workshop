@extends('layouts.app')

@section('title', 'Detail jídla')

@section('content')
<div>
    <a href="{{ route('meals.index') }}">&larr; Zpět na seznam</a>
    <h1>{{ $meal->name }}</h1>

    <h2>Informace o jídle</h2>

    <div>
        <h3>Název</h3>
        <p>{{ $meal->name }}</p>
    </div>

    <div>
        <h3>Cena</h3>
        <p>
            @if($meal->price)
                {{ number_format($meal->price, 2, ',', ' ') }} Kč
            @else
                Není zadána
            @endif
        </p>
    </div>

    <div>
        <h3>Popis</h3>
        <p>{{ $meal->description ?? 'Není zadán žádný popis' }}</p>
    </div>

    <div>
        <h3>Alergeny</h3>
        @if($meal->allergens->isNotEmpty())
            <ul>
                @foreach($meal->allergens as $allergen)
                    <li>{{ $allergen->name }} - {{ $allergen->description }}</li>
                @endforeach
            </ul>
        @else
            <p>Žádné alergeny</p>
        @endif
    </div>

    <div>
        <h3>Suroviny</h3>
        @if($meal->ingredients->isNotEmpty())
            <ul>
                @foreach($meal->ingredients as $ingredient)
                    <li>{{ $ingredient->name }} - {{ $ingredient->quantity }} {{ $ingredient->unit->value }}</li>
                @endforeach
            </ul>
        @else
            <p>Žádné suroviny</p>
        @endif
    </div>

    <div>
        <h3>Vytvořeno</h3>
        <p>{{ $meal->created_at->format('d.m.Y H:i') }}</p>
    </div>

    <div>
        <h3>Aktualizováno</h3>
        <p>{{ $meal->updated_at->format('d.m.Y H:i') }}</p>
    </div>

    <div>
        <a href="{{ route('meals.edit', $meal) }}">Upravit</a>
        <form action="{{ route('meals.destroy', $meal) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat toto jídlo?');">
            @csrf
            @method('DELETE')
            <button type="submit">Smazat</button>
        </form>
    </div>
</div>
@endsection
