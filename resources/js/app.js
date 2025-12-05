import './bootstrap';
import { initIngredients } from './ingredients';
import { initNavbar } from './navbar';
import { initFlashMessages } from './flash-messages';

// Initialize navbar (on every page)
document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initFlashMessages();
});

// Make initIngredients available globally for meal forms
window.initIngredients = initIngredients;
