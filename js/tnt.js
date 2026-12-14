(() => {
    const header = document.querySelector('.tn');
    if (!header) return;
    const toggle = header.querySelector('button');
    const nav = header.querySelector('nav');
    const menus = [...nav.querySelectorAll('details')];
    const mobile = matchMedia('(max-width: 1060px)');
    const hover = matchMedia('(any-hover: hover)');
    menus.forEach(menu => {
        let timer;
        let preview = false;
        const summary = menu.querySelector('summary');
        menu.addEventListener('pointerenter', event => {
            clearTimeout(timer);
            if (mobile.matches || !hover.matches || event.pointerType !== 'mouse' || menu.open) return;
            if (menus.some(other => other.querySelector('a:focus'))) return;
            preview = true;
            menu.open = true;
        });
        menu.addEventListener('pointerleave', () => {
            if (!preview) return;
            timer = setTimeout(() => {
                if (preview && !menu.matches(':focus-within')) menu.open = false;
            }, 180);
        });
        // First mouse click pins the preview. A second click closes it.
        summary.addEventListener('click', event => {
            if (preview && menu.open && event.detail > 0 && !mobile.matches) {
                event.preventDefault();
                preview = false;
            }
        });
        menu.addEventListener('toggle', () => {
            if (!menu.open) {
                clearTimeout(timer);
                preview = false;
            }
        });
    });
    function close() {
        menus.forEach(menu => menu.open = false);
        toggle.hidden = !mobile.matches;
        toggle.setAttribute('aria-expanded', 'false');
        nav.hidden = mobile.matches;
    }
    close();
    mobile.addEventListener('change', close);
    toggle.onclick = () => {
        if (!nav.hidden) return close();
        nav.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
    };
    menus.forEach(menu => menu.ontoggle = () => {
        if (menu.open) menus.forEach(other => {
            if (menu !== other) other.open = false;
        });
    });
    document.addEventListener('click', e => {
        if (!header.contains(e.target) || e.target.closest('a')) close();
    });
    document.addEventListener('focusin', e => {
        if (!header.contains(e.target)) close();
        else menus.forEach(menu => { if (!menu.contains(e.target)) menu.open = false; });
    });
    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape') return;
        const open = menus.find(menu => menu.open);
        if (open) {
            open.open = false;
            open.querySelector('summary').focus();
        } else if (mobile.matches && !nav.hidden) {
            close();
            toggle.focus();
        }
    });
    function reveal() {
        const target = document.getElementById(location.hash.slice(1));
        if (target?.matches('.studio details')) {
            target.open = true;
            target.scrollIntoView();
        }
    }
    window.addEventListener('hashchange', reveal);
    reveal();
})();

(() => {
    const section = document.querySelector('#testimonials');
    if (!section) return;
    const slides = [...section.querySelectorAll('figure')];
    if (slides.length < 2) return;
    const controls = section.querySelector('.review-controls');
    const [prev, next] = controls.querySelectorAll('button');
    const quotes = section.querySelector('.quotes');
    let current = 0;
    function show(step) {
        current = (current + step + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.hidden = current !== i);
        controls.querySelector('span').textContent = (current + 1) + ' / ' + slides.length;
        if (step && !matchMedia('(prefers-reduced-motion: reduce)').matches && slides[current].animate) {
            slides[current].animate([
                {opacity: 0, transform: 'translateX(' + step * 32 + 'px)'},
                {opacity: 1, transform: 'translateX(0)'}
            ], {duration: 360, easing: 'ease-out'});
        }
    }
    controls.hidden = false;
    show(0);
    prev.onclick = () => show(-1);
    next.onclick = () => show(1);
    section.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight') show(1);
        if (e.key === 'ArrowLeft') show(-1);
    });
    let start;
    quotes.onpointerdown = e => {
        start = e.pointerType === 'touch' && e.isPrimary ? e : null;
    };
    quotes.onpointercancel = () => start = null;
    quotes.onpointerup = e => {
        if (!start || start.pointerId !== e.pointerId) return;
        const dx = e.clientX - start.clientX;
        if (Math.abs(dx) > Math.max(50, Math.abs(e.clientY - start.clientY))) show(dx < 0 ? 1 : -1);
        start = null;
    };
})();

