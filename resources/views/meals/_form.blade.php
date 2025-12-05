@php
    $isEdit = isset($meal);
@endphp

<div class="mb-4">
    <label for="name" class="block text-sm font-medium mb-1">Název *</label>
    <input type="text" name="name" id="name" value="{{ old('name', $meal->name ?? '') }}" required class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    </div>

<div class="mb-4">
    <label for="description" class="block text-sm font-medium mb-1">Popis</label>
    <textarea name="description" id="description" rows="4" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('description', $meal->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-6">
    <label for="price" class="block text-sm font-medium mb-1">Cena (Kč)</label>
    <input type="number" name="price" id="price" value="{{ old('price', $meal->price ?? '') }}" step="0.01" min="0" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
    @error('price')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium mb-2">Alergeny</label>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
        @php
            $selectedAllergens = old('allergens', $isEdit ? $meal->allergens->pluck('id')->all() : []);
        @endphp
        @foreach($allergens as $allergen)
            <label class="flex items-center gap-2 border border-[#e3e3e0] rounded-sm px-3 py-2">
                <input type="checkbox" name="allergens[]" value="{{ $allergen->id }}" class="h-4 w-4" {{ in_array($allergen->id, $selectedAllergens) ? 'checked' : '' }}>
                <span class="text-sm">{{ $allergen->number }} — {{ $allergen->description }}</span>
            </label>
        @endforeach
    </div>
    @error('allergens')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    @error('allergens.*')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium mb-2">Ingredience</label>
    <div id="ingredient-autocomplete" class="relative">
        <div class="flex flex-wrap gap-2 mb-2" id="ingredient-chips"></div>
        <input type="text" id="ingredient-input" placeholder="Začněte psát pro vyhledávání..." class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500" autocomplete="off">
        <div id="ingredient-suggestions" class="absolute z-10 mt-1 w-full bg-white border border-[#e3e3e0] rounded-sm shadow-sm hidden max-h-64 overflow-auto"></div>
    </div>
    @error('ingredients')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    @error('ingredients.*')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    <p class="text-xs text-[#706f6c] mt-1">Vybrané ingredience se zobrazí jako štítky a uloží se s jídlem.</p>
</div>

@php
    $initialIngredientIds = old('ingredients', $isEdit ? ($meal->ingredients->pluck('id')->all()) : []);
    $initialIngredientItems = [];
    if ($isEdit) {
        foreach (($meal->ingredients ?? []) as $i) {
            $initialIngredientItems[] = ['id' => $i->id, 'name' => $i->name];
        }
    }
@endphp

<div id="ingredient-initial">
    @foreach($initialIngredientIds as $id)
        <input type="hidden" name="ingredients[]" value="{{ $id }}">
    @endforeach
    <div class="flex flex-wrap gap-2 mb-2" aria-hidden="true">
        @foreach($initialIngredientItems as $it)
            <span class="inline-flex items-center gap-2 px-2 py-1 bg-[#f5f5f4] border border-[#e3e3e0] rounded-full text-sm" data-ingredient-id="{{ $it['id'] }}">
                <span data-ingredient-name>{{ $it['name'] }}</span>
                <button type="button" aria-label="Odebrat" class="ml-1 text-[#9b9a97] hover:text-[#1b1b18]">&times;</button>
            </span>
        @endforeach
    </div>
</div>


