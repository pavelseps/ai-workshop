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
                        <a href="{{ route('meals.index', ['sort_by' => 'name', 'sort_order' => $sortBy === 'name' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
                            Název
                            @if($sortBy === 'name')
                                @if($sortOrder === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th>Popis</th>
                    <th>
                        <a href="{{ route('meals.index', ['sort_by' => 'price', 'sort_order' => $sortBy === 'price' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
                            Cena
                            @if($sortBy === 'price')
                                @if($sortOrder === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th>Alergeny</th>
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
                            @if($meal->allergens->isNotEmpty())
                                {{ $meal->allergens->pluck('name')->join(', ') }}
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
