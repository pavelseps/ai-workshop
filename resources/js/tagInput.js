/**
 * Groovy Tag Input Component
 * Allows users to add and remove tags dynamically
 */
export function initializeTagInput() {
    document.querySelectorAll('[data-tag-input]').forEach(container => {
        const input = container.querySelector('[data-tag-input-field]');
        const hiddenInputsContainer = container.querySelector('[data-tag-hidden-inputs]');
        const tagsContainer = container.querySelector('[data-tags-container]');
        const inputName = container.dataset.tagInput;

        // Load existing tags from hidden inputs
        const existingTags = Array.from(hiddenInputsContainer.querySelectorAll('input'))
            .map(inp => inp.value)
            .filter(val => val);

        existingTags.forEach(tag => addTag(tag));

        // Add tag on Enter key
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const value = input.value.trim();
                if (value && !hasTag(value)) {
                    addTag(value);
                    input.value = '';
                }
            }
        });

        // Add tag on blur (when user clicks away)
        input.addEventListener('blur', () => {
            const value = input.value.trim();
            if (value && !hasTag(value)) {
                addTag(value);
                input.value = '';
            }
        });

        function hasTag(value) {
            return Array.from(hiddenInputsContainer.querySelectorAll('input'))
                .some(inp => inp.value === value);
        }

        function addTag(value) {
            // Create hidden input
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = `${inputName}[]`;
            hiddenInput.value = value;
            hiddenInputsContainer.appendChild(hiddenInput);

            // Create tag element
            const tag = document.createElement('div');
            tag.className = 'inline-flex items-center gap-2 px-4 py-2 bg-[var(--color-groovy-yellow)] border-4 border-[var(--color-raccoon-mask)] rounded-[var(--radius-groovy)] shadow-[var(--shadow-glow-yellow)] transition-all duration-300 hover:shadow-[var(--shadow-glow-orange)] hover:scale-105';
            tag.innerHTML = `
                <span class="font-semibold text-[var(--color-raccoon-mask)]">${escapeHtml(value)}</span>
                <button type="button" class="text-[var(--color-raccoon-mask)] hover:text-[var(--color-groovy-red)] font-bold text-xl transition-colors duration-200" data-remove-tag>
                    ×
                </button>
            `;

            tagsContainer.appendChild(tag);

            // Remove tag on button click
            tag.querySelector('[data-remove-tag]').addEventListener('click', () => {
                tag.remove();
                hiddenInput.remove();
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    });
}

// Auto-initialize on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeTagInput);
} else {
    initializeTagInput();
}
