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

    // Bootstrap Delete Confirmation Modal
    const modalEl = document.getElementById('cdDeleteModal');
    const modalText = document.getElementById('cdDeleteModalText');
    const confirmBtn = document.getElementById('cdConfirmDeleteBtn');
    let pendingForm = null;

    if (modalEl && typeof bootstrap !== 'undefined') {
        const bsModal = new bootstrap.Modal(modalEl);

        document.querySelectorAll('.js-delete-form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                pendingForm = form;
                const itemName = form.getAttribute('data-item-name') || 'รายการนี้';
                if (modalText) {
                    modalText.textContent = `คุณต้องการลบ "${itemName}" ใช่หรือไม่?`;
                }
                bsModal.show();
            });
        });

        if (confirmBtn) {
            confirmBtn.addEventListener('click', () => {
                if (pendingForm) {
                    const formToSubmit = pendingForm;
                    pendingForm = null;
                    bsModal.hide();
                    formToSubmit.submit();
                }
            });
        }
    }
});
