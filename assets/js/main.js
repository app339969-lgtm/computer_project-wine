// Computer Department Website - Client-side helpers
document.addEventListener('DOMContentLoaded', () => {
    // Live image preview for file inputs with data-preview-target
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', (e) => {
            const targetSelector = input.getAttribute('data-preview-target');
            const previewEl = targetSelector ? document.querySelector(targetSelector) : null;
            const file = e.target.files && e.target.files[0];
            if (!previewEl || !file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                previewEl.src = ev.target.result;
                previewEl.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });

    // Bootstrap client-side validation
    document.querySelectorAll('.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
});
