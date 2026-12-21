/* Situs publik — interaksi ringan (tanpa build tool) */
(function () {
    'use strict';

    /* Nested Satuan groups stay open while their links are explored. */
    const satuanMenu = document.querySelector('.satuan-menu');
    if (satuanMenu) {
        const groups = Array.from(satuanMenu.querySelectorAll('.satuan-submenu'));
        const dropdown = satuanMenu.closest('.dropdown');
        const mainNav = document.getElementById('mainNav');
        const closeGroups = function () { groups.forEach(function (group) { group.open = false; }); };
        const sizeMenu = function () {
            const top = satuanMenu.getBoundingClientRect().top;
            satuanMenu.style.maxHeight = Math.max(120, window.innerHeight - top - 16) + 'px';
        };
        groups.forEach(function (group) {
            group.addEventListener('toggle', function () {
                if (!group.open) return;
                groups.forEach(function (other) { if (other !== group) other.open = false; });
                sizeMenu();
            });
        });
        dropdown.addEventListener('shown.bs.dropdown', sizeMenu);
        dropdown.addEventListener('hidden.bs.dropdown', function () { closeGroups(); satuanMenu.scrollTop = 0; });
        mainNav.addEventListener('hidden.bs.collapse', function () {
            bootstrap.Dropdown.getInstance(dropdown.querySelector('[data-bs-toggle="dropdown"]'))?.hide();
        });
        satuanMenu.addEventListener('click', function (event) {
            const link = event.target.closest('a[href]');
            if (!link) return;
            bootstrap.Dropdown.getInstance(dropdown.querySelector('[data-bs-toggle="dropdown"]'))?.hide();
            if (window.innerWidth < 1200) {
                bootstrap.Collapse.getInstance(mainNav)?.hide();
            }
        });
        window.addEventListener('resize', function () { if (satuanMenu.classList.contains('show')) sizeMenu(); });
    }

    /* Navy click feedback, including touch and keyboard activation. */
    const feedbackSelector = '.site-header .nav-link, .site-header .dropdown-item:not(summary), .section-navigation-links a, .btn, .fleet-button';
    document.querySelectorAll(feedbackSelector).forEach(function (element) {
        element.classList.add('naval-interactive');
    });
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const showClickFeedback = function (element, clientX, clientY) {
        if (reducedMotion.matches || element.matches(':disabled, [aria-disabled="true"]')) return;
        const rect = element.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.className = 'naval-ripple';
        ripple.setAttribute('aria-hidden', 'true');
        ripple.style.setProperty('--ripple-size', (Math.hypot(rect.width, rect.height) * 2) + 'px');
        ripple.style.setProperty('--ripple-x', (clientX - rect.left) + 'px');
        ripple.style.setProperty('--ripple-y', (clientY - rect.top) + 'px');
        element.querySelectorAll('.naval-ripple').forEach(function (old) { old.remove(); });
        element.appendChild(ripple);
        element.classList.add('is-pressed');
        window.setTimeout(function () { ripple.remove(); element.classList.remove('is-pressed'); }, 650);
    };
    document.addEventListener('pointerdown', function (event) {
        if (event.button !== 0) return;
        const element = event.target.closest(feedbackSelector);
        if (element) showClickFeedback(element, event.clientX, event.clientY);
    }, { passive: true });
    document.addEventListener('click', function (event) {
        if (event.detail !== 0) return;
        const element = event.target.closest(feedbackSelector);
        if (!element) return;
        const rect = element.getBoundingClientRect();
        showClickFeedback(element, rect.left + rect.width / 2, rect.top + rect.height / 2);
    });

    /* Keep the current section visible in horizontally scrollable navigation. */
    const sectionNav = document.querySelector('.section-navigation-links');
    if (sectionNav) {
        const revealActiveSection = function () {
            const active = sectionNav.querySelector('[aria-current="page"]');
            if (!active || sectionNav.scrollWidth <= sectionNav.clientWidth) return;
            sectionNav.scrollLeft += active.getBoundingClientRect().left - sectionNav.getBoundingClientRect().left - 16;
        };
        revealActiveSection();
        if (document.fonts) document.fonts.ready.then(revealActiveSection);
    }

    /* ---------- Lightbox: elemen <a data-lightbox="grup" data-caption="..."> ---------- */
    const lbEl = document.getElementById('lightbox');
    if (lbEl) {
        const modal = new bootstrap.Modal(lbEl);
        const img = lbEl.querySelector('.lightbox-img');
        const cap = lbEl.querySelector('.lightbox-caption');
        const counter = lbEl.querySelector('.lightbox-counter');
        const dl = lbEl.querySelector('.lightbox-download');
        const prev = lbEl.querySelector('.prev');
        const next = lbEl.querySelector('.next');
        let items = [];
        let index = 0;

        const show = function (i) {
            index = (i + items.length) % items.length;
            const a = items[index];
            img.src = a.getAttribute('href');
            img.alt = a.dataset.caption || '';
            cap.textContent = a.dataset.caption || '';
            dl.href = a.getAttribute('href');
            counter.textContent = items.length > 1 ? (index + 1) + ' / ' + items.length : '';
            prev.style.display = next.style.display = items.length > 1 ? '' : 'none';
        };

        document.addEventListener('click', function (e) {
            const a = e.target.closest('a[data-lightbox]');
            if (!a) return;
            e.preventDefault();
            items = Array.from(document.querySelectorAll('a[data-lightbox="' + a.dataset.lightbox + '"]'));
            show(items.indexOf(a));
            modal.show();
        });
        prev.addEventListener('click', function () { show(index - 1); });
        next.addEventListener('click', function () { show(index + 1); });
        lbEl.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') show(index - 1);
            if (e.key === 'ArrowRight') show(index + 1);
        });
        let startX = null;
        lbEl.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
        lbEl.addEventListener('touchend', function (e) {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
            startX = null;
        });
    }

    /* ---------- Fokus otomatis input pencarian ---------- */
    const searchModal = document.getElementById('searchModal');
    if (searchModal) {
        searchModal.addEventListener('shown.bs.modal', function () {
            searchModal.querySelector('input[name=q]').focus();
        });
    }

    /* ---------- Salin tautan ---------- */
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-copy]');
        if (!btn) return;
        const text = btn.dataset.copy;
        const done = function () {
            const icon = btn.querySelector('i');
            const old = icon.className;
            icon.className = 'bi bi-check2';
            btn.setAttribute('aria-label', 'Tautan disalin');
            setTimeout(function () { icon.className = old; btn.setAttribute('aria-label', 'Salin tautan'); }, 1800);
        };
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(done);
        } else {
            const t = document.createElement('textarea');
            t.value = text; document.body.appendChild(t); t.select();
            document.execCommand('copy'); document.body.removeChild(t); done();
        }
    });

    /* ---------- Video YouTube: muat iframe saat diklik (hemat kuota) ---------- */
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.video-thumb[data-embed]');
        if (!btn) return;
        const iframe = document.createElement('iframe');
        iframe.src = btn.dataset.embed + '?autoplay=1&rel=0';
        iframe.title = btn.dataset.title || 'Video';
        iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
        iframe.allowFullscreen = true;
        btn.innerHTML = '';
        btn.appendChild(iframe);
    });

    /* ---------- Filter instan direktori sekolah ---------- */
    const schoolSearch = document.getElementById('schoolSearch');
    if (schoolSearch) {
        const cards = document.querySelectorAll('[data-school]');
        const empty = document.getElementById('schoolEmpty');
        schoolSearch.addEventListener('input', function () {
            const q = schoolSearch.value.trim().toLowerCase();
            let shown = 0;
            cards.forEach(function (c) {
                const match = c.dataset.school.includes(q);
                c.classList.toggle('d-none', !match);
                if (match) shown++;
            });
            if (empty) empty.classList.toggle('d-none', shown > 0);
        });
    }

    /* ---------- Sorot menu daftar isi saat menggulir (profil) ---------- */
    const toc = document.querySelector('.toc');
    if (toc && 'IntersectionObserver' in window) {
        const links = toc.querySelectorAll('a');
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    links.forEach(function (l) { l.classList.toggle('active', l.getAttribute('href') === '#' + entry.target.id); });
                }
            });
        }, { rootMargin: '-40% 0px -55% 0px' });
        document.querySelectorAll('.profile-section').forEach(function (s) { observer.observe(s); });
    }
})();
