@extends('layouts.app')

@section('title', 'Přidat jídlo')

@section('content')
<div>
    <h1>Přidat jídlo</h1>

    <form action="{{ route('meals.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Název *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description">Popis</label>
            <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="price">Cena (Kč)</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}" step="0.01" min="0">
            @error('price')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <a href="{{ route('meals.index') }}">Zrušit</a>
            <button type="submit">Vytvořit jídlo</button>
        </div>
    </form>
</div>
@endsection
