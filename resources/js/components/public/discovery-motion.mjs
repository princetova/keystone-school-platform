export function mountDiscovery(root) {
    'use strict';
    const $ = (s) => root.querySelector(s),
        $$ = (s) => [...root.querySelectorAll(s)],
        journey = $('#journey'),
        track = $('#track'),
        vp = $('#viewport'),
        mq = matchMedia('(max-width:900px),(prefers-reduced-motion:reduce)'),
        reduced = matchMedia('(prefers-reduced-motion:reduce)');
    const abort = new AbortController(),
        signal = abort.signal;
    let disposed = false;
    const timers = [];
    const later = (fn, ms) => {
        let id = setTimeout(() => fn(), ms);
        timers.push(id);
        return id;
    };
    const media = {
        'welcome-cutout': '/media/discovery-v5/welcome-cutout.webp',
        science: '/media/discovery-v5/science.webp',
        'arts-costume-concept': '/media/discovery-v5/arts-costume-concept.webp',
        portrait: '/media/discovery-v5/portrait.webp',
        dance: '/media/discovery-v5/dance.webp',
        hero: '/media/discovery-v5/hero.webp',
        'sports-costume-concept':
            '/media/discovery-v5/sports-costume-concept.webp',
        books: '/media/discovery-v5/books.webp',
        crest: '/media/branding/keystone-crest.png',
        community: '/media/discovery-v5/community.webp',
        friends: '/media/discovery-v5/friends.webp',
        'academics-cutout': '/media/discovery-v5/academics-cutout.webp',
        confidence: '/media/discovery-v5/confidence.webp',
        football: '/media/discovery-v5/football.webp',
        'group-original': '/media/discovery-v5/group-original.webp',
        'friends-lunch': '/media/discovery-v5/friends-lunch.webp',
        'boys-lunch': '/media/discovery-v5/boys-lunch.webp',
        'girls-lunch': '/media/discovery-v5/girls-lunch.webp',
        'boys-table': '/media/discovery-v5/boys-table.webp',
        'family-day': '/media/discovery-v5/family-day.webp',
        celebration: '/media/discovery-v5/celebration.webp',
        'white-uniforms': '/media/discovery-v5/white-uniforms.webp',
        'science-pair': '/media/discovery-v5/science-pair.webp',
        'science-practical': '/media/discovery-v5/science-practical.webp',
        'community-outing': '/media/discovery-v5/community-outing.webp',
        'science-group': '/media/discovery-v5/science-group.webp',
        'hero-mobile': '/media/discovery-v5/hero-mobile.webp',
        'vision-cutout': '/media/discovery-v5/vision-cutout.webp',
        'campus-panorama': '/media/discovery-v5/campus-panorama.webp',
    };
    function custom(el, k, v) {
        if (!el._css) el._css = {};
        if (el._css[k] !== v) {
            el._css[k] = v;
            el.style.setProperty(k, v);
        }
    }
    const clamp = (v, a = 0, b = 1) => Math.max(a, Math.min(b, v)),
        ease = (v) => 1 - Math.pow(1 - clamp(v), 3),
        lerp = (a, b, t) => a + (b - a) * t;
    let max = 0,
        x = 0,
        prevT = 0,
        paused = false,
        navMotion = null,
        expansion = null,
        frame = 0;
    const reveals = $$('.reveal');
    const portraits = $$('.portrait-stage');
    const passions = $$('.passion');
    const reels = [];
    let vis = true;
    function desktop() {
        return !mq.matches;
    }
    function origin() {
        return journey.getBoundingClientRect().top + scrollY;
    }
    function measure() {
        if (desktop()) {
            max = Math.max(0, track.scrollWidth - vp.clientWidth);
            let h = max + vp.clientHeight;
            if (Math.abs(parseFloat(journey.style.height || '0') - h) > 0.5)
                journey.style.height = h + 'px';
        } else {
            max = 0;
            journey.style.height = 'auto';
            track.style.transform = 'none';
        }
    }
    // build exact duplicated groups; measure group height rather than guessing 50% with gaps
    $$('[data-reel]').forEach((el, i) => {
        const names = el.dataset.reel.split(',');
        for (let pass = 0; pass < 2; pass++) {
            let group = document.createElement('div');
            group.className = 'reel-group';
            if (pass) group.setAttribute('aria-hidden', 'true');
            for (let name of names) {
                let im = document.createElement('img');
                im.loading = 'lazy';
                im.src = media[name];
                im.alt = pass
                    ? ''
                    : name.replaceAll('-', ' ') +
                      ' — Keystone student photograph';
                im.decoding = 'async';
                group.append(im);
            }
            el.append(group);
        }
        reels.push({ el, dist: [0, 440, 860][i], speed: [37, -43, 33][i] });
    });
    function nav(id, duration = 900) {
        const el = root.querySelector(`#${CSS.escape(id)}`);
        if (!el) return;
        expansion = null;
        if (desktop() && track.contains(el)) {
            navMotion = {
                start: performance.now(),
                from: scrollY,
                id,
                duration,
            };
        } else {
            navMotion = null;
            el.scrollIntoView({
                behavior: reduced.matches ? 'instant' : 'smooth',
                block: 'start',
            });
        }
    }
    function updatePanel(p, open) {
        p.classList.toggle('expanded', open);
        let b = p.querySelector('.plus'),
            info = p.querySelector('.info');
        b.setAttribute('aria-expanded', String(open));
        b.setAttribute(
            'aria-label',
            (open ? 'Collapse ' : 'Expand ') + p.dataset.chapter,
        );
        info.setAttribute('aria-hidden', String(!open));
        info.inert = !open;
    }
    function expand(id, force) {
        let p = root.querySelector(`#${CSS.escape(id)}`),
            open = force ?? !p.classList.contains('expanded');
        navMotion = null;
        if (desktop()) {
            expansion = {
                id,
                start: performance.now(),
                from: x,
                fromViewportX: p.getBoundingClientRect().left,
                duration: 1080,
                open,
            };
        }
        passions.forEach((q) => updatePanel(q, q === p && open));
        if (!desktop() && open && !reduced.matches)
            requestAnimationFrame(() =>
                p.scrollIntoView({ behavior: 'smooth', block: 'center' }),
            );
    }
    passions.forEach((p) => {
        let b = p.querySelector('.plus');
        b.innerHTML = '<span aria-hidden="true">+</span>';
        updatePanel(p, false);
        b.addEventListener('click', () => expand(p.id));
        p.addEventListener('pointermove', (e) => {
            if (e.pointerType !== 'mouse') return;
            let r = p.getBoundingClientRect();
            p.dataset.mx = String(
                clamp((e.clientX - r.left) / r.width) * 2 - 1,
            );
            p.dataset.my = String(
                clamp((e.clientY - r.top) / r.height) * 2 - 1,
            );
            p.dataset.hover = '1';
        });
        p.addEventListener('pointerleave', () => {
            p.dataset.hover = '0';
        });
    });
    document.addEventListener(
        'keydown',
        (e) => {
            if (e.key === 'Escape') {
                let op = $('.passion.expanded');
                if (op) expand(op.id, false);
            }
        },
        { signal },
    );
    $$('[data-go]').forEach((a) =>
        a.addEventListener('click', (e) => {
            e.preventDefault();
            if (a.dataset.expand) expand(a.dataset.expand, true);
            else nav(a.dataset.go);
        }),
    );
    $('#galleryPause').onclick = () => {
        paused = !paused;
        $('#galleryPause').textContent = paused
            ? 'Resume photo gallery'
            : 'Pause photo gallery';
        $('#galleryPause').setAttribute('aria-pressed', String(paused));
    };
    for (let event of ['wheel', 'touchstart', 'pointerdown'])
        window.addEventListener(
            event,
            (e) => {
                if (
                    event !== 'pointerdown' ||
                    !e.target.closest('.plus,[data-go]')
                ) {
                    navMotion = null;
                    if (expansion && event !== 'pointerdown') expansion = null;
                }
            },
            { passive: true, signal },
        );
    function reset() {
        measure();
        x = desktop() ? clamp(scrollY - origin(), 0, max) : 0;
        if (desktop()) track.style.transform = `translate3d(${-x}px,0,0)`;
        navMotion = null;
        expansion = null;
    }
    window.addEventListener('resize', reset, { passive: true, signal });
    mq.addEventListener('change', reset, { signal });
    document.addEventListener(
        'visibilitychange',
        () => {
            vis = !document.hidden;
            prevT = 0;
            cancelAnimationFrame(frame);
            if (vis && !disposed) frame = requestAnimationFrame(loop);
        },
        { signal },
    );
    function progress(el) {
        let r = el.getBoundingClientRect();
        if (desktop()) {
            let a = clamp(
                (innerWidth - r.left) /
                    Math.min(innerWidth * 0.65, r.width * 0.9),
            );
            let b = clamp(
                r.right / Math.min(innerWidth * 0.45, r.width * 0.85),
            );
            return { enter: a, exit: b, r };
        } else {
            let a = clamp(
                (innerHeight - r.top) /
                    Math.min(innerHeight * 0.5, r.height * 0.9),
            );
            return { enter: a, exit: 1, r };
        }
    }
    function loop(t) {
        if (disposed) return;
        let dt = Math.min(50, prevT ? t - prevT : 16.67);
        prevT = t;
        let damping = 1 - Math.exp(-dt / 100);
        if (desktop()) {
            if (expansion) {
                measure();
                let a = expansion,
                    el = root.querySelector(`#${CSS.escape(a.id)}`),
                    k = clamp((t - a.start) / a.duration),
                    eased =
                        k < 0.5
                            ? 4 * k * k * k
                            : 1 - Math.pow(-2 * k + 2, 3) / 2;
                let targetViewport = a.open
                    ? innerWidth * 0.085
                    : clamp(
                          a.fromViewportX,
                          innerWidth * 0.08,
                          innerWidth * 0.64,
                      );
                let dest = clamp(
                    el.offsetLeft -
                        lerp(a.fromViewportX, targetViewport, eased),
                    0,
                    max,
                );
                window.scrollTo({ top: origin() + dest, behavior: 'instant' });
                if (k === 1) expansion = null;
            }
            if (navMotion) {
                let a = navMotion,
                    k = clamp((t - a.start) / a.duration),
                    el = root.querySelector(`#${CSS.escape(a.id)}`);
                let dest =
                    origin() +
                    clamp(
                        el.id === 'vision'
                            ? el.previousElementSibling.offsetLeft
                            : el.offsetLeft,
                        0,
                        max,
                    );
                window.scrollTo({
                    top: lerp(a.from, dest, ease(k)),
                    behavior: 'instant',
                });
                if (k === 1) navMotion = null;
            }
            let target = clamp(scrollY - origin(), 0, max);
            x = lerp(x, target, expansion ? Math.max(damping, 0.22) : damping);
            if (Math.abs(x - target) < 0.15) x = target;
            track.style.transform = `translate3d(${-x}px,0,0)`;
        } else {
            track.style.transform = 'none';
        }
        let hero = $('#opening'),
            hp = desktop()
                ? clamp(x / innerWidth)
                : clamp(-hero.getBoundingClientRect().top / innerHeight);
        custom(hero, '--hero-scale', String(1.015 + hp * 0.105));
        custom(hero, '--hero-pan', `${hp * 75}px`);
        custom(hero, '--hero-copy', `${hp * 52}px`);
        custom(hero, '--hero-alpha', String(1 - hp * 0.5));
        if (!reduced.matches) {
            for (let el of reveals) {
                let { enter, exit } = progress(el),
                    a = ease(enter) * (0.7 + 0.3 * ease(exit));
                custom(el, '--reveal-a', a.toFixed(3));
                custom(
                    el,
                    '--reveal-x',
                    `${desktop() ? (1 - ease(enter)) * 53 : 0}px`,
                );
                custom(el, '--reveal-y', `${(1 - ease(enter)) * 62}px`);
            }
            for (let el of portraits) {
                let { enter, exit, r } = progress(el),
                    z = ease(enter);
                let center =
                    (r.left + r.width / 2 - innerWidth / 2) / innerWidth;
                let hover = el.matches(':hover') ? 1 : 0;
                el._scale = lerp(el._scale ?? 1, 1 + hover * 0.035, damping);
                custom(
                    el,
                    '--portrait-x',
                    `${desktop() ? clamp(center, -1, 1) * -36 : 0}px`,
                );
                custom(
                    el,
                    '--portrait-y',
                    `${(1 - z) * 114 - (1 - exit) * 50}px`,
                );
                custom(el, '--portrait-scale', String(el._scale));
                custom(el, '--floor-shift', `${(1 - z) * 36}px`);
                custom(el, '--stage-reveal', String(0.58 + 0.42 * z));
                custom(el, '--stage-floor', String(0.65 + 0.35 * z));
            }
            for (let el of passions) {
                let { enter } = progress(el);
                let h = el.dataset.hover === '1';
                let dx = h ? +el.dataset.mx * 11 : 0,
                    dy = h ? +el.dataset.my * 8 : 0;
                el._x = lerp(el._x ?? 0, dx, damping);
                el._y = lerp(el._y ?? 0, dy - (h ? 7 : 0), damping);
                el._scale = lerp(el._scale ?? 1, h ? 1.07 : 1, damping);
                custom(el, '--student-x', `${el._x}px`);
                custom(
                    el,
                    '--student-y',
                    `${el._y + (1 - ease(enter)) * 72}px`,
                );
                custom(el, '--student-scale', `${el._scale}`);
            }
            let mr = $('#moments').getBoundingClientRect();
            let visible =
                mr.right > 0 &&
                mr.left < innerWidth &&
                mr.bottom > 0 &&
                mr.top < innerHeight;
            if (visible && vis && !paused) {
                for (let r of reels) {
                    let len = r.el.firstElementChild.offsetHeight || 1;
                    r.dist =
                        (((r.dist + (dt / 1000) * r.speed) % len) + len) % len;
                    custom(r.el, '--reel-y', `${-r.dist}px`);
                }
            }
        }
        let fr = $('#next');
        let fp = progress(fr);
        custom(fr, '--final-scale', String(1.02 + 0.14 * ease(fp.enter)));
        frame = requestAnimationFrame(loop);
    }
    // focus follows the transformed panels, never into invisible off-screen content
    track.addEventListener('focusin', (e) => {
        if (!desktop()) return;
        let p = e.target.closest('.panel');
        if (!p || !p.id) return;
        let r = e.target.getBoundingClientRect();
        if (r.right < 0 || r.left > innerWidth) {
            navMotion = null;
            expansion = null;
            window.scrollTo({
                top: origin() + clamp(p.offsetLeft, 0, max),
                behavior: 'instant',
            });
            x = clamp(p.offsetLeft, 0, max);
            track.style.transform = `translate3d(${-x}px,0,0)`;
        }
    });
    function dismiss() {
        if ($('#splash').classList.contains('done')) return;
        $('#splash').classList.add('done');
        $('#splash').inert = true;
        $('#splash').setAttribute('aria-hidden', 'true');
        root.classList.add('opening-in');
        later(() => root.classList.remove('opening-in'), 1250);
    }
    $('#skipSplash').onclick = dismiss;
    let introductionSeen = false;
    try {
        introductionSeen =
            sessionStorage.getItem('keystone:discovery-intro') === 'seen';
        sessionStorage.setItem('keystone:discovery-intro', 'seen');
    } catch {
        // Storage may be unavailable; the accessible Skip button remains usable.
    }
    later(dismiss, reduced.matches || introductionSeen ? 0 : 1550);
    root.classList.add('js-motion');
    reset();
    frame = requestAnimationFrame(loop);
    if (location.hash) {
        let id;
        try {
            id = decodeURIComponent(location.hash.slice(1));
        } catch {
            id = '';
        }
        if (id === 'admissions' || id === 'alumni') {
            location.replace('/' + id);
        } else if (
            [
                'the-school',
                'academics',
                'digital-learning',
                'campus',
                'news-events',
                'admissions',
                'alumni',
                'school-principles',
                'student-life',
                'portal',
            ].includes(id)
        ) {
            location.replace('/the-school' + location.hash);
        } else if (root.querySelector('#' + CSS.escape(id))) {
            later(() => nav(id, 0.01), 100);
        }
    }
    return () => {
        disposed = true;
        abort.abort();
        cancelAnimationFrame(frame);
        timers.forEach(clearTimeout);
    };
}
