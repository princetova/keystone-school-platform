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
        'use strict';
        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)',
        ).matches;
        const onScroll = () => {
            if (!reduceMotion && window.innerWidth > 850) {
                const hero = document.querySelector('.ka-hero__image-wrap img');
                if (hero && window.scrollY < window.innerHeight * 1.6)
                    hero.style.setProperty(
                        '--ka-hero-shift',
                        Math.min(24, window.scrollY * 0.055).toFixed(1) + 'px',
                    );
            }
        };
        addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        if (reduceMotion || !('IntersectionObserver' in window)) {
            document
                .querySelectorAll('.ka-reveal')
                .forEach((el) => el.classList.add('is-visible'));
        } else {
            const revealObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            revealObserver.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.09, rootMargin: '0px 0px -35px 0px' },
            );
            document
                .querySelectorAll('.ka-reveal')
                .forEach((el) => revealObserver.observe(el));
        }
        const pathways = {
            junior: {
                image: '/media/phase01w/campus.webp',
                alt: 'Keystone school campus building',
                idx: 'PATHWAY 01 / 03',
                title: 'Where strong foundations begin.',
                text: 'A balanced beginning: core learning, growing confidence and a willingness to explore.',
                progress: '33.333%',
            },
            senior: {
                image: '/media/phase01w/science-learners.webp',
                alt: 'Students in science coats gathered for a school science activity',
                idx: 'PATHWAY 02 / 03',
                title: 'Deeper questions. Greater possibilities.',
                text: 'More independent thinking, purposeful study and confidence for the decisions ahead.',
                progress: '66.666%',
            },
            digital: {
                image: '/media/phase01w/digital-learners.webp',
                alt: 'Keystone students showcasing laptops and creative projects',
                idx: 'PATHWAY 03 / 03',
                title: 'Learning you can put into practice.',
                text: 'Computers, communication and creative thinking become tools to express ideas and solve problems.',
                progress: '100%',
            },
        };
        const pathImg = document.getElementById('pathway-image');
        let pathwayTimer;
        document.querySelectorAll('[data-pathway]').forEach((button) => {
            button.addEventListener('click', () => {
                const key = button.dataset.pathway,
                    item = pathways[key];
                if (!item) return;
                document.querySelectorAll('[data-pathway]').forEach((b) => {
                    const active = b === button;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', String(active));
                });
                clearTimeout(pathwayTimer);
                if (pathImg) pathImg.classList.add('is-changing');
                pathwayTimer = setTimeout(
                    () => {
                        if (pathImg) {
                            pathImg.src = item.image;
                            pathImg.alt = item.alt;
                            pathImg.classList.remove('is-changing');
                        }
                        document.getElementById('pathway-index').textContent =
                            item.idx;
                        document.getElementById('pathway-heading').textContent =
                            item.title;
                        document.getElementById('pathway-text').textContent =
                            item.text;
                        document.getElementById(
                            'pathway-progress',
                        ).style.width = item.progress;
                    },
                    reduceMotion ? 0 : 180,
                );
            });
        });
        const track = document.getElementById('subjectTrack');
        const subjectCounter = document.getElementById('subjectCounter');
        const updateCounter = () => {
            if (!track || !subjectCounter) return;
            const cards = [...track.querySelectorAll('.ka-subject')];
            let nearest = 0,
                best = Infinity;
            for (let i = 0; i < cards.length; i++) {
                const d = Math.abs(
                    cards[i].offsetLeft - track.offsetLeft - track.scrollLeft,
                );
                if (d < best) {
                    best = d;
                    nearest = i;
                }
            }
            subjectCounter.textContent =
                String(nearest + 1).padStart(2, '0') +
                ' — ' +
                String(cards.length).padStart(2, '0');
        };
        const slide = (direction) => {
            if (!track) return;
            const card = track.querySelector('.ka-subject');
            if (!card) return;
            track.scrollBy({
                left: direction * (card.getBoundingClientRect().width + 18),
                behavior: reduceMotion ? 'instant' : 'smooth',
            });
        };
        document
            .getElementById('subjectsPrev')
            ?.addEventListener('click', () => slide(-1));
        document
            .getElementById('subjectsNext')
            ?.addEventListener('click', () => slide(1));
        track?.addEventListener('scroll', updateCounter, { passive: true });
        track?.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                slide(-1);
            }
            if (e.key === 'ArrowRight') {
                e.preventDefault();
                slide(1);
            }
        });
        updateCounter();
        const video = document.getElementById('academicsFilm');
        const filmBtn = document.getElementById('filmToggle');
        function updateFilmState() {
            if (!filmBtn || !video) return;
            const playing = !video.paused;
            filmBtn.classList.toggle('is-playing', playing);
            filmBtn.setAttribute(
                'aria-label',
                playing ? 'Pause video' : 'Play video',
            );
            filmBtn.querySelector('.ka-film__icon').textContent = playing
                ? 'Ⅱ'
                : '▶';
            filmBtn.querySelector('.ka-film__word').textContent = playing
                ? 'PAUSE FILM'
                : 'PLAY FILM';
        }
        filmBtn?.addEventListener('click', async () => {
            if (!video) return;
            if (video.paused) {
                try {
                    await video.play();
                } catch {
                    /* poster and play control remain visible */
                }
            } else video.pause();
            updateFilmState();
        });
        video?.addEventListener('play', updateFilmState);
        video?.addEventListener('pause', updateFilmState);
        video?.addEventListener('error', () => {
            if (filmBtn)
                filmBtn.querySelector('.ka-film__word').textContent =
                    'VIDEO UNAVAILABLE';
        });
        if (!reduceMotion && 'IntersectionObserver' in window && video) {
            const filmObserver = new IntersectionObserver(
                (entries) => {
                    for (const e of entries) {
                        if (e.isIntersecting) {
                            video.play().catch(() => {});
                        } else {
                            video.pause();
                        }
                    }
                },
                { threshold: 0.45 },
            );
            filmObserver.observe(video);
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
