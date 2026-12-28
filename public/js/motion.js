/* RentDrive: Lenis (scroll halus) + GSAP ScrollTrigger (animasi & parallax) */
(() => {
  if (!window.gsap || !window.ScrollTrigger || matchMedia('(prefers-reduced-motion: reduce)').matches) { story(); return; }
  gsap.registerPlugin(ScrollTrigger);
  addBackgrounds();
  const site = document.body.classList.contains('rd-site');

  if (site && window.Lenis) {
    const lenis = new Lenis({ anchors: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(t => lenis.raf(t * 1000));
    gsap.ticker.lagSmoothing(0);
  }

  const bar = document.body.appendChild(Object.assign(document.createElement('div'), { className: 'rd-progress' }));
  gsap.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: true } });

  // judul muncul kata per kata
  document.querySelectorAll('main h1, main h2').forEach(h => {
    const walk = node => [...node.childNodes].forEach(c => {
      if (c.nodeType === 1) return walk(c);
      if (c.nodeType !== 3 || !c.textContent.trim()) return;
      const frag = document.createDocumentFragment();
      c.textContent.split(/(\s+)/).forEach(w => {
        if (!w.trim()) return frag.append(w);
        frag.append(Object.assign(document.createElement('span'), { className: 'rd-w', textContent: w }));
      });
      c.replaceWith(frag);
    });
    walk(h);
    gsap.from(h.querySelectorAll('.rd-w'), { yPercent: 60, rotate: 4, opacity: 0, stagger: .06, duration: .7, ease: 'back.out(1.6)',
      scrollTrigger: { trigger: h, start: 'top 90%' } });
  });

  gsap.utils.toArray('.rd-stat, .rd-row > div:last-child, .rd-pkg, .rd-about, .rd-metric').forEach(el =>
    gsap.from(el, { y: 40, opacity: 0, duration: .8, ease: 'power3.out', clearProps: 'all', scrollTrigger: { trigger: el, start: 'top 92%' } }));

  gsap.utils.toArray('[data-parallax]').forEach(img =>
    gsap.fromTo(img, { yPercent: -16 }, { yPercent: 0, ease: 'none',
      scrollTrigger: { trigger: img.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } }));

  // latar foto bergerak
  document.querySelectorAll('.rd-page-bg img').forEach(img =>
    gsap.fromTo(img, { scale: 1.05 }, { scale: 1.3, yPercent: -6, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 1 } }));

  const mm = gsap.matchMedia();
  const hero = document.getElementById('rd-hero');
  if (hero) {
    // hero ditahan, mobil melaju ke kanan
    gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top 64px', end: '+=100%', pin: true, scrub: 1 } })
      .fromTo('.rd-car', { x: 0 }, { x: () => innerWidth, ease: 'power1.in' }, 0)
      .to('.rd-model', { xPercent: -30, opacity: 0, ease: 'none' }, 0);
  }
  // katalog bergeser ke samping
  mm.add('(min-width: 900px)', () => {
    const track = document.getElementById('home-cars-grid');
    if (!track) return;
    const jarak = () => Math.max(0, track.scrollWidth - track.parentElement.clientWidth + 2 * parseFloat(getComputedStyle(track.parentElement).paddingLeft));
    gsap.to(track, { x: () => -jarak(), ease: 'none', scrollTrigger: { trigger: '.rd-catalog', start: 'top 64px', end: () => '+=' + jarak(), pin: true, scrub: 1, invalidateOnRefresh: true } });
    document.querySelectorAll('.home-cat-btn').forEach(b => b.addEventListener('click', () => requestAnimationFrame(() => ScrollTrigger.refresh())));
  });

  // angka naik dari nol
  document.querySelectorAll('[data-count]').forEach(el => {
    const text = el.textContent.trim(), m = text.match(/^(\d+)(.*)$/);
    if (!m) return;
    const n = { v: 0 };
    gsap.to(n, { v: +m[1], duration: 1.4, ease: 'power2.out', scrollTrigger: { trigger: el, start: 'top 90%' },
      onUpdate: () => el.textContent = Math.round(n.v) + m[2] });
  });

  story();
  addEventListener('load', () => ScrollTrigger.refresh());

  function addBackgrounds() {
    document.querySelectorAll('[data-bg]').forEach(sec => {
      const img = Object.assign(document.createElement('img'), { className: 'rd-bg', src: sec.dataset.bg, alt: '' });
      img.setAttribute('data-parallax', '');
      sec.prepend(img);
    });
  }

  // foto berganti mengikuti langkah
  function story() {
    const imgs = document.querySelectorAll('.rd-story-media img');
    const steps = document.querySelectorAll('.rd-step');
    if (!imgs.length || !('IntersectionObserver' in window)) return;
    const io = new IntersectionObserver(list => list.forEach(e => {
      if (!e.isIntersecting) return;
      const i = [...steps].indexOf(e.target);
      imgs.forEach((img, n) => img.classList.toggle('is-on', n === i));
    }), { rootMargin: '-45% 0px -45% 0px' });
    steps.forEach(s => io.observe(s));
  }
})();
