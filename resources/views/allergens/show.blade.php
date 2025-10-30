@extends('layouts.app')

@section('title', 'Detail alergenu')

@section('content')
<div>
    <a href="{{ route('allergens.index') }}">&larr; Zpět na seznam</a>
    <h1>{{ $allergen->name }}</h1>

    <h2>Informace o alergenu</h2>

    <div>
        <h3>Název</h3>
        <p>{{ $allergen->name }}</p>
    </div>

    <div>
        <h3>Popis</h3>
        <p>{{ $allergen->description ?? 'Není zadán žádný popis' }}</p>
    </div>

    <div>
        <h3>Vytvořeno</h3>
        <p>{{ $allergen->created_at->format('d.m.Y H:i') }}</p>
    </div>

    <div>
        <h3>Aktualizováno</h3>
        <p>{{ $allergen->updated_at->format('d.m.Y H:i') }}</p>
    </div>

    <div>
        <a href="{{ route('allergens.edit', $allergen) }}">Upravit</a>
        <form action="{{ route('allergens.destroy', $allergen) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tento alergen?');">
            @csrf
            @method('DELETE')
            <button type="submit">Smazat</button>
        </form>
    </div>
</div>
@endsection
