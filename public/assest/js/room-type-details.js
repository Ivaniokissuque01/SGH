document.querySelectorAll('[data-room-type-select]').forEach((select) => {
    const form = select.closest('form');
    const price = form.querySelector('[data-room-type-price]');
    const capacity = form.querySelector('[data-room-type-capacity]');

    const updateDetails = () => {
        const selectedOption = select.selectedOptions[0];

        price.value = selectedOption?.dataset.price ?? '';
        capacity.value = selectedOption?.dataset.capacity ?? '';
    };

    select.addEventListener('change', updateDetails);
    updateDetails();
});