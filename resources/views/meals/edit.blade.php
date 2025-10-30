@extends('layouts.app')

@section('title', 'Upravit jídlo')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <x-button variant="ghost" href="{{ route('meals.index') }}">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Zpět na seznam
        </x-button>
    </div>

    <div>
        <h1 class="text-3xl font-bold text-neutral-900">Upravit jídlo</h1>
        <p class="mt-1 text-neutral-600">{{ $meal->name }}</p>
    </div>

    <!-- Form Card -->
    <x-card>
        <form action="{{ route('meals.update', $meal) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <x-input
                    label="Název"
                    name="name"
                    type="text"
                    :value="old('name', $meal->name)"
                    :error="$errors->first('name')"
                    required
                    placeholder="Např. Svíčková"
                    class="md:col-span-2"
                />

                <x-input
                    label="Cena (Kč)"
                    name="price"
                    type="number"
                    step="0.01"
                    min="0"
                    :value="old('price', $meal->price)"
                    :error="$errors->first('price')"
                    placeholder="0.00"
                />
            </div>

            <x-textarea
                label="Popis"
                name="description"
                :rows="4"
                :error="$errors->first('description')"
                placeholder="Stručný popis jídla..."
            >{{ old('description', $meal->description) }}</x-textarea>

            <!-- Allergens Section -->
            <div class="border-t border-neutral-200 pt-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-neutral-700 mb-2">
                        Alergeny
                    </label>
                    <p class="text-sm text-neutral-600 mb-3">Vyberte alergeny přítomné v tomto jídle</p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($allergens as $allergen)
                        @php
                            $isChecked = in_array($allergen->id, old('allergens', $meal->allergens->pluck('id')->toArray()));
                        @endphp
                        <label class="flex items-start p-3 border border-neutral-200 rounded-lg hover:bg-neutral-50 cursor-pointer transition-colors duration-200 {{ $isChecked ? 'bg-warning-50 border-warning-300' : '' }}">
                            <input type="checkbox"
                                   name="allergens[]"
                                   value="{{ $allergen->id }}"
                                   {{ $isChecked ? 'checked' : '' }}
                                   class="mt-1 rounded border-neutral-300 text-primary-900 focus:ring-primary-500">
                            <div class="ml-3 flex-1">
                                <span class="block text-sm font-medium text-neutral-900">{{ $allergen->name }}</span>
                                <span class="block text-xs text-neutral-600 mt-0.5">{{ $allergen->description }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>

                @error('allergens')
                    <p class="mt-2 text-sm text-accent-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ingredients Section -->
            <div class="border-t border-neutral-200 pt-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-neutral-900">Suroviny</h3>
                        <p class="text-sm text-neutral-600 mt-1">Přidejte suroviny potřebné pro přípravu jídla</p>
                    </div>
                    <x-button variant="secondary" size="sm" type="button" id="add-ingredient">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Přidat surovinu
                    </x-button>
                </div>

                <div id="ingredients-container" class="space-y-3"></div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-200">
                <x-button variant="secondary" href="{{ route('meals.index') }}">
                    Zrušit
                </x-button>
                <x-button variant="primary" type="submit">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Uložit změny
                </x-button>
            </div>
        </form>
    </x-card>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const units = @json(array_map(fn($unit) => ['value' => $unit->value, 'label' => $unit->label()], $units));
    const existingIngredients = @json($meal->ingredients->map(fn($ing) => ['name' => $ing->name, 'quantity' => $ing->quantity, 'unit' => $ing->unit->value]));
    window.initIngredients(units, existingIngredients);
});
</script>
@endpush
@endsection
