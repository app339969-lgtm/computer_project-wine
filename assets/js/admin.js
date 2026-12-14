document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', (e) => {
            const target = document.querySelector(input.getAttribute('data-preview-target'));
            const file = e.target.files?.[0];
            if (!target || !file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                target.src = ev.target.result;
                target.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
});
