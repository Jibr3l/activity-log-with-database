document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('activityForm');

    // Focus effect for inputs
    const inputs = form.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.style.borderColor = '#28a745';
        });
        input.addEventListener('blur', () => {
            input.style.borderColor = '#ccc';
        });
    });

    // Smooth scroll to table after submit
    form.addEventListener('submit', () => {
        setTimeout(() => {
            const table = document.getElementById('activityTable');
            table.scrollIntoView({ behavior: 'smooth' });
        }, 500);
    });
});
