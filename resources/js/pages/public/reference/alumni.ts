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

    (function () {
        const items = [...document.querySelectorAll('.reveal')];
        if (
            window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
            !('IntersectionObserver' in window)
        ) {
            items.forEach((el) => el.classList.add('visible'));
            return;
        }
        const obs = new IntersectionObserver(
            (es) =>
                es.forEach((e) => {
                    if (e.isIntersecting) {
                        e.target.classList.add('visible');
                        obs.unobserve(e.target);
                    }
                }),
            { rootMargin: '0px 0px -5% 0px', threshold: 0.08 },
        );
        items.forEach((el) => obs.observe(el));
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
