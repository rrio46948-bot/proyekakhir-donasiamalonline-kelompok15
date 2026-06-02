// JavaScript for Bootstrap Custom Form Interaction and Client-side Validation

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // Fetch all forms we want to apply custom Bootstrap validation styles to
    const forms = document.querySelectorAll('.needs-validation');

    // Decorative Form Input effects (Focus enhancement)
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            const label = input.nextElementSibling;
            if (label) {
                label.style.fontWeight = '500';
            }
        });
        
        input.addEventListener('blur', () => {
            const label = input.nextElementSibling;
            if (label && !input.value) {
                label.style.fontWeight = 'normal';
            }
        });
    });
});