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
    row.className = 'ingredient-row';
    row.style.marginBottom = '10px';
    row.style.display = 'flex';
    row.style.gap = '10px';
    row.style.alignItems = 'center';

    // Build options for select
    let optionsHtml = '';
    units.forEach(unitOption => {
        const selected = unit === unitOption.value ? 'selected' : '';
        optionsHtml += `<option value="${unitOption.value}" ${selected}>${unitOption.value} (${unitOption.label})</option>`;
    });

    row.innerHTML = `
        <input type="text" name="ingredients[${ingredientIndex}][name]" placeholder="Název suroviny" value="${name}" required style="flex: 2;">
        <input type="number" name="ingredients[${ingredientIndex}][quantity]" placeholder="Množství" value="${quantity}" step="0.01" min="0" required style="flex: 1;">
        <select name="ingredients[${ingredientIndex}][unit]" required style="flex: 1;">
            ${optionsHtml}
        </select>
        <button type="button" class="remove-ingredient" style="padding: 5px 10px;">Odebrat</button>
    `;

    row.querySelector('.remove-ingredient').addEventListener('click', function() {
        row.remove();
    });

    container.appendChild(row);
    ingredientIndex++;
}
