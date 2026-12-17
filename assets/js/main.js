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

    // Bootstrap validation
    document.querySelectorAll('.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Navbar scroll shadow & Back-to-top visibility
    const navbar = document.querySelector('.cd-navbar');
    const backToTop = document.getElementById('cdBackToTop');
    const onScroll = () => {
        if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 20);
        if (backToTop) backToTop.classList.toggle('show', window.scrollY > 280);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Site-wide Staggered Scroll Reveal animation
    const revealEls = document.querySelectorAll('.reveal, .cd-card, .accordion-item, .cd-section-title, .cd-feature-pill');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        revealEls.forEach((el, idx) => {
            if (!el.classList.contains('reveal')) el.classList.add('reveal');
            el.style.transitionDelay = `${(idx % 4) * 0.06}s`;
            io.observe(el);
        });
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Animated Stat Counters
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const countIo = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.getAttribute('data-count') || '0', 10);
                const duration = 900;
                const start = performance.now();
                const step = (now) => {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = String(Math.round(target * eased));
                    if (progress < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
                countIo.unobserve(el);
            });
        }, { threshold: 0.3 });

        counters.forEach((c) => countIo.observe(c));
    }

    // Curriculum level filter tabs
    const filterBtns = document.querySelectorAll('[data-curr-filter]');
    const currItems = document.querySelectorAll('.cd-curr-item');
    if (filterBtns.length > 0 && currItems.length > 0) {
        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-curr-filter') || 'all';
                filterBtns.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                currItems.forEach((item) => {
                    const level = item.getAttribute('data-level') || '';
                    if (target === 'all' || level === target) {
                        item.classList.remove('is-hidden');
                    } else {
                        item.classList.add('is-hidden');
                    }
                });
            });
        });
    }

    // Rotating Teachers Greeter Widget (10 teachers)
    const greeterDataEl = document.getElementById('cdTeacherGreeterData');
    const mascotBtn = document.getElementById('cdMascotBtn');
    const mascotBubble = document.getElementById('cdMascotBubble');
    const mascotClose = document.getElementById('cdMascotClose');
    const mascotNext = document.getElementById('cdMascotNext');
    const greeterAvatar = document.getElementById('cdGreeterSvgImg');
    const greeterTag = document.getElementById('cdGreeterTag');
    const greeterName = document.getElementById('cdGreeterName');
    const greeterRole = document.getElementById('cdGreeterRole');
    const greeterMsg = document.getElementById('cdGreeterMsg');
    const greeterDetailLink = document.getElementById('cdGreeterDetailLink');

    let teachersList = [];
    if (greeterDataEl) {
        try { teachersList = JSON.parse(greeterDataEl.textContent || '[]'); } catch {}
    }

    let teacherIdx = 0;
    const renderTeacherGreeter = (idx) => {
        if (!teachersList.length) return;
        const t = teachersList[idx % teachersList.length];
        if (greeterAvatar) {
            greeterAvatar.classList.add('is-switching');
            setTimeout(() => {
                greeterAvatar.setAttribute('href', t.image);
                greeterAvatar.setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href', t.image);
                greeterAvatar.classList.remove('is-switching');
            }, 160);
        }
        if (greeterTag) greeterTag.textContent = t.short_name;
        if (greeterName) greeterName.textContent = t.full_name;
        if (greeterRole) greeterRole.textContent = t.position;
        if (greeterMsg) greeterMsg.textContent = t.greeting;
        if (greeterDetailLink) greeterDetailLink.href = t.detail_url;
    };

    if (teachersList.length > 0 && mascotBtn && mascotBubble) {
        setInterval(() => {
            const isClosed = mascotBubble.classList.contains('is-closed');
            if (isClosed) {
                teacherIdx = (teacherIdx + 1) % teachersList.length;
                renderTeacherGreeter(teacherIdx);
            }
        }, 5000);

        mascotBtn.addEventListener('click', () => {
            const isClosed = mascotBubble.classList.toggle('is-closed');
            if (!isClosed) {
                renderTeacherGreeter(teacherIdx);
            }
        });
    }

    if (mascotNext && teachersList.length > 0) {
        mascotNext.addEventListener('click', () => {
            teacherIdx = (teacherIdx + 1) % teachersList.length;
            renderTeacherGreeter(teacherIdx);
        });
    }

    if (mascotClose && mascotBubble) {
        mascotClose.addEventListener('click', () => {
            mascotBubble.classList.add('is-closed');
        });
    }
});
