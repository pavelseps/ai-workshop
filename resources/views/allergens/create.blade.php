@extends('layouts.app')

@section('title', 'Přidat alergen')

@section('content')
<div>
    <h1>Přidat alergen</h1>

    <form action="{{ route('allergens.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Název *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="code">Kód *</label>
            <input type="text" name="code" id="code" value="{{ old('code') }}" required maxlength="10" placeholder="např. A1, A2, A3...">
            <small>Unikátní kód alergenu (max 10 znaků)</small>
            @error('code')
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
            <a href="{{ route('allergens.index') }}">Zrušit</a>
            <button type="submit">Vytvořit alergen</button>
        </div>
    </form>
</div>
@endsection

