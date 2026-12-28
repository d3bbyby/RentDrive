/* RentDrive — hero: parallax 3D mengikuti kursor/sentuhan + tombol jeda. */
(() => {
  const hero = document.getElementById('rd-hero');
  if (!hero) return;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const btn = document.getElementById('rd-scene-toggle');
  let paused = false;

  if (btn && !reduce) {
    btn.hidden = false;
    btn.addEventListener('click', () => {
      paused = !paused;
      hero.classList.toggle('is-paused', paused);
      btn.textContent = paused ? 'Putar animasi' : 'Jeda animasi';
      btn.setAttribute('aria-pressed', String(paused));
    });
  }
  if (reduce) return;

  const tilt = (x, y) => {
    hero.style.setProperty('--mx', x.toFixed(3));
    hero.style.setProperty('--my', y.toFixed(3));
  };
  hero.addEventListener('pointermove', e => {
    if (paused) return;
    const r = hero.getBoundingClientRect();
    tilt((e.clientX - r.left) / r.width - .5, (e.clientY - r.top) / r.height - .5);
  });
  hero.addEventListener('pointerleave', () => { if (!paused) tilt(0, 0); });
})();
