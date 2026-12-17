document.addEventListener('DOMContentLoaded', () => {
    // Theme toggle (Light / Dark)
    const applyThemeIcon = (theme) => {
        document.querySelectorAll('.js-theme-toggle i').forEach((icon) => {
            icon.className = theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        });
    };

    const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
    applyThemeIcon(currentTheme);

    document.querySelectorAll('.js-theme-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = (document.documentElement.getAttribute('data-theme') || 'light') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            document.documentElement.setAttribute('data-bs-theme', next);
            try { localStorage.setItem('cd_theme', next); } catch {}
            applyThemeIcon(next);
        });
    });

    // Animate Admin cards on load
    document.querySelectorAll('.cd-card, .admin-stat-card').forEach((el, idx) => {
        el.classList.add('reveal');
        el.style.transitionDelay = `${(idx % 4) * 0.05}s`;
        requestAnimationFrame(() => el.classList.add('is-visible'));
    });

    // Image preview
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
