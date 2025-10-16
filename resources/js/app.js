import './bootstrap';
import '../css/custom.css';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


document.addEventListener('DOMContentLoaded', () => {
    const priceInput = document.getElementById('event_price');
    const freeCheckbox = document.getElementById('free_checkbox');
    const isFreeField = document.getElementById('is_free');

    // Only run if the elements exist on the page
    if (priceInput && freeCheckbox && isFreeField) {
        freeCheckbox.addEventListener('change', () => {
            if (freeCheckbox.checked) {
                priceInput.value = '';
                priceInput.disabled = true;
                isFreeField.value = 1; // mark as free
            } else {
                priceInput.disabled = false;
                isFreeField.value = 0; // not free
            }
        });
    }
});