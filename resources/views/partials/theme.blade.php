{{-- Tema RentDrive: grafit hangat + tembaga senja. Ubah warna di sini saja. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    display: ['Archivo', 'sans-serif']
                },
                colors: {
                    accent: { 50:'#fbf5ea', 100:'#f4e7d0', 200:'#e8d2ac', 300:'#d9b57f', 400:'#c8955a', 500:'#a9713b', 600:'#8a5429', 700:'#6f421f', 800:'#57331a', 900:'#422716', 950:'#28170d' },
                    ink:    { 50:'#faf6ee', 100:'#f1e9dc', 200:'#e5d8c4', 300:'#cdbba2', 400:'#7a654f', 500:'#685441', 600:'#5c4a3a', 700:'#46362a', 800:'#33251b', 900:'#2a1b10', 950:'#1d1109' }
                }
            }
        }
    }
</script>
<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #faf6ee; color: #1c1915; }
    main h1, main h2, .font-display { font-family: 'Archivo', sans-serif; letter-spacing: -.012em; font-weight: 600; }

    a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
        outline: 3px solid #c97722; outline-offset: 2px;
    }
    input, select, textarea { accent-color: #a85a17; }
    ::selection { background: #f1d3a6; color: #1c1915; }

    /* Kepala halaman gelap dengan garis kontur peta + marka jalan bergerak */
    .page-hero {
        position: relative; isolation: isolate; overflow: hidden; color: #fff;
        background:
            radial-gradient(90% 120% at 88% 0%, rgba(201,119,34,.45), transparent 60%),
            linear-gradient(135deg, #14110e 0%, #221b18 55%, #3a2420 100%);
    }
    .page-hero::before {
        content: ""; position: absolute; inset: 0; z-index: -1; opacity: .13;
        background: repeating-radial-gradient(ellipse 120% 90% at 100% 110%, transparent 0 34px, #f1d3a6 35px 36px);
    }
    .page-hero::after {
        content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 3px;
        background: repeating-linear-gradient(90deg, #e2983f 0 34px, transparent 34px 60px);
        animation: roadMove 1.6s linear infinite;
    }
    @keyframes roadMove { to { background-position-x: -60px; } }

    .modern-card { transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
    .modern-card:hover { transform: translateY(-4px); box-shadow: 0 22px 40px -20px rgba(90,47,21,.3); border-color: #e2983f; }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/rd.css') }}?v={{ filemtime(public_path('css/rd.css')) }}">
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
<script defer src="{{ asset('js/motion.js') }}?v={{ filemtime(public_path('js/motion.js')) }}"></script>
