@extends('layouts.app')

@section('title', 'Upravit jídelnu')

@section('content')
<div>
    <h1>Upravit jídelnu</h1>

    <form action="{{ route('canteens.update', $canteen) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Název *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $canteen->name) }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="location">Umístění</label>
            <input type="text" name="location" id="location" value="{{ old('location', $canteen->location) }}">
            @error('location')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description">Popis</label>
            <textarea name="description" id="description" rows="4">{{ old('description', $canteen->description) }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <a href="{{ route('canteens.index') }}">Zrušit</a>
            <button type="submit">Uložit změny</button>
        </div>
    </form>
</div>
@endsection
