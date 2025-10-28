@extends('layouts.app')

@section('title', 'Jídla')

@section('content')
<div>
    <h1>Jídla</h1>
    <p>Seznam všech jídel</p>
    <a href="{{ route('meals.create') }}">Přidat jídlo</a>

    @if($meals->isEmpty())
        <p>Zatím nejsou žádná jídla.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('meals.index', ['rendezes_szerint' => 'name', 'rendezes_sorrend' => $rendezesszerint === 'name' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}">
                            Název
                            @if($rendezesszerint === 'name')
                                @if($rendezesSorrend === 'novekvo')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th>Popis</th>
                    <th>
                        <a href="{{ route('meals.index', ['rendezes_szerint' => 'price', 'rendezes_sorrend' => $rendezesszerint === 'price' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}">
                            Cena
                            @if($rendezesszerint === 'price')
                                @if($rendezesSorrend === 'novekvo')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th>Akce</th>
                </tr>
            </thead>
            <tbody>
                @foreach($meals as $meal)
                    <tr>
                        <td>{{ $meal->name }}</td>
                        <td>{{ Str::limit($meal->description, 50) ?? '-' }}</td>
                        <td>
                            @if($meal->price)
                                {{ number_format($meal->price, 2, ',', ' ') }} Kč
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('meals.show', $meal) }}">Detail</a>
                            <a href="{{ route('meals.edit', $meal) }}">Upravit</a>
                            <form action="{{ route('meals.destroy', $meal) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat toto jídlo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Smazat</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
