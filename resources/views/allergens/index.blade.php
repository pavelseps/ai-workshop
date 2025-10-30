@extends('layouts.app')

@section('title', 'Alergeny')

@section('content')
<div>
    <h1>Alergeny</h1>
    <p>Seznam všech alergenů</p>
    <a href="{{ route('allergens.create') }}">Přidat alergen</a>

    @if($allergens->isEmpty())
        <p>Zatím nejsou žádné alergeny.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('allergens.index', ['sort_by' => 'name', 'sort_order' => $sortBy === 'name' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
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
                    <th>Akce</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allergens as $allergen)
                    <tr>
                        <td>{{ $allergen->name }}</td>
                        <td>{{ Str::limit($allergen->description, 50) ?? '-' }}</td>
                        <td>
                            <a href="{{ route('allergens.show', $allergen) }}">Detail</a>
                            <a href="{{ route('allergens.edit', $allergen) }}">Upravit</a>
                            <form action="{{ route('allergens.destroy', $allergen) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tento alergen?');">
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
