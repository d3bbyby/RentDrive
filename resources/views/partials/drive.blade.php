{{-- HR-V berjalan di bawah layar mengikuti scroll halaman. --}}
<div id="rd-road" class="rd-road" aria-hidden="true">
    <div class="rd-road-lane"></div>
    <div class="rd-road-car">
        <span class="rd-road-dust"></span>
        <img src="{{ asset('images/hero-hrv.webp') }}" width="1400" height="781" alt="">
    </div>
</div>
<style>
    .rd-road { --car: 92px; position: fixed; left: 0; right: 0; bottom: 0; height: 30px; z-index: 30; pointer-events: none;
        background: linear-gradient(180deg, #2a2620, #12100d); border-top: 1px solid rgba(235,181,106,.45); transition: translate .4s ease; }
    .rd-road.is-hidden { translate: 0 90px; }
    .rd-road-lane { position: absolute; left: 0; right: 0; top: 50%; height: 2px; margin-top: -1px; opacity: .75;
        background: repeating-linear-gradient(90deg, #ebb56a 0 22px, transparent 22px 44px); }
    .rd-road-car { position: absolute; left: 0; bottom: 6px; width: var(--car); will-change: transform; }
    .rd-road-car img { display: block; width: 100%; height: auto; filter: drop-shadow(0 5px 4px rgba(0,0,0,.55)); }
    .rd-road.is-moving img { animation: rdBounce .32s ease-in-out infinite alternate; }
    .rd-road-dust { position: absolute; right: 92%; bottom: 12%; width: 55%; height: 38%; opacity: 0; transition: opacity .25s;
        background: repeating-linear-gradient(180deg, transparent 0 5px, rgba(235,181,106,.7) 5px 6px);
        -webkit-mask-image: linear-gradient(90deg, transparent, #000); mask-image: linear-gradient(90deg, transparent, #000); }
    .rd-road.is-moving .rd-road-dust { opacity: 1; }
    .rd-road.is-reverse .rd-road-dust { opacity: 0; }
    @keyframes rdBounce { to { translate: 0 -1.5px; } }

    /* beri ruang agar footer & tombol WhatsApp tidak tertutup */
    body { padding-bottom: 30px; }
    a[aria-label="Chat WhatsApp RentDrive"] { bottom: 5.25rem; }
    @media (min-width: 640px) { .rd-road { --car: 132px; } }
    @media (prefers-reduced-motion: reduce) {
        .rd-road { display: none; }
        body { padding-bottom: 0; }
        a[aria-label="Chat WhatsApp RentDrive"] { bottom: 1.25rem; }
    }
</style>
<script>
(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const road = document.getElementById('rd-road');
    const car = road.querySelector('.rd-road-car');
    const lane = road.querySelector('.rd-road-lane');
    const hero = document.getElementById('rd-hero');
    let pos = 0, target = 0, raf = 0, idle;

    function measure() {
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        // Di beranda, jalur muncul setelah mobil besar di hero terlewati.
        const start = hero ? Math.min(hero.offsetHeight * .7, max * .5) : 0;
        target = max > start ? Math.min(1, Math.max(0, (y - start) / (max - start))) : 0;
        road.classList.toggle('is-hidden', !!hero && y < start);
        hero?.style.setProperty('--sy', Math.min(1, y / hero.offsetHeight).toFixed(3));
        if (!raf) raf = requestAnimationFrame(move);
    }

    function move() {
        const step = (target - pos) * .12;
        pos = Math.abs(target - pos) < .0005 ? target : pos + step;
        const x = 8 + pos * (document.documentElement.clientWidth - car.offsetWidth - 16);
        car.style.transform = `translateX(${x}px)`;
        lane.style.backgroundPositionX = `${-window.scrollY * .6}px`;
        raf = pos === target ? 0 : requestAnimationFrame(move);
    }

    let lastY = window.scrollY;
    window.addEventListener('scroll', () => {
        road.classList.add('is-moving');
        road.classList.toggle('is-reverse', window.scrollY < lastY);
        lastY = window.scrollY;
        clearTimeout(idle);
        idle = setTimeout(() => road.classList.remove('is-moving'), 180);
        measure();
    }, { passive: true });
    window.addEventListener('resize', measure);
    window.addEventListener('load', measure);
    if ('ResizeObserver' in window) new ResizeObserver(measure).observe(document.body);
    measure();
})();
</script>