(() => {
    const tool = document.querySelector('.estimator');
    if (!tool) return;
    const result = tool.querySelector('output');
    const fields = [...tool.querySelectorAll('input[type=number]')];
    const checks = [...tool.querySelectorAll('input[type=checkbox]')];
    const usd = new Intl.NumberFormat('en-US', {style:'currency',currency:'USD',maximumFractionDigits:0});
    function update() {
        const selected = checks.filter(item => item.checked);
        if (tool.dataset.mode === 'audit') {
            const first = checks.find(item => !item.checked);
            result.textContent = selected.length + ' / ' + checks.length + ' checked. ' +
                (first ? 'Review next: ' + first.parentElement.textContent.trim() : 'All checks complete. Repeat after the next release.');
            return;
        }
        if (fields.some(field => !field.value || !field.validity.valid)) {
            result.textContent = 'Use whole numbers: 1–50 layouts, 0–500 pages and a $1–500 rate.';
            return;
        }
        const [layouts,pages,rate] = fields.map(field => field.valueAsNumber);
        const base = tool.dataset.mode === 'redesign' ? 12 + layouts*5 + pages*.75 : 8 + layouts*6 + pages*.5;
        const hours = base + selected.reduce((sum,item) => sum + Number(item.value),0);
        result.textContent = usd.format(hours*rate) + ' – ' + usd.format(hours*rate*1.25) + ' · ' + hours + ' base hours';
    }
    tool.addEventListener('input',update);
    update();
})();

(() => {
    const viewer = document.querySelector('.project-viewer');
    if (!viewer?.showModal) return;
    const links = [...document.querySelectorAll('.project-gallery a')];
    const stage = viewer.querySelector('.viewer-stage');
    const image = stage.querySelector('img');
    const zoom = viewer.querySelector('[data-zoom]');
    const previous = viewer.querySelector('[data-prev]');
    const next = viewer.querySelector('[data-next]');
    const status = viewer.querySelector('[aria-live]');
    let index = 0;
    let start;
    let suppressUntil = 0;
    function magnify(on) {
        stage.classList.toggle('zoomed', on);
        zoom.textContent = on ? '−' : '+';
        zoom.setAttribute('aria-pressed', String(on));
        zoom.setAttribute('aria-label', on ? 'Zoom out' : 'Zoom in');
        stage.scrollTo(0, 0);
    }
    function show(n) {
        index = (n + links.length) % links.length;
        const link = links[index];
        magnify(false);
        image.alt = link.querySelector('img').alt;
        image.src = link.href;
        status.textContent = (index + 1) + ' / ' + links.length + (link.dataset.caption ? ' · ' + link.dataset.caption : '');
    }
    links.forEach((link, n) => link.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        show(n);
        viewer.showModal();
    }));
    previous.hidden = next.hidden = links.length < 2;
    previous.onclick = () => show(index - 1);
    next.onclick = () => show(index + 1);
    viewer.querySelector('[data-close]').onclick = () => viewer.close();
    viewer.onclick = event => {
        if (event.target === stage || event.target === viewer) viewer.close();
    };
    stage.addEventListener('click', event => {
        if (performance.now() < suppressUntil) event.stopPropagation();
    }, true);
    image.onclick = zoom.onclick = () => magnify(!stage.classList.contains('zoomed'));
    viewer.addEventListener('keydown', event => {
        if (links.length < 2 || !['ArrowLeft','ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        show(index + (event.key === 'ArrowRight' ? 1 : -1));
    });
    stage.onpointerdown = event => {
        start = event.pointerType === 'touch' && event.isPrimary && !stage.classList.contains('zoomed') ? event : null;
    };
    stage.onpointercancel = () => start = null;
    stage.onpointerup = event => {
        if (!start || links.length < 2) return;
        const dx = event.clientX - start.clientX;
        if (Math.abs(dx) > Math.max(50, Math.abs(event.clientY - start.clientY))) {
            show(index + (dx < 0 ? 1 : -1));
            suppressUntil = performance.now() + 350;
        }
        start = null;
    };
    viewer.onclose = () => {
        image.removeAttribute('src');
        links[index].focus({preventScroll:true});
    };
})();
