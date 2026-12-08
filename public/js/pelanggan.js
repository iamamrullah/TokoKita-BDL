document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm]').forEach(function (button) {
        button.addEventListener('click', function (event) {
            if (!window.confirm(button.dataset.confirm)) event.preventDefault();
        });
    });

    document.querySelectorAll('.qty-input, .quantity-form input[type="number"]').forEach(function (input) {
        input.addEventListener('change', function () {
            const min = Number(input.min || 1);
            const max = Number(input.max || 999999);
            let value = Number(input.value || min);
            if (value < min) value = min;
            if (value > max) value = max;
            input.value = value;
        });
    });
});
