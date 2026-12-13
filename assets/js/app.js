(() => {
    // 1. Theme toggle persistence (synced across desktop & mobile buttons)
    const themeIcons = document.querySelectorAll('.js-theme-icon');
    const applyThemeIcons = (theme) => {
        themeIcons.forEach((icon) => {
            icon.className = (theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars') + ' js-theme-icon';
        });
    };
    applyThemeIcons(document.documentElement.getAttribute('data-theme') || 'light');

    document.querySelectorAll('.js-theme-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('ccn_theme', next);
            applyThemeIcons(next);
        });
    });

    // 2. Notification popovers (desktop & mobile topbars)
    document.querySelectorAll('.js-notif-toggle').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const pop = btn.parentElement?.querySelector('.js-notif-popover');
            if (!pop) return;
            const willOpen = !pop.classList.contains('is-open');
            document.querySelectorAll('.js-notif-popover').forEach((p) => p.classList.remove('is-open'));
            document.querySelectorAll('.js-notif-toggle').forEach((b) => b.classList.remove('is-active'));
            if (willOpen) {
                pop.classList.add('is-open');
                btn.classList.add('is-active');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.js-notif-popover') && !e.target.closest('.js-notif-toggle')) {
            document.querySelectorAll('.js-notif-popover').forEach((p) => p.classList.remove('is-open'));
            document.querySelectorAll('.js-notif-toggle').forEach((b) => b.classList.remove('is-active'));
        }
    });

    // 3. Desktop Solare cursor glow & scroll reveal
    const hero = document.querySelector('.solare-hero');
    if (hero && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        hero.addEventListener('pointermove', (e) => {
            const rect = hero.getBoundingClientRect();
            hero.style.setProperty('--mx', `${(((e.clientX - rect.left) / rect.width) * 100).toFixed(1)}%`);
            hero.style.setProperty('--my', `${(((e.clientY - rect.top) / rect.height) * 100).toFixed(1)}%`);
        });
    }

    const reveals = document.querySelectorAll('.solare-reveal');
    if (reveals.length) {
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            reveals.forEach((el) => io.observe(el));
        } else {
            reveals.forEach((el) => el.classList.add('is-visible'));
        }
    }

    // 4. Desktop Interactive Manifesto Studio
    const preview = document.getElementById('solareSpecimenPreview');
    const sizeRange = document.getElementById('solareSizeRange');
    const weightRange = document.getElementById('solareWeightRange');
    const softRange = document.getElementById('solareSoftRange');
    const sizeVal = document.getElementById('solareSizeVal');
    const weightVal = document.getElementById('solareWeightVal');
    const softVal = document.getElementById('solareSoftVal');

    if (preview && sizeRange && weightRange && softRange) {
        const updateSpecimen = () => {
            const px = Number(sizeRange.value);
            const wght = Number(weightRange.value);
            const soft = Number(softRange.value);
            preview.style.fontSize = `${(px / 16).toFixed(2)}rem`;
            preview.style.fontVariationSettings = `"wght" ${wght}, "SOFT" ${soft}, "opsz" 144`;
            if (sizeVal) sizeVal.textContent = `${(px / 16).toFixed(1)}rem`;
            if (weightVal) weightVal.textContent = String(wght);
            if (softVal) softVal.textContent = String(soft);
        };
        [sizeRange, weightRange, softRange].forEach((input) => input.addEventListener('input', updateSpecimen));
        document.querySelectorAll('[data-solare-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-solare-preset]').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                preview.textContent = btn.getAttribute('data-solare-preset') || '';
                weightRange.value = btn.getAttribute('data-weight') || '360';
                softRange.value = btn.getAttribute('data-soft') || '55';
                updateSpecimen();
            });
        });
        updateSpecimen();
    }

    // 5. Upload dropzone filename preview (create.php)
    const fileInput = document.getElementById('projDocFile');
    const fileLabel = document.getElementById('uploadFileLabel');
    fileInput?.addEventListener('change', () => {
        if (fileInput.files && fileInput.files.length > 0 && fileLabel) {
            fileLabel.textContent = 'Selected: ' + fileInput.files[0].name;
        }
    });

    // 6. Password strength bar (register.php)
    document.getElementById('regPassword')?.addEventListener('input', function (e) {
        const val = e.target.value;
        let score = 0;
        if (val.length >= 8) score += 35;
        if (/[A-Z]/.test(val)) score += 30;
        if (/[0-9]/.test(val)) score += 20;
        if (/[^A-Za-z0-9]/.test(val)) score += 15;
        const bar = document.getElementById('pwStrengthBar');
        if (bar) {
            bar.style.width = score + '%';
            bar.className = 'progress-bar ' + (score >= 85 ? 'bg-success' : (score >= 55 ? 'bg-warning' : 'bg-danger'));
        }
    });
})();
