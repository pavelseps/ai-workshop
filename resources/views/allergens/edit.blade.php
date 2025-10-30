@extends('layouts.app')

@section('title', 'Upravit alergen')

@section('content')
<div>
    <h1>Upravit alergen</h1>

    <form action="{{ route('allergens.update', $allergen) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Název *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $allergen->name) }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description">Popis</label>
            <textarea name="description" id="description" rows="4">{{ old('description', $allergen->description) }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <a href="{{ route('allergens.index') }}">Zrušit</a>
            <button type="submit">Uložit změny</button>
        </div>
    </form>
</div>
@endsection
