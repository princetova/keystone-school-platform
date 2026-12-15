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
    const cancelAnimationFrame = (id) => {
        frames.delete(id);
        realWindow.cancelAnimationFrame(id);
    };
    const setTimeout = (fn, ms) => {
        const id = realWindow.setTimeout(() => {
            timers.delete(id);
            if (alive) fn();
        }, ms);
        timers.add(id);
        return id;
    };
    const clearTimeout = (id) => {
        timers.delete(id);
        realWindow.clearTimeout(id);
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
        const reduce = window.matchMedia(
            '(prefers-reduced-motion: reduce)',
        ).matches;
        const obs =
            'IntersectionObserver' in window
                ? new IntersectionObserver(
                      (entries) => {
                          for (const e of entries) {
                              if (e.isIntersecting) {
                                  e.target.classList.add('is-visible');
                                  obs.unobserve(e.target);
                              }
                          }
                      },
                      { threshold: 0.13, rootMargin: '0px 0px -18px 0px' },
                  )
                : null;
        document
            .querySelectorAll('.ad-reveal,.ad-figure,.ad-step')
            .forEach((el, i) => {
                if (el.classList.contains('ad-figure'))
                    el.style.transitionDelay = (i % 4) * 130 + 'ms';
                if (obs && !reduce) obs.observe(el);
                else el.classList.add('is-visible');
            });
        const hero = document.querySelector('.ad-hero__right');
        if (hero && !reduce) {
            let tx = 0,
                ty = 0,
                x = 0,
                y = 0,
                vx = 0,
                vy = 0,
                playing = true;
            const tick = () => {
                vx = (vx + (tx - x) * 0.055) * 0.79;
                vy = (vy + (ty - y) * 0.055) * 0.79;
                x += vx;
                y += vy;
                hero.style.setProperty('--mx', x.toFixed(2) + 'px');
                hero.style.setProperty('--my', y.toFixed(2) + 'px');
                if (playing) requestAnimationFrame(tick);
            };
            tick();
            hero.addEventListener('pointermove', (e) => {
                const r = hero.getBoundingClientRect();
                tx = ((e.clientX - r.left) / r.width - 0.5) * 21;
                ty = ((e.clientY - r.top) / r.height - 0.5) * 21;
            });
            hero.addEventListener('pointerleave', () => {
                tx = ty = 0;
            });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    playing = false;
                } else if (!playing) {
                    playing = true;
                    tick();
                }
            });
        }
        // Keep all portal routes ready for Laravel while preventing a broken file:// preview route.
        const toast = document.getElementById('ad-toast');
        let timer;
        document.querySelectorAll('[data-portal]').forEach((el) =>
            el.addEventListener('click', (ev) => {
                if (location.protocol === 'file:') {
                    ev.preventDefault();
                    toast.textContent =
                        'In the Laravel website, this button opens the existing secure Applicant Portal. The local HTML is a visual preview.';
                    toast.classList.add('is-shown');
                    clearTimeout(timer);
                    timer = setTimeout(
                        () => toast.classList.remove('is-shown'),
                        4800,
                    );
                }
            }),
        );
        const menu = document.getElementById('menu-button'),
            panel = document.getElementById('kp-mobile-navigation');
        if (menu && panel) {
            const close = () => {
                panel.hidden = true;
                menu.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            };
            menu.addEventListener('click', () => {
                const open = panel.hidden;
                panel.hidden = !open;
                menu.setAttribute('aria-expanded', String(open));
                document.body.style.overflow = open ? 'hidden' : '';
            });
            panel
                .querySelectorAll('a')
                .forEach((a) => a.addEventListener('click', close));
            window.addEventListener('keydown', (ev) => {
                if (ev.key === 'Escape' && !panel.hidden) {
                    close();
                    menu.focus();
                }
            });
            window.addEventListener('resize', () => {
                if (innerWidth > 1020) close();
            });
        }
    })();

    /* Keystone Cinematic Blur Reveal — no dependencies; each page opts in automatically. */
    (() => {
        'use strict';
        const root = rootElement;
        if (!root) return;
        const motion = !window.matchMedia('(prefers-reduced-motion: reduce)')
            .matches;
        if (!motion || !('IntersectionObserver' in window)) return;
        const page = root.classList.contains('ad-page')
            ? 'admissions'
            : root.classList.contains('ka-page')
              ? 'academics'
              : root.classList.contains('sl-page')
                ? 'student-life'
                : root.querySelector('.journey, .panel')
                  ? 'discovery'
                  : 'the-school';
        const selectors = {
            discovery:
                '.panel .eyebrow, .panel h2, .panel h3, .panel .tag, .panel p, .panel a.cta',
            'the-school':
                'section h2, section h3, section .kp-eyebrow, section p[class*="eyebrow"], section p[class*="intro"], section p[class*="lead"], section .kp-news__eyebrow',
            academics:
                '.ka-page h2, .ka-page h3, .ka-page .ka-next__buttons, .ka-page .ka-pathways__description',
            'student-life':
                '.sl-page h2, .sl-page h3, .sl-page .sl-films__intro p, .sl-page .sl-visit__copy > p',
            admissions:
                '.ad-page h2, .ad-page h3, .ad-page .ad-step, .ad-page .ad-path',
        };
        const noTouch =
            '.ks-blur-reveal, .ka-reveal, .sl-reveal, .ad-reveal, .reveal, [hidden], [aria-hidden="true"], [inert], .sl-reel, .sl-motion-strip, .sl-gallery-dialog, .ad-figure, .kp-header, .kp-mobile-menu, .ka-subject, .sl-film__screen';
        const result = Array.from(root.querySelectorAll(selectors[page]))
            .filter((el) => !el.matches(noTouch) && !el.closest(noTouch))
            .filter(
                (el) => !el.closest('dialog') && !!el.getClientRects().length,
            );
        const perSection = new WeakMap();
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('ks-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -7% 0px', threshold: 0.06 },
        );
        for (const el of result) {
            const group = el.closest('section') || root;
            const pos = perSection.get(group) || 0;
            perSection.set(group, pos + 1);
            el.style.setProperty(
                '--ks-reveal-delay',
                `${Math.min(pos % 4, 3) * 85}ms`,
            );
            el.classList.add('ks-blur-reveal');
            observer.observe(el);
        }
    })();

    /* Keystone Portrait Procession V4: scroll-linked, continuous choreography.
   Same four originals and links; no global site scripting changes.
   Each portrait AND its associated text move in one synchronized circular arc. */
    (() => {
        'use strict';
        const section = document.getElementById('our-people');
        const pin = section?.querySelector('.ad-orbit-pin');
        const viewport = document.getElementById('ad-orbit-window');
        const track = document.getElementById('ad-orbit-track');
        if (!section || !pin || !viewport || !track) return;
        const slides = [...track.querySelectorAll('.ad-orbit-slide')];
        const count = document.getElementById('ad-orbit-count');
        const fill = document.getElementById('ad-orbit-fill');
        const reduced = matchMedia('(prefers-reduced-motion: reduce)');
        const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
        let enabled = false,
            now = 0,
            destination = 0,
            animationFrame = 0;
        function clearMotion() {
            track.style.transform = '';
            slides.forEach((slide) => {
                slide.style.opacity = '';
                const photo = slide.querySelector('.ad-orbit-portrait');
                const copy = slide.querySelector('.ad-orbit-copy');
                if (photo) photo.style.cssText = '';
                if (copy) copy.style.cssText = '';
            });
        }
        function measure() {
            cancelAnimationFrame(animationFrame);
            animationFrame = 0;
            enabled =
                !reduced.matches &&
                innerHeight >= 570 &&
                CSS.supports('position', 'sticky');
            document.documentElement.classList.toggle(
                'ks-orbit-enabled',
                enabled,
            );
            if (!enabled) {
                section.style.height = '';
                clearMotion();
                return;
            }
            section.style.height =
                Math.round(innerHeight * (1 + slides.length * 0.79)) + 'px';
            const scrollable = Math.max(1, section.offsetHeight - innerHeight);
            const position = clamp(
                -section.getBoundingClientRect().top / scrollable,
                0,
                1,
            );
            const maxX = Math.max(0, track.scrollWidth - viewport.clientWidth);
            destination = now = position * maxX;
            paint();
        }
        function paint() {
            if (!enabled) return;
            const scrollable = Math.max(1, section.offsetHeight - innerHeight);
            const position = clamp(
                -section.getBoundingClientRect().top / scrollable,
                0,
                1,
            );
            const maxX = Math.max(0, track.scrollWidth - viewport.clientWidth);
            destination = position * maxX;
            now += (destination - now) * 0.175;
            if (Math.abs(destination - now) < 0.18) now = destination;
            track.style.transform = `translate3d(${(-now).toFixed(2)}px,0,0)`;
            const index = clamp(
                Math.round(now / (viewport.clientWidth || 1)),
                0,
                slides.length - 1,
            );
            if (count)
                count.textContent = `${String(index + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
            if (fill) fill.style.width = `${(25 + 75 * position).toFixed(2)}%`;
            slides.forEach((slide) => {
                // -1 on the left (exiting), 0 centered, +1 on the right (entering).
                const signed =
                    (slide.offsetLeft +
                        slide.offsetWidth / 2 -
                        now -
                        viewport.clientWidth / 2) /
                    (viewport.clientWidth || 1);
                const radial = clamp(signed, -1, 1);
                const amount = Math.abs(radial);
                // Circular rise and gentle rotation, settling as profile reaches the centre.
                const orbit = 1 - Math.cos((amount * Math.PI) / 2);
                const photo = slide.querySelector('.ad-orbit-portrait');
                const copy = slide.querySelector('.ad-orbit-copy');
                slide.style.opacity = (1 - orbit * 0.12).toFixed(3);
                if (photo) {
                    photo.style.transform = `translate3d(${(-radial * 21).toFixed(1)}px,${(orbit * 59).toFixed(1)}px,0) rotate(${(radial * 4.2).toFixed(2)}deg) scale(${(1 - orbit * 0.055).toFixed(3)})`;
                    photo.style.opacity = (1 - orbit * 0.07).toFixed(3);
                }
                if (copy) {
                    copy.style.transform = `translate3d(${(radial * 36).toFixed(1)}px,${(orbit * 21).toFixed(1)}px,0)`;
                    copy.style.opacity = (1 - orbit * 0.2).toFixed(3);
                    copy.style.filter = `blur(${(orbit * 3.2).toFixed(2)}px)`;
                }
            });
            if (Math.abs(destination - now) > 0.18) {
                animationFrame = requestAnimationFrame(paint);
            } else animationFrame = 0;
        }
        function schedule() {
            if (!enabled || animationFrame) return;
            animationFrame = requestAnimationFrame(paint);
        }
        measure();
        addEventListener('scroll', schedule, { passive: true });
        addEventListener('resize', measure, { passive: true });
        reduced.addEventListener?.('change', measure, {
            signal: controller.signal,
        });
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) schedule();
        });
    })();

    /* Keystone Admissions — THE PEOPLE WHEEL / vertical scroll rotates a real 4-portrait wheel.
   Never alters the photographs or other site sections. */
    (() => {
        'use strict';
        const section = document.getElementById('our-people');
        const wheel = section?.querySelector('#kw-wheel');
        const figures = [...(section?.querySelectorAll('.kw-person') || [])];
        const bios = [...(section?.querySelectorAll('.kw-bio') || [])];
        const spokes = section?.querySelector('#kw-wheel-spokes');
        const count = section?.querySelector('#kw-live-index');
        const fill = section?.querySelector('#kw-fill');
        const progressEl = section?.querySelector('#kw-progress');
        const prev = section?.querySelector('#kw-prev');
        const next = section?.querySelector('#kw-next');
        if (!section || !wheel || figures.length !== 4 || bios.length !== 4)
            return;
        const reduce = matchMedia('(prefers-reduced-motion: reduce)');
        const clamp = (n, a, b) => Math.max(a, Math.min(b, n));
        let value = 0,
            target = 0,
            raf = 0,
            lastActive = -1,
            enabled = false;
        function setActive(index) {
            if (index === lastActive) return;
            lastActive = index;
            bios.forEach((bio, i) => {
                const active = i === index;
                bio.dataset.active = String(active);
                bio.toggleAttribute('inert', !active);
                bio.setAttribute('aria-hidden', String(!active));
            });
            if (count)
                count.textContent = `${String(index + 1).padStart(2, '0')} / 04`;
            if (progressEl)
                progressEl.setAttribute('aria-valuenow', String(index + 1));
            if (prev) prev.disabled = index === 0;
            if (next) next.disabled = index === 3;
        }
        function motion() {
            raf = 0;
            if (!enabled) return;
            const r = wheel.getBoundingClientRect();
            if (!r.width || !r.height) return;
            value += (target - value) * 0.23;
            if (Math.abs(target - value) < 0.001) value = target;
            const cx = r.width * (innerWidth < 701 ? 0.46 : 0.43);
            const cy = r.height * 0.5;

            // Elements' CSS sizes are identical; use offset sizes to avoid transform feedback.
            const pw = figures[0].offsetWidth,
                ph = figures[0].offsetHeight;
            const rx = Math.min(
                r.width * (innerWidth < 701 ? 0.245 : 0.285),
                r.width - cx - pw / 2 - 8,
            );
            const ry = Math.min(
                r.height * (innerWidth < 701 ? 0.24 : 0.31),
                r.height * 0.24,
            );
            const TAU = Math.PI * 2;
            figures.forEach((fig, i) => {
                // One quarter revolution per new profile: real radial/circular motion, not horizontal card translation.
                const angle = ((i - value) * TAU) / 4;
                const facing = (Math.cos(angle) + 1) / 2;
                const scale = 0.4 + 0.6 * Math.pow(facing, 0.85);
                const px = cx + Math.cos(angle) * Math.max(10, rx);
                const desiredY = cy + Math.sin(angle) * ry;
                const h = ph * scale;
                const y = clamp(
                    desiredY,
                    h / 2 + 5,
                    Math.max(h / 2 + 5, r.height - h / 2 - 5),
                );
                const opacity = 0.66 + 0.34 * facing;
                fig.style.left = px.toFixed(2) + 'px';
                fig.style.top = y.toFixed(2) + 'px';
                fig.style.transform = `translate(-50%,-50%) scale(${scale.toFixed(4)})`;
                fig.style.opacity = opacity.toFixed(3);
                fig.style.zIndex = String(Math.round(10 + 90 * facing));
                fig.style.filter = 'none';
            });
            if (spokes)
                spokes.style.transform = `translate(-50%,-50%) rotate(${(-value * 90).toFixed(2)}deg)`;
            if (fill)
                fill.style.width =
                    (Math.max(0, value / 3) * 100).toFixed(2) + '%';
            const active = clamp(Math.round(value), 0, 3);
            setActive(active);
            if (Math.abs(target - value) > 0.001)
                raf = requestAnimationFrame(motion);
        }
        function renderTarget() {
            if (!enabled) return;
            const length = Math.max(1, section.offsetHeight - innerHeight);
            const start = -section.getBoundingClientRect().top;
            target = clamp(start / length, 0, 1) * 3;
            if (!raf) raf = requestAnimationFrame(motion);
        }
        function resize() {
            cancelAnimationFrame(raf);
            raf = 0;
            enabled =
                !reduce.matches &&
                innerHeight >= 550 &&
                CSS.supports('position', 'sticky');
            if (!enabled) {
                section.style.height = '';
                figures.forEach((f) => f.removeAttribute('style'));
                bios.forEach((b) => {
                    b.removeAttribute('inert');
                    b.removeAttribute('aria-hidden');
                    b.dataset.active = 'true';
                });
                return;
            }
            // Four quarter-turns: the normal page resumes after the last person.
            section.style.height = Math.round(innerHeight * 4.65) + 'px';
            const length = Math.max(1, section.offsetHeight - innerHeight);
            target = value =
                clamp(-section.getBoundingClientRect().top / length, 0, 1) * 3;
            lastActive = -1;
            motion();
        }
        function goto(i) {
            if (!enabled) return;
            const index = clamp(i, 0, 3);
            const begin = scrollY + section.getBoundingClientRect().top;
            const length = Math.max(1, section.offsetHeight - innerHeight);
            scrollTo({ top: begin + length * (index / 3), behavior: 'smooth' });
        }
        prev?.addEventListener('click', () => goto(Math.round(target) - 1));
        next?.addEventListener('click', () => goto(Math.round(target) + 1));
        // Allow keyboard users to navigate without trapping normal page scroll.
        section.addEventListener('keydown', (e) => {
            if (e.target.closest('.kw-contact')) return;
            if (e.key === 'ArrowRight') {
                e.preventDefault();
                goto(Math.round(target) + 1);
            }
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                goto(Math.round(target) - 1);
            }
        });
        addEventListener('scroll', renderTarget, { passive: true });
        addEventListener('resize', resize, { passive: true });
        reduce.addEventListener?.('change', resize, {
            signal: controller.signal,
        });
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) renderTarget();
        });
        resize();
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
