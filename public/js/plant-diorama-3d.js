import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

/**
 * Interactive 3D WebGL Diorama — Pabrik PT. Semen Tonasa (Unit OHS)
 * Real-time Retina HD rendering, 360° OrbitControls, Sketchfab-style
 * smooth camera fly-to, 3D-projected annotation pins, and subtle animations.
 */
export function initPlantDiorama3D(config) {
  const {
    container,
    pinsLayer,
    fallbackImg,
    logoUrl,
    k3LogoUrl,
    zones,
    onZoneChange,
    onReady,
  } = config;

  if (!container) return null;

  // Deteksi dukungan WebGL
  const testCanvas = document.createElement('canvas');
  const gl = testCanvas.getContext('webgl2') || testCanvas.getContext('webgl');
  if (!gl) return null;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ===== Scene, Camera, Renderer =====
  const scene = new THREE.Scene();

  const width = container.clientWidth || 600;
  const height = container.clientHeight || 520;

  const camera = new THREE.PerspectiveCamera(32, width / height, 0.1, 120);
  const DEFAULT_CAM_POS = new THREE.Vector3(3.6, 12.2, 20.6);
  const DEFAULT_TARGET = new THREE.Vector3(0.0, 1.45, 0.0);
  camera.position.copy(DEFAULT_CAM_POS);

  const renderer = new THREE.WebGLRenderer({
    antialias: true,
    alpha: true,
    powerPreference: 'high-performance',
  });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.setSize(width, height);
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.06;
  renderer.outputColorSpace = THREE.SRGBColorSpace;

  renderer.domElement.style.width = '100%';
  renderer.domElement.style.height = '100%';
  renderer.domElement.style.display = 'block';
  renderer.domElement.style.outline = 'none';
  container.appendChild(renderer.domElement);

  // ===== OrbitControls (360° Smooth Damping) =====
  const controls = new OrbitControls(camera, renderer.domElement);
  controls.target.copy(DEFAULT_TARGET);
  controls.enableDamping = true;
  controls.dampingFactor = 0.065;
  controls.enablePan = false;
  controls.minDistance = 4.2;
  controls.maxDistance = 28;
  controls.minPolarAngle = 0.28;
  controls.maxPolarAngle = Math.PI / 2 - 0.12;
  controls.rotateSpeed = 0.72;
  controls.zoomSpeed = 0.85;
  controls.autoRotate = !reduceMotion;
  controls.autoRotateSpeed = 0.42;
  controls.update();

  // ===== Studio Lighting =====
  const hemiLight = new THREE.HemisphereLight(0xf8fafc, 0xcbd5e1, 0.95);
  hemiLight.position.set(0, 16, 0);
  scene.add(hemiLight);

  const sunLight = new THREE.DirectionalLight(0xfffbeb, 1.55);
  sunLight.position.set(11, 17, 10);
  sunLight.castShadow = true;
  sunLight.shadow.mapSize.set(2048, 2048);
  sunLight.shadow.camera.near = 2;
  sunLight.shadow.camera.far = 38;
  const d = 9.5;
  sunLight.shadow.camera.left = -d;
  sunLight.shadow.camera.right = d;
  sunLight.shadow.camera.top = d;
  sunLight.shadow.camera.bottom = -d;
  sunLight.shadow.bias = -0.0005;
  sunLight.shadow.normalBias = 0.025;
  scene.add(sunLight);

  const rimLight = new THREE.DirectionalLight(0x6ee7b7, 0.55);
  rimLight.position.set(-12, 8, -10);
  scene.add(rimLight);

  const fillLight = new THREE.DirectionalLight(0xe0f2fe, 0.35);
  fillLight.position.set(-8, 6, 10);
  scene.add(fillLight);

  // ===== Shared Materials =====
  const mat = {
    concrete: new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.84, metalness: 0.04 }),
    siloWhite: new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.62, metalness: 0.06 }),
    deck: new THREE.MeshStandardMaterial({ color: 0xe8eef4, roughness: 0.88, metalness: 0.03 }),
    emeraldDark: new THREE.MeshStandardMaterial({ color: 0x065f46, roughness: 0.52, metalness: 0.12 }),
    emeraldMid: new THREE.MeshStandardMaterial({ color: 0x059669, roughness: 0.48, metalness: 0.1 }),
    emeraldBright: new THREE.MeshStandardMaterial({ color: 0x10b981, roughness: 0.45, metalness: 0.08 }),
    grass: new THREE.MeshStandardMaterial({ color: 0x34d399, roughness: 0.85, metalness: 0.02 }),
    road: new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.9, metalness: 0.04 }),
    roadLine: new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.7 }),
    steel: new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.42, metalness: 0.55 }),
    steelLight: new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.45, metalness: 0.48 }),
    steelDark: new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.45, metalness: 0.55 }),
    kilnBody: new THREE.MeshStandardMaterial({ color: 0x7c8a99, roughness: 0.48, metalness: 0.52 }),
    kilnHot: new THREE.MeshStandardMaterial({
      color: 0xf97316,
      emissive: 0xea580c,
      emissiveIntensity: 1.25,
      roughness: 0.35,
      metalness: 0.2,
    }),
    safetyYellow: new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.48, metalness: 0.1 }),
    safetyRed: new THREE.MeshStandardMaterial({ color: 0xdc2626, roughness: 0.45, metalness: 0.1 }),
    glass: new THREE.MeshStandardMaterial({ color: 0x38bdf8, roughness: 0.15, metalness: 0.25, transparent: true, opacity: 0.78 }),
    ceramic: new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.35, metalness: 0.15 }),
    blueAccent: new THREE.MeshStandardMaterial({ color: 0x2563eb, roughness: 0.42, metalness: 0.18 }),
    trunk: new THREE.MeshStandardMaterial({ color: 0x78553a, roughness: 0.9 }),
    foliage1: new THREE.MeshStandardMaterial({ color: 0x059669, roughness: 0.78 }),
    foliage2: new THREE.MeshStandardMaterial({ color: 0x10b981, roughness: 0.75 }),
    tire: new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.85 }),
  };

  const root = new THREE.Group();
  scene.add(root);

  // Soft floating ground shadow below the island
  const shadowCanvas = document.createElement('canvas');
  shadowCanvas.width = 256;
  shadowCanvas.height = 256;
  const sCtx = shadowCanvas.getContext('2d');
  const sGrad = sCtx.createRadialGradient(128, 128, 14, 128, 128, 124);
  sGrad.addColorStop(0, 'rgba(6, 78, 59, 0.24)');
  sGrad.addColorStop(0.55, 'rgba(6, 78, 59, 0.10)');
  sGrad.addColorStop(1, 'rgba(6, 78, 59, 0)');
  sCtx.fillStyle = sGrad;
  sCtx.fillRect(0, 0, 256, 256);
  const floatShadow = new THREE.Mesh(
    new THREE.PlaneGeometry(14.5, 13.0),
    new THREE.MeshBasicMaterial({
      map: new THREE.CanvasTexture(shadowCanvas),
      transparent: true,
      depthWrite: false,
    })
  );
  floatShadow.rotation.x = -Math.PI / 2;
  floatShadow.position.y = -1.52;
  scene.add(floatShadow);

  // Helper: Rounded Rectangle Shape
  function roundedRectShape(w, h, r) {
    const s = new THREE.Shape();
    const x = -w / 2;
    const y = -h / 2;
    s.moveTo(x + r, y);
    s.lineTo(x + w - r, y);
    s.quadraticCurveTo(x + w, y, x + w, y + r);
    s.lineTo(x + w, y + h - r);
    s.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    s.lineTo(x + r, y + h);
    s.quadraticCurveTo(x, y + h, x, y + h - r);
    s.lineTo(x, y + r);
    s.quadraticCurveTo(x, y, x + r, y);
    return s;
  }

  function addBox(parent, w, h, d, material, x, y, z, shadow = true) {
    const m = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), material);
    m.position.set(x, y, z);
    if (shadow) {
      m.castShadow = true;
      m.receiveShadow = true;
    }
    parent.add(m);
    return m;
  }

  function addCyl(parent, rt, rb, h, segs, material, x, y, z, shadow = true) {
    const m = new THREE.Mesh(new THREE.CylinderGeometry(rt, rb, h, segs), material);
    m.position.set(x, y, z);
    if (shadow) {
      m.castShadow = true;
      m.receiveShadow = true;
    }
    parent.add(m);
    return m;
  }

  // ===== 1. ISOMETRIC ROUNDED PLINTH BASE =====
  const baseGroup = new THREE.Group();
  root.add(baseGroup);

  function buildSlab(w, d, height, radius, yTop, material) {
    const shape = roundedRectShape(w, d, radius);
    const geo = new THREE.ExtrudeGeometry(shape, {
      depth: height,
      bevelEnabled: true,
      bevelThickness: 0.06,
      bevelSize: 0.06,
      bevelSegments: 3,
    });
    geo.rotateX(Math.PI / 2);
    const mesh = new THREE.Mesh(geo, material);
    mesh.position.y = yTop;
    mesh.castShadow = true;
    mesh.receiveShadow = true;
    baseGroup.add(mesh);
    return mesh;
  }

  buildSlab(11.4, 10.0, 0.22, 0.9, -0.06, mat.deck);
  buildSlab(11.55, 10.15, 0.14, 0.95, -0.28, mat.emeraldBright);
  buildSlab(11.6, 10.2, 0.56, 0.98, -0.44, mat.emeraldDark);

  // Roads (y = 0.01)
  addBox(baseGroup, 10.2, 0.03, 1.38, mat.road, 0, 0.015, 2.95, false).receiveShadow = true;
  addBox(baseGroup, 1.24, 0.03, 6.9, mat.road, 0.1, 0.015, -0.65, false).receiveShadow = true;

  // Dashed lane lines
  for (let lx = -4.5; lx <= 4.5; lx += 0.95) {
    if (Math.abs(lx - 0.1) < 0.7) continue;
    addBox(baseGroup, 0.45, 0.012, 0.07, mat.roadLine, lx, 0.034, 2.95, false);
  }
  for (let lz = -3.6; lz <= 1.8; lz += 0.9) {
    addBox(baseGroup, 0.07, 0.012, 0.42, mat.roadLine, 0.1, 0.034, lz, false);
  }

  // Green lawn pads
  addBox(baseGroup, 3.9, 0.04, 1.0, mat.grass, -2.9, 0.02, 4.18, false).receiveShadow = true;
  addBox(baseGroup, 3.5, 0.04, 0.95, mat.grass, 3.0, 0.02, 4.18, false).receiveShadow = true;
  addBox(baseGroup, 3.4, 0.04, 0.75, mat.grass, -3.1, 0.02, -4.3, false).receiveShadow = true;
  addBox(baseGroup, 3.4, 0.04, 0.75, mat.grass, 3.0, 0.02, -4.3, false).receiveShadow = true;

  // ===== 2. ZONE 1 — SILO KEMBAR + LOGO RESMI PT. SEMEN TONASA =====
  const siloGroup = new THREE.Group();
  root.add(siloGroup);

  function buildSilo(x, z, r, h, withLogo) {
    const g = new THREE.Group();
    g.position.set(x, 0, z);
    siloGroup.add(g);

    // Base plinth ring
    addCyl(g, r + 0.14, r + 0.18, 0.32, 32, mat.steelLight, 0, 0.16, 0);
    // Main concrete cylinder
    addCyl(g, r, r, h, 36, mat.siloWhite, 0, 0.32 + h / 2, 0);
    // Structural rings
    addCyl(g, r + 0.04, r + 0.04, 0.1, 36, mat.steelLight, 0, 0.32 + h * 0.3, 0);
    addCyl(g, r + 0.04, r + 0.04, 0.1, 36, mat.steelLight, 0, 0.32 + h * 0.68, 0);
    // Top rim & dome
    addCyl(g, r + 0.08, r + 0.04, 0.16, 36, mat.concrete, 0, 0.32 + h + 0.08, 0);
    const dome = new THREE.Mesh(
      new THREE.SphereGeometry(r * 0.94, 28, 16, 0, Math.PI * 2, 0, Math.PI * 0.42),
      mat.siloWhite
    );
    dome.position.y = 0.32 + h + 0.12;
    dome.scale.y = 0.46;
    dome.castShadow = true;
    g.add(dome);

    // Safety handrail ring around top
    const rail = new THREE.Mesh(new THREE.TorusGeometry(r + 0.02, 0.028, 8, 32), mat.emeraldMid);
    rail.rotation.x = Math.PI / 2;
    rail.position.y = 0.32 + h + 0.34;
    g.add(rail);

    // Rooftop dust collector unit
    addBox(g, 0.55, 0.42, 0.55, mat.steelLight, 0, 0.32 + h + 0.42, 0);

    // Curved Official PT. Semen Tonasa Logo
    if (withLogo && logoUrl) {
      const loader = new THREE.TextureLoader();
      loader.load(logoUrl, (tex) => {
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy());
        const logoGeo = new THREE.CylinderGeometry(
          r + 0.028,
          r + 0.028,
          1.45,
          28,
          1,
          true,
          Math.PI * 0.03,
          Math.PI * 0.42
        );
        const logoMat = new THREE.MeshStandardMaterial({
          map: tex,
          transparent: true,
          alphaTest: 0.05,
          roughness: 0.42,
          metalness: 0.05,
          polygonOffset: true,
          polygonOffsetFactor: -1,
        });
        const logoMesh = new THREE.Mesh(logoGeo, logoMat);
        logoMesh.position.y = 0.32 + h * 0.54;
        g.add(logoMesh);
      });
    }
  }

  buildSilo(-3.1, -0.85, 1.15, 3.85, true);
  buildSilo(-2.3, -2.95, 1.02, 3.6, false);

  // Connecting Steel Catwalk Bridge between silos
  const bridge = new THREE.Group();
  bridge.position.set(-2.7, 4.18, -1.9);
  bridge.rotation.y = Math.atan2(-0.8, 2.1);
  siloGroup.add(bridge);
  addBox(bridge, 0.56, 0.08, 2.35, mat.steelDark, 0, 0, 0);
  addBox(bridge, 0.04, 0.34, 2.35, mat.safetyYellow, -0.26, 0.2, 0);
  addBox(bridge, 0.04, 0.34, 2.35, mat.safetyYellow, 0.26, 0.2, 0);

  // External Caged Stair Tower beside silos
  const stairX = -4.55;
  const stairZ = -1.65;
  for (const [dx, dz] of [[-0.22, -0.22], [0.22, -0.22], [-0.22, 0.22], [0.22, 0.22]]) {
    addBox(siloGroup, 0.06, 4.2, 0.06, mat.steel, stairX + dx, 2.1, stairZ + dz);
  }
  for (let sy = 0.6; sy <= 4.1; sy += 0.7) {
    addBox(siloGroup, 0.48, 0.05, 0.48, mat.steelLight, stairX, sy, stairZ);
  }

  // Elevated Conveyor Gallery from Silos to Preheater Tower
  const convStart = new THREE.Vector3(-1.85, 3.65, -2.35);
  const convEnd = new THREE.Vector3(1.65, 4.35, -2.45);
  const convDir = new THREE.Vector3().subVectors(convEnd, convStart);
  const convLen = convDir.length();
  const convMesh = new THREE.Mesh(new THREE.BoxGeometry(convLen, 0.42, 0.44), mat.steelLight);
  convMesh.position.copy(convStart).addScaledVector(convDir, 0.5);
  convMesh.quaternion.setFromUnitVectors(new THREE.Vector3(1, 0, 0), convDir.clone().normalize());
  convMesh.castShadow = true;
  siloGroup.add(convMesh);

  // Conveyor support columns
  addBox(siloGroup, 0.14, 3.9, 0.14, mat.steel, -0.7, 1.95, -2.4);
  addBox(siloGroup, 0.14, 4.1, 0.14, mat.steel, 0.85, 2.05, -2.42);

  // ===== 3. ZONE 2 — MENARA PREHEATER & ROTARY KILN (ANIMATED) =====
  const kilnZone = new THREE.Group();
  root.add(kilnZone);

  // Preheater 5-tier industrial tower
  const phX = 2.45;
  const phZ = -2.45;
  const phW = 2.05;
  const phD = 1.9;
  const phH = 5.0;

  // Concrete base pad
  addBox(kilnZone, phW + 0.4, 0.24, phD + 0.4, mat.concrete, phX, 0.12, phZ);

  // 4 Steel corner pillars
  for (const [dx, dz] of [[-1, -1], [1, -1], [-1, 1], [1, 1]]) {
    addBox(kilnZone, 0.14, phH, 0.14, mat.steelDark, phX + dx * (phW / 2 - 0.08), phH / 2 + 0.24, phZ + dz * (phD / 2 - 0.08));
  }

  // 5 Floor decks + railings + cyclone drums
  for (let i = 1; i <= 5; i++) {
    const fy = 0.24 + i * 0.96;
    addBox(kilnZone, phW, 0.09, phD, mat.steelLight, phX, fy, phZ);
    // Thin safety railing around deck
    addBox(kilnZone, phW, 0.04, 0.04, mat.emeraldBright, phX, fy + 0.28, phZ + phD / 2);
    addBox(kilnZone, phW, 0.04, 0.04, mat.emeraldBright, phX, fy + 0.28, phZ - phD / 2);
    addBox(kilnZone, 0.04, 0.04, phD, mat.emeraldBright, phX + phW / 2, fy + 0.28, phZ);
    addBox(kilnZone, 0.04, 0.04, phD, mat.emeraldBright, phX - phW / 2, fy + 0.28, phZ);
  }

  // Cyclone separator cylinders inside preheater
  addCyl(kilnZone, 0.36, 0.26, 1.3, 20, mat.concrete, phX - 0.38, 2.2, phZ - 0.15);
  addCyl(kilnZone, 0.36, 0.26, 1.3, 20, mat.concrete, phX + 0.38, 3.2, phZ + 0.15);
  addCyl(kilnZone, 0.32, 0.24, 1.2, 20, mat.steelLight, phX - 0.25, 4.1, phZ + 0.2);

  // Exhaust Chimney Stack
  addCyl(kilnZone, 0.22, 0.34, 1.65, 22, mat.steel, phX + 0.35, phH + 0.95, phZ - 0.2);
  addCyl(kilnZone, 0.25, 0.25, 0.14, 22, mat.safetyRed, phX + 0.35, phH + 1.55, phZ - 0.2);

  // Rising 3D Steam Particles above chimney
  const steamGroup = new THREE.Group();
  steamGroup.position.set(phX + 0.35, phH + 1.85, phZ - 0.2);
  kilnZone.add(steamGroup);

  const steamParticles = [];
  const steamGeo = new THREE.SphereGeometry(0.18, 12, 10);
  for (let i = 0; i < 14; i++) {
    const sMat = new THREE.MeshBasicMaterial({
      color: i % 3 === 0 ? 0xd1fae5 : 0xffffff,
      transparent: true,
      opacity: 0.55,
      depthWrite: false,
    });
    const p = new THREE.Mesh(steamGeo, sMat);
    const phase = i / 14;
    steamGroup.add(p);
    steamParticles.push({
      mesh: p,
      phase,
      driftX: (Math.sin(i * 2.1) * 0.28),
      driftZ: (Math.cos(i * 1.7) * 0.22),
    });
  }

  // Rotating 3D Rotary Kiln
  const kilnPivot = new THREE.Group();
  kilnPivot.position.set(2.55, 1.18, 0.05);
  kilnPivot.rotation.x = 0.07; // Slight realistic downward kiln incline
  kilnZone.add(kilnPivot);

  const kilnTubeGroup = new THREE.Group();
  kilnPivot.add(kilnTubeGroup);

  // Main horizontal cylinder along Z axis
  const kilnCyl = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.42, 3.05, 28), mat.kilnBody);
  kilnCyl.rotation.x = Math.PI / 2;
  kilnCyl.castShadow = true;
  kilnCyl.receiveShadow = true;
  kilnTubeGroup.add(kilnCyl);

  // Glowing hot burner band
  const hotBand = new THREE.Mesh(new THREE.CylinderGeometry(0.435, 0.435, 0.62, 28), mat.kilnHot);
  hotBand.rotation.x = Math.PI / 2;
  hotBand.position.z = 0.72;
  kilnTubeGroup.add(hotBand);

  // Metallic riding rings (tyres) + longitudinal ribs so rotation is visibly crisp!
  for (const rz of [-0.95, 0.0, 0.95]) {
    const ring = new THREE.Mesh(new THREE.TorusGeometry(0.47, 0.055, 10, 28), mat.steelDark);
    ring.position.z = rz;
    ring.castShadow = true;
    kilnTubeGroup.add(ring);
  }
  for (let a = 0; a < 6; a++) {
    const ang = (a / 6) * Math.PI * 2;
    const rib = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.04, 2.95), mat.steelLight);
    rib.position.set(Math.cos(ang) * 0.43, Math.sin(ang) * 0.43, 0);
    kilnTubeGroup.add(rib);
  }

  // Concrete piers supporting the rotary kiln
  for (const pz of [-0.9, 0.05, 1.0]) {
    addBox(kilnZone, 1.15, 0.78, 0.36, mat.concrete, 2.55, 0.39, pz);
    addBox(kilnZone, 0.85, 0.14, 0.28, mat.steelDark, 2.55, 0.82, pz);
  }

  // Warm Kiln PointLight
  const kilnGlowLight = new THREE.PointLight(0xff7a1a, 2.2, 4.8);
  kilnGlowLight.position.set(2.55, 1.35, 0.8);
  kilnZone.add(kilnGlowLight);

  // Clinker Cooler & Burner Hood Building
  addBox(kilnZone, 1.45, 1.25, 1.1, mat.concrete, 3.85, 0.625, 0.75);
  addBox(kilnZone, 1.54, 0.14, 1.18, mat.emeraldDark, 3.85, 1.28, 0.75);
  addBox(kilnZone, 0.9, 0.95, 0.65, mat.steelDark, 2.65, 0.78, 1.62);

  // ===== 4. ZONE 3 — GARDU LISTRIK / SUBSTATION K3 =====
  const subGroup = new THREE.Group();
  subGroup.position.set(-2.9, 0, 1.38);
  root.add(subGroup);

  // Concrete substation pad with safety yellow curb
  addBox(subGroup, 3.1, 0.14, 1.5, mat.concrete, 0, 0.07, 0);
  addBox(subGroup, 3.16, 0.06, 0.06, mat.safetyYellow, 0, 0.15, 0.75);
  addBox(subGroup, 3.16, 0.06, 0.06, mat.safetyYellow, 0, 0.15, -0.75);

  // 2 High-Voltage Transformers
  for (const tx of [-0.75, 0.25]) {
    addBox(subGroup, 0.72, 0.76, 0.68, mat.steelDark, tx, 0.52, 0.05);
    addBox(subGroup, 0.78, 0.08, 0.74, mat.steel, tx, 0.92, 0.05);
    // Cooling radiator fins
    for (let f = -0.22; f <= 0.22; f += 0.14) {
      addBox(subGroup, 0.05, 0.56, 0.76, mat.steelLight, tx + f, 0.5, 0.05);
    }
    // 3 Ceramic high-voltage bushing insulators on top
    for (const bx of [-0.2, 0, 0.2]) {
      addCyl(subGroup, 0.035, 0.05, 0.34, 10, mat.ceramic, tx + bx, 1.12, 0.05);
    }
  }

  // Steel Overhead Gantry Frame
  addBox(subGroup, 0.08, 1.65, 0.08, mat.steel, -1.25, 0.92, -0.45);
  addBox(subGroup, 0.08, 1.65, 0.08, mat.steel, 0.72, 0.92, -0.45);
  addBox(subGroup, 2.08, 0.08, 0.08, mat.steel, -0.26, 1.72, -0.45);

  // Compact Switchgear Control Room with blue electrical accent
  addBox(subGroup, 0.85, 0.95, 1.05, mat.siloWhite, 1.08, 0.61, 0.02);
  addBox(subGroup, 0.92, 0.12, 1.12, mat.blueAccent, 1.08, 1.12, 0.02);
  addBox(subGroup, 0.36, 0.26, 0.04, mat.glass, 1.08, 0.72, 0.55);

  // ===== 5. ZONE 4 — GERBANG K3, POS SECURITY & TRUK SEMEN BERGERAK =====
  const gateGroup = new THREE.Group();
  root.add(gateGroup);

  const gx = 2.85;
  const gz = 2.95;

  // Emerald & White Archway spanning the main road
  addBox(gateGroup, 0.28, 1.55, 0.28, mat.emeraldDark, gx, 0.775, gz - 0.86);
  addBox(gateGroup, 0.28, 1.55, 0.28, mat.emeraldDark, gx, 0.775, gz + 0.86);
  addBox(gateGroup, 0.44, 0.42, 2.28, mat.siloWhite, gx, 1.72, gz);
  addBox(gateGroup, 0.50, 0.12, 2.36, mat.emeraldBright, gx, 1.98, gz);

  // Logo K3 Resmi + Papan Nama pada Balok Gerbang K3 (Sisi Depan & Belakang)
  {
    const c = document.createElement('canvas');
    c.width = 768;
    c.height = 160;
    const ctx = c.getContext('2d');

    const drawSignboard = (img) => {
      ctx.fillStyle = '#ffffff';
      ctx.fillRect(0, 0, c.width, c.height);

      // Bingkai tipis emerald atas & bawah
      ctx.fillStyle = '#059669';
      ctx.fillRect(0, 0, c.width, 6);
      ctx.fillRect(0, c.height - 6, c.width, 6);

      const logoSize = 114;
      const logoX = 48;
      const logoY = (c.height - logoSize) / 2;

      if (img) {
        ctx.drawImage(img, logoX, logoY, logoSize, logoSize);
      } else {
        // Fallback vektor logo K3 instan sambil menunggu gambar termuat
        const cx = logoX + logoSize / 2;
        const cy = logoY + logoSize / 2;
        ctx.strokeStyle = '#047857';
        ctx.lineWidth = 10;
        ctx.beginPath();
        ctx.arc(cx, cy, 38, 0, Math.PI * 2);
        ctx.stroke();
        ctx.fillStyle = '#059669';
        ctx.fillRect(cx - 10, cy - 26, 20, 52);
        ctx.fillRect(cx - 26, cy - 10, 52, 20);
      }

      // Garis pemisah emerald
      ctx.fillStyle = '#10b981';
      ctx.fillRect(logoX + logoSize + 24, 34, 5, 92);

      // Teks tegas & terbaca jelas dari jauh maupun dekat
      ctx.fillStyle = '#064e3b';
      ctx.font = '800 48px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
      ctx.textBaseline = 'middle';
      ctx.fillText('UTAMAKAN K3', logoX + logoSize + 48, 62);

      ctx.fillStyle = '#047857';
      ctx.font = '700 24px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
      ctx.fillText('UNIT OHS · PT. SEMEN TONASA', logoX + logoSize + 48, 112);
    };

    drawSignboard(null);

    const signTex = new THREE.CanvasTexture(c);
    signTex.colorSpace = THREE.SRGBColorSpace;
    signTex.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy());
    const signMat = new THREE.MeshStandardMaterial({
      map: signTex,
      roughness: 0.38,
      metalness: 0.04,
      polygonOffset: true,
      polygonOffsetFactor: -2,
      polygonOffsetUnits: -2,
    });
    const signGeo = new THREE.PlaneGeometry(2.14, 0.37);

    const frontSign = new THREE.Mesh(signGeo, signMat);
    frontSign.position.set(gx + 0.236, 1.72, gz);
    frontSign.rotation.y = Math.PI / 2;
    gateGroup.add(frontSign);

    const backSign = new THREE.Mesh(signGeo, signMat);
    backSign.position.set(gx - 0.236, 1.72, gz);
    backSign.rotation.y = -Math.PI / 2;
    gateGroup.add(backSign);

    if (k3LogoUrl) {
      const k3Img = new Image();
      if (/^https?:\/\//i.test(k3LogoUrl) && !k3LogoUrl.startsWith(window.location.origin)) {
        k3Img.crossOrigin = 'anonymous';
      }
      k3Img.onload = () => {
        drawSignboard(k3Img);
        signTex.needsUpdate = true;
      };
      k3Img.src = k3LogoUrl;
    }
  }

  // Boom barrier post & arm
  addBox(gateGroup, 0.14, 0.52, 0.14, mat.safetyYellow, gx - 0.45, 0.26, gz + 0.74);
  const boomArm = addBox(gateGroup, 0.05, 0.05, 1.1, mat.safetyRed, gx - 0.45, 0.46, gz + 0.2);
  boomArm.rotation.x = 0.28; // Slightly raised for passing truck

  // Pos Security K3 beside gate
  addBox(gateGroup, 1.15, 0.85, 0.82, mat.siloWhite, gx + 0.15, 0.425, gz + 1.25);
  addBox(gateGroup, 1.28, 0.12, 0.94, mat.emeraldDark, gx + 0.15, 0.9, gz + 1.25);
  addBox(gateGroup, 0.76, 0.36, 0.85, mat.glass, gx + 0.15, 0.56, gz + 1.25);

  // Stylized Animated Cement Mixer Truck
  const truckGroup = new THREE.Group();
  truckGroup.position.set(-1.5, 0.04, 2.75);
  root.add(truckGroup);

  // Chassis
  addBox(truckGroup, 1.38, 0.14, 0.52, mat.steelDark, 0, 0.18, 0);
  // Cab
  addBox(truckGroup, 0.46, 0.46, 0.5, mat.siloWhite, 0.44, 0.46, 0);
  addBox(truckGroup, 0.18, 0.22, 0.46, mat.glass, 0.6, 0.52, 0);
  addBox(truckGroup, 0.48, 0.08, 0.52, mat.emeraldMid, 0.44, 0.72, 0);
  // Rotating Mixer Drum
  const mixerDrum = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.28, 0.82, 16), mat.siloWhite);
  mixerDrum.rotation.z = Math.PI / 2 - 0.18;
  mixerDrum.position.set(-0.22, 0.48, 0);
  mixerDrum.castShadow = true;
  truckGroup.add(mixerDrum);

  const mixerStripe = new THREE.Mesh(new THREE.CylinderGeometry(0.26, 0.27, 0.18, 16), mat.emeraldBright);
  mixerStripe.rotation.z = Math.PI / 2 - 0.18;
  mixerStripe.position.set(-0.22, 0.48, 0);
  truckGroup.add(mixerStripe);

  // Wheels
  for (const [wx, wz] of [[-0.44, 0.26], [-0.44, -0.26], [0.42, 0.26], [0.42, -0.26]]) {
    const w = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.14, 0.08, 14), mat.tire);
    w.rotation.x = Math.PI / 2;
    w.position.set(wx, 0.14, wz);
    truckGroup.add(w);
  }

  // ===== 6. LOW-POLY TREES & LANDSCAPING (Sketchfab Charm) =====
  function addTree(x, z, scale = 1) {
    const t = new THREE.Group();
    t.position.set(x, 0.04, z);
    t.scale.setScalar(scale);
    root.add(t);
    addCyl(t, 0.05, 0.07, 0.34, 7, mat.trunk, 0, 0.17, 0);
    const c1 = new THREE.Mesh(new THREE.ConeGeometry(0.32, 0.56, 7), mat.foliage1);
    c1.position.y = 0.54;
    c1.castShadow = true;
    t.add(c1);
    const c2 = new THREE.Mesh(new THREE.ConeGeometry(0.24, 0.46, 7), mat.foliage2);
    c2.position.y = 0.84;
    c2.castShadow = true;
    t.add(c2);
  }

  addTree(-4.6, 4.15, 1.05);
  addTree(-3.8, 4.25, 0.82);
  addTree(-1.5, 4.2, 0.92);
  addTree(1.65, 4.22, 0.96);
  addTree(4.35, 4.18, 1.02);
  addTree(-4.5, -4.2, 0.95);
  addTree(-1.3, -4.25, 0.85);
  addTree(4.3, -4.15, 0.92);
  addTree(4.75, 1.7, 0.78);

  // ===== 7. CAMERA FLY-TO & 3D PROJECTED HOTSPOT PINS =====
  const zoneMap = new Map();
  const pinButtons = [];

  if (pinsLayer && Array.isArray(zones)) {
    zones.forEach((z, idx) => {
      const anchor = new THREE.Vector3(...z.anchor);
      const camPos = new THREE.Vector3(...z.camPos);
      const camTarget = new THREE.Vector3(...z.camTarget);
      zoneMap.set(z.id, { ...z, index: idx, anchor, camPos, camTarget });

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'pin3d';
      btn.dataset.spot = z.id;
      btn.dataset.cursorHover = '';
      btn.style.setProperty('--pin-color', z.color || '#10b981');
      btn.setAttribute('aria-label', `Zona ${idx + 1}: ${z.label} — ${z.title}`);
      btn.innerHTML = `<span class="pin3d-num">${idx + 1}</span><span class="pin3d-label">${z.label}</span>`;
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        focusZone(z.id);
      });
      pinsLayer.appendChild(btn);
      pinButtons.push({ id: z.id, btn, anchor });
    });
  }

  let activeZoneId = null;
  let flyAnim = null;

  function startFly(toPos, toTarget, duration = 900, resumeAutoRotate = false) {
    controls.autoRotate = false;
    flyAnim = {
      startTime: performance.now(),
      duration: reduceMotion ? 1 : duration,
      fromPos: camera.position.clone(),
      toPos: toPos.clone(),
      fromTarget: controls.target.clone(),
      toTarget: toTarget.clone(),
      resumeAutoRotate,
    };
  }

  function focusZone(id) {
    const z = zoneMap.get(id);
    if (!z) return;
    if (activeZoneId === id) {
      resetView();
      return;
    }
    activeZoneId = id;
    startFly(z.camPos, z.camTarget, 920, false);
    pinButtons.forEach((p) => p.btn.classList.toggle('is-active', p.id === id));
    if (typeof onZoneChange === 'function') onZoneChange(z);
  }

  function resetView() {
    activeZoneId = null;
    startFly(DEFAULT_CAM_POS, DEFAULT_TARGET, 850, !reduceMotion);
    pinButtons.forEach((p) => p.btn.classList.remove('is-active'));
    if (typeof onZoneChange === 'function') onZoneChange(null);
  }

  function stepZone(delta) {
    if (!Array.isArray(zones) || !zones.length) return;
    if (!activeZoneId) {
      focusZone(delta > 0 ? zones[0].id : zones[zones.length - 1].id);
      return;
    }
    const curr = zoneMap.get(activeZoneId);
    const nextIdx = (curr.index + delta + zones.length) % zones.length;
    focusZone(zones[nextIdx].id);
  }

  // Cancel fly animation & auto-rotate when user manually drags/zooms
  controls.addEventListener('start', () => {
    flyAnim = null;
    controls.autoRotate = false;
  });

  // ===== 8. PROJECT 3D PINS TO 2D OVERLAY =====
  const projVec = new THREE.Vector3();
  function updatePins() {
    const w = container.clientWidth;
    const h = container.clientHeight;
    const hostRect = pinsLayer ? pinsLayer.getBoundingClientRect() : null;
    const canvasRect = container.getBoundingClientRect();
    if (!w || !h || !hostRect) return;
    const offsetX = canvasRect.left - hostRect.left;
    const offsetY = canvasRect.top - hostRect.top;

    for (const p of pinButtons) {
      projVec.copy(p.anchor);
      projVec.y += root.position.y;
      projVec.project(camera);
      const inView =
        projVec.z >= -1 && projVec.z <= 1 &&
        projVec.x >= -0.92 && projVec.x <= 0.92 &&
        projVec.y >= -0.92 && projVec.y <= 0.92;
      const visible = inView && (!activeZoneId || p.id === activeZoneId);
      const sx = offsetX + (projVec.x * 0.5 + 0.5) * w;
      const sy = offsetY + (-projVec.y * 0.5 + 0.5) * h;

      p.btn.style.transform = `translate3d(${sx.toFixed(1)}px, ${sy.toFixed(1)}px, 0) translate(-50%, -50%)`;
      p.btn.style.opacity = visible ? '' : '0';
      p.btn.style.pointerEvents = visible ? '' : 'none';
    }
  }

  // ===== 9. ANIMATION LOOP (Paused when offscreen/hidden) =====
  let isVisible = true;
  let rafId = 0;
  let readyNotified = false;
  const clock = new THREE.Clock();

  function animate(now) {
    if (!isVisible || document.hidden) {
      rafId = 0;
      return;
    }
    rafId = requestAnimationFrame(animate);

    const dt = Math.min(clock.getDelta(), 0.05);
    const elapsed = clock.elapsedTime;

    // Smooth camera fly-to easing (cubic easeInOut)
    if (flyAnim) {
      const t = Math.min(1, (now - flyAnim.startTime) / flyAnim.duration);
      const ease = t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
      camera.position.lerpVectors(flyAnim.fromPos, flyAnim.toPos, ease);
      controls.target.lerpVectors(flyAnim.fromTarget, flyAnim.toTarget, ease);
      if (t >= 1) {
        const shouldRotate = flyAnim.resumeAutoRotate;
        flyAnim = null;
        if (shouldRotate && !activeZoneId) controls.autoRotate = true;
      }
    }

    if (!reduceMotion) {
      // 0. Gentle floating bob for frameless 3D island
      const bob = Math.sin(elapsed * 1.15) * 0.13;
      root.position.y = activeZoneId ? root.position.y * 0.9 : bob;
      const shScale = 1 - root.position.y * 0.18;
      floatShadow.scale.set(shScale, shScale, 1);

      // 1. Rotary Kiln continuous spin
      kilnTubeGroup.rotation.z += dt * 0.55;

      // 2. Kiln burner warm glow pulse
      const pulse = 0.5 + 0.5 * Math.sin(elapsed * 2.4);
      kilnGlowLight.intensity = 1.6 + pulse * 1.1;
      mat.kilnHot.emissiveIntensity = 1.0 + pulse * 0.65;

      // 3. Rising 3D steam wisps from Preheater chimney
      for (const sp of steamParticles) {
        sp.phase = (sp.phase + dt * 0.24) % 1;
        const p = sp.phase;
        sp.mesh.position.set(
          sp.driftX * p * 1.8 + Math.sin(elapsed + p * 6) * 0.06,
          p * 2.15,
          sp.driftZ * p * 1.8
        );
        const sc = 0.55 + p * 1.45;
        sp.mesh.scale.setScalar(sc);
        sp.mesh.material.opacity = Math.sin(p * Math.PI) * 0.55;
      }

      // 4. Cement truck gently cruising along front plant road
      const truckCycle = (elapsed * 0.065) % 1;
      const tx = -4.2 + truckCycle * 8.4;
      truckGroup.position.x = tx;
      mixerDrum.rotation.x += dt * 1.8;
      mixerStripe.rotation.x += dt * 1.8;
    }

    controls.update();
    renderer.render(scene, camera);
    updatePins();

    if (!readyNotified) {
      readyNotified = true;
      if (fallbackImg) fallbackImg.classList.add('is-hidden');
      if (typeof onReady === 'function') onReady();
    }
  }

  function startLoop() {
    if (!rafId && isVisible && !document.hidden) {
      clock.getDelta();
      rafId = requestAnimationFrame(animate);
    }
  }

  // Responsive ResizeObserver
  const ro = new ResizeObserver(() => {
    const w = container.clientWidth;
    const h = container.clientHeight;
    if (!w || !h) return;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h);
    updatePins();
  });
  ro.observe(container);

  // Pause when scrolled out of view or tab switched
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      isVisible = entry.isIntersecting;
      if (isVisible) startLoop();
    }, { threshold: 0.05 }).observe(container);
  }
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) startLoop();
  });

  startLoop();

  return {
    focusZone,
    resetView,
    stepZone,
    getActiveZone: () => activeZoneId,
  };
}
