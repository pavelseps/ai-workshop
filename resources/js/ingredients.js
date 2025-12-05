let ingredientIndex = 0;

export function initIngredients(units, existingIngredients = []) {
    const addButton = document.getElementById('add-ingredient');

    if (!addButton) {
        return; // Not on a page with ingredients
    }

    addButton.addEventListener('click', function() {
        addIngredientRow(units);
    });

    // Load existing ingredients
    existingIngredients.forEach(ingredient => {
        addIngredientRow(units, ingredient.name, ingredient.quantity, ingredient.unit);
    });
}

function addIngredientRow(units, name = '', quantity = '', unit = 'ks') {
    const container = document.getElementById('ingredients-container');
    const row = document.createElement('div');
    row.className = 'ingredient-row grid grid-cols-12 gap-3 items-start p-4 bg-neutral-50 rounded-lg border border-neutral-200';

    // Build options for select
    let optionsHtml = '';
    units.forEach(unitOption => {
        const selected = unit === unitOption.value ? 'selected' : '';
        optionsHtml += `<option value="${unitOption.value}" ${selected}>${unitOption.value} (${unitOption.label})</option>`;
    });

    row.innerHTML = `
        <div class="col-span-5">
            <input type="text"
                   name="ingredients[${ingredientIndex}][name]"
                   placeholder="Název suroviny"
                   value="${name}"
                   required
                   class="block w-full px-4 py-2.5 bg-white border border-neutral-300 rounded-lg text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200">
        </div>
        <div class="col-span-3">
            <input type="number"
                   name="ingredients[${ingredientIndex}][quantity]"
                   placeholder="Množství"
                   value="${quantity}"
                   step="0.01"
                   min="0"
                   required
                   class="block w-full px-4 py-2.5 bg-white border border-neutral-300 rounded-lg text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200">
        </div>
        <div class="col-span-3">
            <select name="ingredients[${ingredientIndex}][unit]"
                    required
                    class="block w-full pl-4 pr-10 py-2.5 bg-white border border-neutral-300 rounded-lg text-neutral-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.5rem] bg-[right_0.5rem_center] bg-no-repeat">
                ${optionsHtml}
            </select>
        </div>
        <div class="col-span-1 flex items-center justify-center">
            <button type="button"
                    class="remove-ingredient p-2 text-accent-600 hover:text-accent-700 hover:bg-accent-50 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
    `;

    row.querySelector('.remove-ingredient').addEventListener('click', function() {
        row.remove();
    });

    container.appendChild(row);
    ingredientIndex++;
}
