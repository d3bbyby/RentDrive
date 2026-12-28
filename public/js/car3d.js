// Mobil 3D yang berputar searah jarum jam mengikuti scroll
import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/addons/loaders/DRACOLoader.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

// MPV 7 penumpang yang dibentuk langsung dari kode (dipakai jika tidak ada public/models/car.glb)
function buatMPV() {
  const car = new THREE.Group();
  const bahan = (color, o = {}) => new THREE.MeshPhysicalMaterial({ color, roughness: 0.35, metalness: 0.2, ...o });
  const cat = bahan(0x17181c, { metalness: 0.7, clearcoat: 1, clearcoatRoughness: 0.05 });
  const kaca = bahan(0x0b1118, { roughness: 0.05, metalness: 0.9 });
  const krom = bahan(0xdfe3e8, { roughness: 0.15, metalness: 1 });
  const karet = bahan(0x0c0c0c, { roughness: 0.9, metalness: 0 });
  const tambah = (geo, mat, x = 0, y = 0, z = 0) => {
    const m = new THREE.Mesh(geo, mat);
    m.position.set(x, y, z);
    car.add(m);
    return m;
  };
  // bentuk dari samping (x = panjang, depan di +x), lalu ditebalkan
  const tebal = (gambar, lebar, mat, bevel) => {
    const s = new THREE.Shape();
    gambar(s);
    const g = new THREE.ExtrudeGeometry(s, { depth: lebar - bevel * 2, bevelThickness: bevel, bevelSize: bevel, bevelOffset: -bevel, bevelSegments: 5, curveSegments: 32 });
    g.center();
    g.computeBoundingBox();
    const b = new THREE.Box2().setFromPoints(s.getPoints(32));
    g.translate((b.min.x + b.max.x) / 2, (b.min.y + b.max.y) / 2, 0);
    return tambah(g, mat);
  };
  tebal(s => {
    s.moveTo(-2.2, 0.42);
    s.lineTo(-1.94, 0.42); s.absarc(-1.42, 0.42, 0.52, Math.PI, 0, true);
    s.lineTo(0.9, 0.42); s.absarc(1.42, 0.42, 0.52, Math.PI, 0, true);
    s.lineTo(2.2, 0.42); s.quadraticCurveTo(2.34, 0.55, 2.28, 0.92);
    s.quadraticCurveTo(2.2, 1.08, 1.2, 1.22);
    s.lineTo(-2.2, 1.28); s.quadraticCurveTo(-2.3, 0.9, -2.2, 0.42);
  }, 1.9, cat, 0.14);
  tebal(s => { // kabin kaca
    s.moveTo(-2.18, 1.2); s.lineTo(1.28, 1.16); s.lineTo(0.35, 1.84);
    s.quadraticCurveTo(-0.7, 1.95, -1.95, 1.82); s.lineTo(-2.18, 1.2);
  }, 1.72, kaca, 0.08);
  tebal(s => { // atap
    s.moveTo(-2.02, 1.8); s.lineTo(0.4, 1.81); s.quadraticCurveTo(-0.6, 2.04, -2.02, 1.8);
  }, 1.74, cat, 0.04);
  for (const x of [-1.62, -0.6, 0.3]) tambah(new THREE.BoxGeometry(0.1, 0.66, 1.74), cat, x, 1.52, 0); // pilar

  const ban = new THREE.TorusGeometry(0.31, 0.13, 20, 48);
  const cakram = new THREE.CylinderGeometry(0.26, 0.26, 0.2, 40).rotateX(Math.PI / 2);
  for (const x of [-1.42, 1.42]) for (const sisi of [-1, 1]) {
    const z = sisi * 0.86;
    tambah(ban, karet, x, 0.44, z);
    tambah(cakram, karet, x, 0.44, z);
    tambah(new THREE.TorusGeometry(0.24, 0.025, 10, 48), krom, x, 0.44, z + sisi * 0.11);
    for (let i = 0; i < 5; i++) tambah(new THREE.BoxGeometry(0.06, 0.46, 0.03), krom, x, 0.44, z + sisi * 0.11).rotation.z = i * Math.PI / 5;
  }
  const lampu = bahan(0xffffff, { emissive: 0xfff1cc, emissiveIntensity: 1.2 });
  const rem = bahan(0xaa0a0a, { emissive: 0x880000 });
  for (const sisi of [-1, 1]) {
    tambah(new THREE.BoxGeometry(0.08, 0.1, 0.44), lampu, 2.27, 0.94, sisi * 0.6);
    tambah(new THREE.BoxGeometry(0.08, 0.42, 0.18), rem, -2.25, 1.02, sisi * 0.76);
    tambah(new THREE.BoxGeometry(0.2, 0.16, 0.26), krom, 0.95, 1.33, sisi * 1.04); // spion
    tambah(new THREE.BoxGeometry(1.7, 0.07, 0.05), krom, -0.02, 0.5, sisi * 0.96); // list bawah
    for (const x of [-0.75, 0.25]) tambah(new THREE.BoxGeometry(0.22, 0.05, 0.04), krom, x, 1.05, sisi * 0.955); // gagang pintu
  }
  tambah(new THREE.BoxGeometry(0.06, 0.3, 0.9), karet, 2.27, 0.68, 0); // grill
  tambah(new THREE.BoxGeometry(0.07, 0.03, 0.96), krom, 2.28, 0.85, 0);

  const c = Object.assign(document.createElement('canvas'), { width: 256, height: 80 });
  const g = c.getContext('2d');
  g.fillStyle = '#1d1109'; g.fillRect(0, 0, 256, 80);
  g.fillStyle = '#e8d2ac'; g.font = 'bold 36px sans-serif'; g.textAlign = 'center'; g.fillText('RENTDRIVE', 128, 53);
  const tulisan = new THREE.CanvasTexture(c);
  tulisan.colorSpace = THREE.SRGBColorSpace;
  const pelat = new THREE.MeshBasicMaterial({ map: tulisan });
  tambah(new THREE.PlaneGeometry(0.6, 0.18), pelat, 2.33, 0.6, 0).rotation.y = Math.PI / 2;
  tambah(new THREE.PlaneGeometry(0.6, 0.18), pelat, -2.3, 0.8, 0).rotation.y = -Math.PI / 2;
  return car;
}

