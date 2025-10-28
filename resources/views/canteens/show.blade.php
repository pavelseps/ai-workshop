@extends('layouts.app')

@section('title', 'Detail jídelny')

@section('content')
<div>
    <a href="{{ route('canteens.index') }}">&larr; Zpět na seznam</a>
    <h1>{{ $canteen->name }}</h1>

    <h2>Informace o jídelně</h2>

    <div>
        <h3>Název</h3>
        <p>{{ $canteen->name }}</p>
    </div>

    <div>
        <h3>Umístění</h3>
        <p>{{ $canteen->location ?? 'Není zadáno' }}</p>
    </div>

    <div>
        <h3>Popis</h3>
        <p>{{ $canteen->description ?? 'Není zadán žádný popis' }}</p>
    </div>

    <div>
        <h3>Vytvořeno</h3>
        <p>{{ $canteen->created_at->format('d.m.Y H:i') }}</p>
    </div>

    <div>
        <h3>Aktualizováno</h3>
        <p>{{ $canteen->updated_at->format('d.m.Y H:i') }}</p>
    </div>

    <div>
        <a href="{{ route('canteens.edit', $canteen) }}">Upravit</a>
        <form action="{{ route('canteens.destroy', $canteen) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tuto jídelnu?');">
            @csrf
            @method('DELETE')
            <button type="submit">Smazat</button>
        </form>
    </div>
</div>
@endsection
