//
// Delete confirmation handler
document.addEventListener('DOMContentLoaded', () => {
    const deleteForms = document.querySelectorAll('form[data-form-confirm]');
    
    deleteForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const confirmMessage = form.getAttribute('data-form-confirm');
            if (!window.confirm(confirmMessage)) {
                e.preventDefault();
            }
        });
    });
});
