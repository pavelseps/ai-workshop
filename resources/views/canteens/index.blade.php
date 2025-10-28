@extends('layouts.app')

@section('title', 'Jídelny')

@section('content')
<div>
    <h1>Jídelny</h1>
    <p>Seznam všech jídelen</p>
    <a href="{{ route('canteens.create') }}">Přidat jídelnu</a>

    @if($canteens->isEmpty())
        <p>Zatím nejsou žádné jídelny.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('canteens.index', ['rendezes_szerint' => 'name', 'rendezes_sorrend' => $rendezesszerint === 'name' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}">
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
                    <th>
                        <a href="{{ route('canteens.index', ['rendezes_szerint' => 'location', 'rendezes_sorrend' => $rendezesszerint === 'location' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}">
                            Umístění
                            @if($rendezesszerint === 'location')
                                @if($rendezesSorrend === 'novekvo')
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
                @foreach($canteens as $canteen)
                    <tr>
                        <td>{{ $canteen->name }}</td>
                        <td>{{ $canteen->location ?? '-' }}</td>
                        <td>{{ Str::limit($canteen->description, 50) ?? '-' }}</td>
                        <td>
                            <a href="{{ route('canteens.show', $canteen) }}">Detail</a>
                            <a href="{{ route('canteens.edit', $canteen) }}">Upravit</a>
                            <form action="{{ route('canteens.destroy', $canteen) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tuto jídelnu?');">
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
