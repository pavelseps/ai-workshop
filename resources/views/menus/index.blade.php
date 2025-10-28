@extends('layouts.app')

@section('title', 'Jídelníčky')

@section('content')
<div>
    <h1>Jídelníčky</h1>
    <p>Seznam všech jídelníčků</p>
    <a href="{{ route('menus.create') }}">Přidat jídelníček</a>

    @if($menus->isEmpty())
        <p>Zatím nejsou žádné jídelníčky.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('menus.index', ['rendezes_szerint' => 'date', 'rendezes_sorrend' => $rendezesszerint === 'date' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}">
                            Datum
                            @if($rendezesszerint === 'date')
                                @if($rendezesSorrend === 'novekvo')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th>Jídelna</th>
                    <th>Jídlo</th>
                    <th>Cena</th>
                    <th>Akce</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $menu)
                    <tr>
                        <td>
                            {{ $menu->date->format('d.m.Y') }}
                            <br>
                            {{ $menu->date->locale('cs')->isoFormat('dddd') }}
                        </td>
                        <td>
                            {{ $menu->canteen->name }}
                            @if($menu->canteen->location)
                                <br>
                                {{ $menu->canteen->location }}
                            @endif
                        </td>
                        <td>{{ $menu->meal->name }}</td>
                        <td>
                            @if($menu->meal->price)
                                {{ number_format($menu->meal->price, 2, ',', ' ') }} Kč
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('menus.show', $menu) }}">Detail</a>
                            <a href="{{ route('menus.edit', $menu) }}">Upravit</a>
                            <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Opravdu chcete smazat tento jídelníček?');">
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
