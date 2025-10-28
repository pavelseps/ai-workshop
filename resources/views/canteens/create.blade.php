@extends('layouts.app')

@section('title', 'Přidat jídelnu')

@section('content')
<div>
    <h1>Přidat jídelnu</h1>

    <form action="{{ route('canteens.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Název *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="location">Umístění</label>
            <input type="text" name="location" id="location" value="{{ old('location') }}">
            @error('location')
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
            <a href="{{ route('canteens.index') }}">Zrušit</a>
            <button type="submit">Vytvořit jídelnu</button>
        </div>
    </form>
</div>
@endsection
