@extends('layouts.app')

@section('title', 'Detail alergenu')

@section('content')
<div>
    <h1>{{ $allergen->name }}</h1>

    <div>
        <h2>Základní informace</h2>
        <dl>
            <dt>Název:</dt>
            <dd>{{ $allergen->name }}</dd>

            <dt>Kód:</dt>
            <dd><strong>{{ $allergen->code }}</strong></dd>

            <dt>Popis:</dt>
            <dd>{{ $allergen->description ?? '-' }}</dd>

            <dt>Vytvořeno:</dt>
            <dd>{{ $allergen->created_at->format('d.m.Y H:i') }}</dd>

            <dt>Aktualizováno:</dt>
            <dd>{{ $allergen->updated_at->format('d.m.Y H:i') }}</dd>
        </dl>
    </div>

    <div>
        <h2>Jídla obsahující tento alergen</h2>
        @if($allergen->meals->isEmpty())
            <p>Tento alergen zatím není přiřazen k žádnému jídlu.</p>
        @else
            <ul>
                @foreach($allergen->meals as $meal)
                    <li>
                        <a href="{{ route('meals.show', $meal) }}">{{ $meal->name }}</a>
                        @if($meal->price)
                            - {{ number_format($meal->price, 2, ',', ' ') }} Kč
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div>
        <a href="{{ route('allergens.index') }}">Zpět na seznam</a>
        <a href="{{ route('allergens.edit', $allergen) }}">Upravit</a>
        <form action="{{ route('allergens.destroy', $allergen) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tento alergen?');">
            @csrf
            @method('DELETE')
            <button type="submit">Smazat</button>
        </form>
    </div>
</div>
@endsection

