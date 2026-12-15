// @ts-nocheck
// Original approved page interactions, retained during Vue integration.
export function mountReference(rootElement: HTMLElement) {
    const realWindow = globalThis.window,
        realDocument = globalThis.document;
    const controller = new AbortController(),
        observers = [],
        frames = new Set(),
        timers = new Set();
    let alive = true;
    const addEventListener = (type, listener, options = {}) =>
        realWindow.addEventListener(type, listener, {
            ...(typeof options === 'boolean' ? { capture: options } : options),
            signal: controller.signal,
        });
    const requestAnimationFrame = (fn) => {
        const id = realWindow.requestAnimationFrame((time) => {
            frames.delete(id);
            if (alive) fn(time);
        });
        frames.add(id);
        return id;
    };
    const setTimeout = (fn, ms) => {
        const id = realWindow.setTimeout(() => {
            timers.delete(id);
            if (alive) fn();
        }, ms);
        timers.add(id);
        return id;
    };
    const data = {};
    const document = new Proxy(realDocument, {
        get(target, key) {
            if (key === 'querySelector')
                return (selector) =>
                    selector === 'main'
                        ? rootElement
                        : rootElement.querySelector(selector);
            if (key === 'querySelectorAll')
                return (selector) => rootElement.querySelectorAll(selector);
            if (key === 'getElementById')
                return (id) =>
                    data[id]
                        ? { textContent: data[id] }
                        : rootElement.querySelector('[id="' + id + '"]');
            if (key === 'addEventListener')
                return (type, listener, options = {}) =>
                    target.addEventListener(type, listener, {
                        ...(typeof options === 'boolean'
                            ? { capture: options }
                            : options),
                        signal: controller.signal,
                    });
            const value = Reflect.get(target, key, target);
            return typeof value === 'function' ? value.bind(target) : value;
        },
    });
    const window = new Proxy(realWindow, {
        get(target, key) {
            if (key === 'addEventListener') return addEventListener;
            if (key === 'requestAnimationFrame') return requestAnimationFrame;
            const value = Reflect.get(target, key, target);
            return typeof value === 'function' ? value.bind(target) : value;
        },
    });
    const IntersectionObserver = class extends realWindow.IntersectionObserver {
        constructor(...args) {
            super(...args);
            observers.push(this);
        }
    };
    (() => {
        'use strict';
        const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const reveal = [...document.querySelectorAll('.kc2-rise')];
        if (!reduced && 'IntersectionObserver' in window) {
            let io = new IntersectionObserver(
                (entries) => {
                    for (let e of entries)
                        if (e.isIntersecting) {
                            e.target.classList.add('is-visible');
                            io.unobserve(e.target);
                        }
                },
                { threshold: 0.1, rootMargin: '0px 0px -7% 0px' },
            );
            reveal.forEach((x) => io.observe(x));
        } else reveal.forEach((x) => x.classList.add('is-visible'));
        const menu = document.getElementById('menu-button'),
            panel = document.getElementById('kp-mobile-navigation');
        if (menu && panel) {
            function close() {
                panel.hidden = true;
                menu.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
            menu.addEventListener('click', () => {
                let open = panel.hidden;
                panel.hidden = !open;
                menu.setAttribute('aria-expanded', String(open));
                document.body.style.overflow = open ? 'hidden' : '';
            });
            panel
                .querySelectorAll('a')
                .forEach((a) => a.addEventListener('click', close));
            addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !panel.hidden) {
                    close();
                    menu.focus();
                }
            });
            addEventListener('resize', () => {
                if (innerWidth > 1020 && !panel.hidden) close();
            });
        }
        const toast = document.getElementById('ad-toast');
        document.querySelectorAll('[data-portal]').forEach((el) =>
            el.addEventListener('click', (e) => {
                if (location.protocol === 'file:') {
                    e.preventDefault();
                    if (toast) {
                        toast.textContent =
                            'Portal login works on the Laravel website. This is a local static preview.';
                        toast.classList.add('is-shown');
                        setTimeout(
                            () => toast.classList.remove('is-shown'),
                            3500,
                        );
                    }
                }
            }),
        );
    })();

    (() => {
        const names = [
            'Vid 20261203 120604.mp4',
            'Vid2 20261203 120604.mp4',
            'Vid3 20261203 120141.mp4',
            'Vid4 20261203 120141.mp4',
            'Vid5 20261203 121347.mp4',
        ];
        const picker = document.getElementById('km-video-picker'),
            status = document.getElementById('km-video-status');
        if (!picker) return;
        let active = [];
        function findVideo(files, target) {
            let direct = files.find(
                (f) => f.name.toLowerCase() === target.toLowerCase(),
            );
            return (
                direct ||
                files.find(
                    (f) =>
                        f.name.toLowerCase().replace(/[\s()_-]/g, '') ===
                        target.toLowerCase().replace(/[\s()_-]/g, ''),
                )
            );
        }
        picker.addEventListener('change', () => {
            for (const u of active) URL.revokeObjectURL(u);
            active = [];
            let files = [...picker.files],
                count = 0;
            document
                .querySelectorAll('.km-video-card video')
                .forEach((v, i) => {
                    let f = findVideo(files, names[i]);
                    if (!f && files.length === 5) f = files[i];
                    if (!f) return;
                    let url = URL.createObjectURL(f);
                    active.push(url);
                    v.src = url;
                    v.preload = 'metadata';
                    v.load();
                    count++;
                });
            status.textContent =
                count + ' of 5 videos connected — select a video to watch';
        });
        // For deployed sites, upload each original recording to the same location as the rest of the Chronicle media.
        status.textContent =
            'Videos play from the website media folder when included. Otherwise, choose files from your device.';
    })();

    return () => {
        alive = false;
        controller.abort();
        observers.forEach((o) => o.disconnect());
        frames.forEach((id) => realWindow.cancelAnimationFrame(id));
        timers.forEach((id) => realWindow.clearTimeout(id));
        rootElement.querySelectorAll('video').forEach((v) => v.pause());
        realDocument.documentElement.classList.remove(
            'sl-js',
            'ks-orbit-enabled',
        );
        realDocument.documentElement.style.overflow = '';
        realDocument.body.style.overflow = '';
    };
}
