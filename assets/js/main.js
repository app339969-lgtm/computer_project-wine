document.addEventListener('DOMContentLoaded', () => {
    // Intro Splash Curtain (once per session: Logo -> Peek 10 Teachers -> Tuck -> Split Open)
    const introSplash = document.getElementById('cdIntroSplash');
    if (introSplash && document.documentElement.classList.contains('cd-intro-active')) {
        const hasPeekers = introSplash.querySelectorAll('.cd-intro-peek-item').length > 0;
        let dismissed = false;
        const timers = [];

        const finishIntro = () => {
            try { sessionStorage.setItem('cd_intro_seen', '1'); } catch {}
            introSplash.classList.remove('is-peeking', 'is-tucking');
            introSplash.classList.add('is-leaving');
            timers.push(setTimeout(() => {
                document.documentElement.classList.remove('cd-intro-active');
            }, 900));
        };

        const dismissIntroNow = () => {
            if (dismissed) return;
            dismissed = true;
            timers.forEach((id) => clearTimeout(id));
            try { sessionStorage.setItem('cd_intro_seen', '1'); } catch {}
            if (introSplash.classList.contains('is-peeking')) {
                introSplash.classList.remove('is-peeking');
                introSplash.classList.add('is-tucking');
                setTimeout(finishIntro, 240);
            } else {
                finishIntro();
            }
        };

        if (hasPeekers) {
            timers.push(setTimeout(() => {
                if (!dismissed) introSplash.classList.add('is-peeking');
            }, 1050));
            timers.push(setTimeout(() => {
                if (!dismissed) {
                    introSplash.classList.remove('is-peeking');
                    introSplash.classList.add('is-tucking');
                }
            }, 2750));
            timers.push(setTimeout(() => {
                if (!dismissed) {
                    dismissed = true;
                    finishIntro();
                }
            }, 3050));
        } else {
            timers.push(setTimeout(() => {
                if (!dismissed) {
                    dismissed = true;
                    finishIntro();
                }
            }, 1200));
        }

        introSplash.addEventListener('click', dismissIntroNow);
    }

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

    // Rotating Teachers Greeter Widget (10 teachers) + Draggable Anywhere
    const mascotWidget = document.querySelector('.cd-mascot-widget');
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

    const MASCOT_POS_KEY = 'cd_mascot_pos';
    let justDragged = false;

    const clampMascotPos = (left, top) => {
        const w = mascotWidget ? mascotWidget.offsetWidth || 92 : 92;
        const h = mascotWidget ? mascotWidget.offsetHeight || 134 : 134;
        const maxLeft = Math.max(8, window.innerWidth - w - 8);
        const maxTop = Math.max(8, window.innerHeight - h - 8);
        return {
            left: Math.min(Math.max(8, left), maxLeft),
            top: Math.min(Math.max(8, top), maxTop)
        };
    };

    const updateBubbleDirection = (left, top) => {
        if (!mascotBubble) return;
        mascotBubble.classList.toggle('bubble-left', left < 280);
        mascotBubble.classList.toggle('bubble-below', top < 280);
    };

    const applyMascotPos = (left, top) => {
        if (!mascotWidget) return;
        const clamped = clampMascotPos(left, top);
        mascotWidget.style.left = clamped.left + 'px';
        mascotWidget.style.top = clamped.top + 'px';
        mascotWidget.style.right = 'auto';
        mascotWidget.style.bottom = 'auto';
        updateBubbleDirection(clamped.left, clamped.top);
        return clamped;
    };

    if (mascotWidget && mascotBtn) {
        try {
            const savedPos = JSON.parse(localStorage.getItem(MASCOT_POS_KEY) || 'null');
            if (savedPos && typeof savedPos.left === 'number' && typeof savedPos.top === 'number') {
                applyMascotPos(savedPos.left, savedPos.top);
            }
        } catch {}

        window.addEventListener('resize', () => {
            if (mascotWidget.style.left && mascotWidget.style.top) {
                const clamped = applyMascotPos(
                    parseFloat(mascotWidget.style.left),
                    parseFloat(mascotWidget.style.top)
                );
                if (clamped) {
                    try { localStorage.setItem(MASCOT_POS_KEY, JSON.stringify(clamped)); } catch {}
                }
            }
        });

        let dragging = false;
        let hasMoved = false;
        let startX = 0;
        let startY = 0;
        let prevX = 0;
        let origLeft = 0;
        let origTop = 0;
        let targetTilt = 0;
        let currentTilt = 0;
        let physicsRaf = null;
        let dropTimer = null;

        const runDragPhysics = () => {
            if (!dragging || !hasMoved) {
                physicsRaf = null;
                return;
            }
            currentTilt += (targetTilt - currentTilt) * 0.24;
            targetTilt *= 0.82;
            const legLag = Math.max(-18, Math.min(18, -currentTilt * 0.75));
            mascotWidget.style.setProperty('--drag-tilt', currentTilt.toFixed(2) + 'deg');
            mascotWidget.style.setProperty('--leg-lag', legLag.toFixed(2) + 'deg');
            physicsRaf = requestAnimationFrame(runDragPhysics);
        };

        mascotBtn.addEventListener('pointerdown', (e) => {
            if (e.button !== undefined && e.button !== 0) return;
            const rect = mascotWidget.getBoundingClientRect();
            dragging = true;
            hasMoved = false;
            startX = e.clientX;
            startY = e.clientY;
            prevX = e.clientX;
            origLeft = rect.left;
            origTop = rect.top;
            targetTilt = 0;
            currentTilt = 0;
            mascotBtn.setPointerCapture(e.pointerId);
        });

        mascotBtn.addEventListener('pointermove', (e) => {
            if (!dragging) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            const vx = e.clientX - prevX;
            prevX = e.clientX;

            if (!hasMoved && Math.hypot(dx, dy) >= 6) {
                hasMoved = true;
                mascotWidget.classList.remove('is-dropped');
                mascotWidget.classList.add('is-dragging');
                if (mascotBubble && !mascotBubble.classList.contains('is-closed')) {
                    mascotBubble.classList.add('is-closed');
                }
                if (!physicsRaf) {
                    physicsRaf = requestAnimationFrame(runDragPhysics);
                }
            }
            if (hasMoved) {
                targetTilt = Math.max(-24, Math.min(24, -vx * 1.45));
                applyMascotPos(origLeft + dx, origTop + dy);
            }
        });

        const endDrag = (e) => {
            if (!dragging) return;
            dragging = false;
            if (physicsRaf) {
                cancelAnimationFrame(physicsRaf);
                physicsRaf = null;
            }
            mascotWidget.style.setProperty('--drag-tilt', '0deg');
            mascotWidget.style.setProperty('--leg-lag', '0deg');
            try {
                if (mascotBtn.hasPointerCapture(e.pointerId)) {
                    mascotBtn.releasePointerCapture(e.pointerId);
                }
            } catch {}

            if (hasMoved) {
                justDragged = true;
                setTimeout(() => { justDragged = false; }, 120);
                mascotWidget.classList.remove('is-dragging');
                mascotWidget.classList.add('is-dropped');
                clearTimeout(dropTimer);
                dropTimer = setTimeout(() => {
                    mascotWidget.classList.remove('is-dropped');
                }, 580);

                const rect = mascotWidget.getBoundingClientRect();
                const clamped = applyMascotPos(rect.left, rect.top);
                if (clamped) {
                    try { localStorage.setItem(MASCOT_POS_KEY, JSON.stringify(clamped)); } catch {}
                }
            }
        };

        mascotBtn.addEventListener('pointerup', endDrag);
        mascotBtn.addEventListener('pointercancel', endDrag);
    }

    if (teachersList.length > 0 && mascotBtn && mascotBubble) {
        setInterval(() => {
            const isClosed = mascotBubble.classList.contains('is-closed');
            if (isClosed && mascotWidget && !mascotWidget.classList.contains('is-dragging')) {
                teacherIdx = (teacherIdx + 1) % teachersList.length;
                renderTeacherGreeter(teacherIdx);
            }
        }, 5000);

        mascotBtn.addEventListener('click', (e) => {
            if (justDragged) {
                e.preventDefault();
                e.stopPropagation();
                return;
            }
            if (mascotWidget) {
                const rect = mascotWidget.getBoundingClientRect();
                updateBubbleDirection(rect.left, rect.top);
            }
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
