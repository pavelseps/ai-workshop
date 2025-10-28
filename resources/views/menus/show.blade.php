@extends('layouts.app')

@section('title', 'Detail jídelníčku')

@section('content')
<div>
    <a href="{{ route('menus.index') }}">&larr; Zpět na seznam</a>
    <h1>Jídelníček pro {{ $menu->date->format('d.m.Y') }}</h1>

    <h2>Informace o jídelníčku</h2>

    <div>
        <h3>Datum</h3>
        <p>
            {{ $menu->date->format('d.m.Y') }}
            ({{ $menu->date->locale('cs')->isoFormat('dddd') }})
        </p>
    </div>

    <div>
        <h3>Jídelna</h3>
        <p>
            <a href="{{ route('canteens.show', $menu->canteen) }}">{{ $menu->canteen->name }}</a>
            @if($menu->canteen->location)
                <br>
                {{ $menu->canteen->location }}
            @endif
        </p>
    </div>

    <div>
        <h3>Jídlo</h3>
        <p>
            <a href="{{ route('meals.show', $menu->meal) }}">{{ $menu->meal->name }}</a>
            @if($menu->meal->price)
                ({{ number_format($menu->meal->price, 2, ',', ' ') }} Kč)
            @endif
            @if($menu->meal->description)
                <br>
                {{ $menu->meal->description }}
            @endif
        </p>
    </div>

    <div>
        <h3>Vytvořeno</h3>
        <p>{{ $menu->created_at->format('d.m.Y H:i') }}</p>
    </div>

    <div>
        <h3>Aktualizováno</h3>
        <p>{{ $menu->updated_at->format('d.m.Y H:i') }}</p>
    </div>

    <div>
        <a href="{{ route('menus.edit', $menu) }}">Upravit</a>
        <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tento jídelníček?');">
            @csrf
            @method('DELETE')
            <button type="submit">Smazat</button>
        </form>
    </div>
</div>
@endsection
