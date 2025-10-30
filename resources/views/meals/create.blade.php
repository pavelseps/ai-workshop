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
            <label for="allergens">Alergeny</label>
            <select name="allergens[]" id="allergens" multiple size="5">
                @foreach($allergens as $allergen)
                    <option value="{{ $allergen->id }}" {{ in_array($allergen->id, old('allergens', [])) ? 'selected' : '' }}>
                        {{ $allergen->name }}
                    </option>
                @endforeach
            </select>
            <p style="font-size: 0.875rem; color: #666;">Držte Ctrl (Cmd na Macu) pro výběr více alergenů</p>
            @error('allergens')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <h3>Suroviny</h3>
            <div id="ingredients-container"></div>
            <button type="button" id="add-ingredient">Přidat surovinu</button>
        </div>

        <div>
            <a href="{{ route('meals.index') }}">Zrušit</a>
            <button type="submit">Vytvořit jídlo</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const units = @json(array_map(fn($unit) => ['value' => $unit->value, 'label' => $unit->label()], $units));
    window.initIngredients(units, []);
});
</script>
@endpush
@endsection
