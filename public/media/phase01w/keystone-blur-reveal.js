/* Keystone Cinematic Blur Reveal — no dependencies; each page opts in automatically. */
(()=>{
  'use strict';
  const root = document.querySelector('main');
  if (!root) return;
  const motion = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!motion || !('IntersectionObserver' in window)) return;
  const page = root.classList.contains('ad-page') ? 'admissions'
    : root.classList.contains('ka-page') ? 'academics'
    : root.classList.contains('sl-page') ? 'student-life'
    : root.querySelector('.journey, .panel') ? 'discovery' : 'the-school';
  const selectors = {
    'discovery': '.panel .eyebrow, .panel h2, .panel h3, .panel .tag, .panel p, .panel a.cta',
    'the-school': 'section h2, section h3, section .kp-eyebrow, section p[class*="eyebrow"], section p[class*="intro"], section p[class*="lead"], section .kp-news__eyebrow',
    'academics': '.ka-page h2, .ka-page h3, .ka-page .ka-next__buttons, .ka-page .ka-pathways__description',
    'student-life': '.sl-page h2, .sl-page h3, .sl-page .sl-films__intro p, .sl-page .sl-visit__copy > p',
    'admissions': '.ad-page h2, .ad-page h3, .ad-page .ad-step, .ad-page .ad-path'
  };
  const noTouch = '.ks-blur-reveal, .ka-reveal, .sl-reveal, .ad-reveal, .reveal, [hidden], [aria-hidden="true"], [inert], .sl-reel, .sl-motion-strip, .sl-gallery-dialog, .ad-figure, .kp-header, .kp-mobile-menu, .ka-subject, .sl-film__screen';
  const result = Array.from(root.querySelectorAll(selectors[page]))
    .filter(el=> !el.matches(noTouch) && !el.closest(noTouch))
    .filter(el=>!el.closest('dialog') && !!el.getClientRects().length);
  const perSection = new WeakMap();
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry=>{
      if (entry.isIntersecting) {
        entry.target.classList.add('ks-visible');
        observer.unobserve(entry.target);
      }
    });
  }, {rootMargin:'0px 0px -7% 0px',threshold:0.06});
  for (const el of result) {
    const group = el.closest('section') || root;
    const pos = perSection.get(group) || 0;
    perSection.set(group,pos+1);
    el.style.setProperty('--ks-reveal-delay',`${Math.min(pos % 4,3)*85}ms`);
    el.classList.add('ks-blur-reveal');
    observer.observe(el);
  }
})();