const canvas = document.getElementById('rd-3d');
const section = canvas.closest('.rd-spin');
const gagal = () => {
  const img = Object.assign(new Image(), { src: canvas.dataset.fallback, alt: '' });
  img.style.cssText = 'position:absolute;inset:0;margin:auto;max-width:min(86%,900px);max-height:62%;filter:drop-shadow(0 24px 18px rgba(66,39,22,.35))';
  canvas.replaceWith(img);
  if (window.gsap) gsap.fromTo(img, { xPercent: -60, scale: 0.8, opacity: 0 }, { xPercent: 0, scale: 1, opacity: 1, ease: 'none',
    scrollTrigger: { trigger: section, start: 'top bottom', end: () => '+=' + innerHeight * 2.5, scrub: 1 } });
};

try {
  const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  const scene = new THREE.Scene();
  scene.environment = new THREE.PMREMGenerator(renderer).fromScene(new RoomEnvironment(), 0.04).texture;
  const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 100);
  const turntable = new THREE.Group();
  turntable.rotation.y = Math.PI * 0.8;
  scene.add(turntable);

  const floor = new THREE.Mesh(new THREE.RingGeometry(2.9, 3, 96), new THREE.MeshBasicMaterial({ color: 0xb9793a, side: THREE.DoubleSide }));
  floor.rotation.x = -Math.PI / 2;
  scene.add(floor);

  const draco = new DRACOLoader().setDecoderPath('https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/libs/draco/gltf/');
  const pasang = car => {
    // ukuran dan posisi disesuaikan otomatis supaya pas di lingkaran
    const box = new THREE.Box3().setFromObject(car);
    const size = box.getSize(new THREE.Vector3());
    car.scale.setScalar(4.4 / Math.max(size.x, size.z));
    box.setFromObject(car);
    const tengah = box.getCenter(new THREE.Vector3());
    car.position.sub(new THREE.Vector3(tengah.x, box.min.y, tengah.z));
    turntable.add(car);
    draw();
  };
  new GLTFLoader().setDRACOLoader(draco).load(canvas.dataset.model, gltf => pasang(gltf.scene), undefined, () => pasang(buatMPV()));

  const draw = () => renderer.render(scene, camera);
  const resize = () => {
    const w = section.clientWidth, h = section.clientHeight;
    renderer.setSize(w, h, false);
    camera.aspect = w / h;
    const jauh = Math.max(9, 9.5 / camera.aspect); // layar sempit: kamera mundur
    camera.position.set(0, jauh * 0.28, jauh);
    camera.lookAt(0, 0.5, 0);
    camera.updateProjectionMatrix();
    draw();
  };
  addEventListener('resize', resize);
  resize();

  if (window.gsap && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    // rotasi y negatif = searah jarum jam dilihat dari atas
    gsap.to(turntable.rotation, { y: `-=${Math.PI * 2}`, ease: 'none', onUpdate: draw,
      scrollTrigger: { trigger: section, start: 'top 64px', end: '+=200%', pin: true, scrub: 1 } });
    ScrollTrigger.sort();
    ScrollTrigger.refresh();
  }
} catch (e) {
  console.error(e);
  gagal();
}
