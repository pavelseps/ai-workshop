@extends('layouts.app')

@section('title', 'Upravit jídelníček')

@section('content')
<div>
    <h1>Upravit jídelníček</h1>

    <form action="{{ route('menus.update', $menu) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="canteen_id">Jídelna *</label>
            <select name="canteen_id" id="canteen_id" required>
                <option value="">Vyberte jídelnu</option>
                @foreach($canteens as $canteen)
                    <option value="{{ $canteen->id }}" {{ old('canteen_id', $menu->canteen_id) == $canteen->id ? 'selected' : '' }}>
                        {{ $canteen->name }}
                        @if($canteen->location)
                            ({{ $canteen->location }})
                        @endif
                    </option>
                @endforeach
            </select>
            @error('canteen_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="meal_id">Jídlo *</label>
            <select name="meal_id" id="meal_id" required>
                <option value="">Vyberte jídlo</option>
                @foreach($meals as $meal)
                    <option value="{{ $meal->id }}" {{ old('meal_id', $menu->meal_id) == $meal->id ? 'selected' : '' }}>
                        {{ $meal->name }}
                        @if($meal->price)
                            - {{ number_format($meal->price, 2, ',', ' ') }} Kč
                        @endif
                    </option>
                @endforeach
            </select>
            @error('meal_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="date">Datum *</label>
            <input type="date" name="date" id="date" value="{{ old('date', $menu->date->format('Y-m-d')) }}" required>
            @error('date')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <a href="{{ route('menus.index') }}">Zrušit</a>
            <button type="submit">Uložit změny</button>
        </div>
    </form>
</div>
@endsection
