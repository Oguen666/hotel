import * as THREE from './vendor/three.module.min.js';

const VINO = '#8f1a20';
const VINO_OSCURO = '#5e1015';
const ORO = '#c5a059';
const ORO_OSCURO = '#a8853f';
const PAPEL = '#fbf6e7';
const TINTA = '#6b5a4a';
const BURDEOS = '#7d161c';
const LOGO_URL = '/images/la%20bamba%20logo.png';

const PW = 2.3;
const PH = 3.25;
const GROSOR = 0.22;
const Z_HOJA = 0.122;
const ITEMS_POR_PAGINA = 2;
const CANVAS_W = 900;
const CANVAS_H = 1272;
const BREAKPOINT = 900;

const el = {
  seccion: document.getElementById('carta3d'),
  montar: document.getElementById('carta3dMount'),
  prev: document.getElementById('cartaPrev'),
  next: document.getElementById('cartaNext'),
  pagina: document.getElementById('cartaPagina'),
  toggle: document.getElementById('toggleVista'),
  lista: document.getElementById('vistaLista'),
  ayuda: document.getElementById('cartaAyuda'),
};

const estado = {
  platillos: [],
  abierto: false,
  apertura: 0,
  pagina: 0,
  listo: false,
  modo3d: true,
  esDoble: true,
};

const reducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let renderer = null;
let escena = null;
let camara = null;
let pivote = null;
let libro = null;
let hojaIzq = null;
let hojaDer = null;
let hojaUnica = null;
let portadaGrupo = null;
let tapa = null;
let maxAniso = 1;
let logo = null;
let canvasesPagina = [];
let texturasPagina = new Map();
let imagenes = new Map();
let animHoja = null;
let animApertura = null;
let visible = true;
let ultimo = performance.now();
let relojT = 0;
let objetivoTilt = { x: 0, y: 0 };
let tiltActual = { x: 0, y: 0 };
let anchoPrevio = window.innerWidth;

if (el.seccion && el.montar) {
  iniciar().catch((err) => {
    console.error('[Carta3D] No se pudo iniciar, se mantiene la lista:', err);
    modoRespaldo();
  });
}

function modoRespaldo() {
  if (el.seccion) el.seccion.hidden = true;
  if (el.lista) el.lista.classList.remove('d-none');
  if (el.toggle) el.toggle.hidden = true;
}

async function iniciar() {
  try {
    renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
  } catch (err) {
    console.warn('[Carta3D] WebGL no disponible, se mantiene la lista.');
    modoRespaldo();
    return;
  }

  maxAniso = renderer.capabilities.getMaxAnisotropy();
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.setClearColor(0x000000, 0);
  el.montar.appendChild(renderer.domElement);

  escena = new THREE.Scene();
  camara = new THREE.PerspectiveCamera(35, 1, 0.1, 100);

  escena.add(new THREE.AmbientLight(0xffffff, 1.2));
  const luzPrincipal = new THREE.DirectionalLight(0xffe9c7, 2.2);
  luzPrincipal.position.set(2.5, 3.5, 5);
  escena.add(luzPrincipal);
  const luzRelleno = new THREE.DirectionalLight(0xffd9a0, 0.6);
  luzRelleno.position.set(-3, -1, 2);
  escena.add(luzRelleno);

  pivote = new THREE.Group();
  escena.add(pivote);

  const sombra = new THREE.Mesh(
    new THREE.PlaneGeometry(6.4, 4.6),
    new THREE.MeshBasicMaterial({ map: crearTexturaSombra(), transparent: true, depthWrite: false })
  );
  sombra.rotation.x = -Math.PI / 2;
  sombra.position.set(0, -PH / 2 - 0.22, 0.25);
  escena.add(sombra);

  logo = await cargarImagen(LOGO_URL).catch(() => null);

  estado.esDoble = window.innerWidth >= BREAKPOINT;
  construirLibro();
  estado.listo = true;

  window.Carta3D = { setPlatillos: recibirPlatillos };
  if (Array.isArray(window.menuData)) recibirPlatillos(window.menuData);
  window.addEventListener('menu-listo', (ev) => recibirPlatillos(ev.detail));

  if (el.toggle) {
    el.toggle.hidden = false;
    el.toggle.addEventListener('click', () => activarModo3D(!estado.modo3d));
  }
  el.prev?.addEventListener('click', () => girar(-1));
  el.next?.addEventListener('click', () => girar(1));

  document.addEventListener('keydown', (ev) => {
    if (!estado.modo3d || el.seccion.hidden || !estado.abierto) return;
    if (ev.target.closest('input, textarea, select')) return;
    if (ev.key === 'ArrowLeft') girar(-1);
    if (ev.key === 'ArrowRight') girar(1);
  });

  el.montar.addEventListener('pointermove', (ev) => {
    if (reducido || !estado.abierto) return;
    const r = el.montar.getBoundingClientRect();
    const nx = ((ev.clientX - r.left) / r.width) * 2 - 1;
    const ny = ((ev.clientY - r.top) / r.height) * 2 - 1;
    objetivoTilt = { x: -ny * 0.07, y: nx * 0.1 };
  });
  el.montar.addEventListener('pointerleave', () => {
    objetivoTilt = { x: 0, y: 0 };
  });

  let inicio = null;
  el.montar.addEventListener('pointerdown', (ev) => {
    inicio = { x: ev.clientX, y: ev.clientY };
  });
  el.montar.addEventListener('pointerup', (ev) => {
    if (!inicio) return;
    const dx = ev.clientX - inicio.x;
    const dy = ev.clientY - inicio.y;
    inicio = null;
    const distancia = Math.hypot(dx, dy);
    if (!estado.abierto) {
      if (distancia < 12) abrirLibro();
      return;
    }
    if (Math.abs(dx) > 55 && Math.abs(dx) > Math.abs(dy) * 1.5) girar(dx < 0 ? 1 : -1);
  });

  document.addEventListener('visibilitychange', () => {
    visible = !document.hidden;
    ultimo = performance.now();
  });

  let temporizador = null;
  const alRedimensionar = () => {
    clearTimeout(temporizador);
    temporizador = setTimeout(() => {
      const cruzo = (window.innerWidth >= BREAKPOINT) !== estado.esDoble;
      if (cruzo) reconstruir();
      ajustar();
    }, 180);
  };
  if ('ResizeObserver' in window) {
    new ResizeObserver(ajustar).observe(el.montar);
  }
  window.addEventListener('resize', alRedimensionar);

  ajustar();
  actualizarHojas();
  actualizarIndicador();
  actualizarBotones();
  activarModo3D(true);
  requestAnimationFrame(loop);
}

function reconstruir() {
  estado.abierto = false;
  estado.apertura = 0;
  estado.pagina = 0;
  animHoja = null;
  animApertura = null;
  estado.esDoble = window.innerWidth >= BREAKPOINT;
  if (libro) {
    pivote.remove(libro);
    descartarGrupo(libro);
  }
  limpiarTexturas();
  construirLibro();
  construirPaginas();
  actualizarHojas();
  actualizarIndicador();
  actualizarBotones();
  if (el.pagina) el.pagina.hidden = true;
  if (el.ayuda) el.ayuda.hidden = false;
  ajustar();
}

function construirLibro() {
  libro = new THREE.Group();
  libro.position.x = -PW / 2;
  pivote.add(libro);

  const bloque = new THREE.Mesh(
    new THREE.BoxGeometry(PW, PH, GROSOR),
    new THREE.MeshStandardMaterial({ color: 0xefe4c9, roughness: 0.85, metalness: 0.02 })
  );
  bloque.position.x = PW / 2;
  libro.add(bloque);

  const tapaTrasera = new THREE.Mesh(
    new THREE.BoxGeometry(PW + 0.12, PH + 0.1, 0.05),
    new THREE.MeshStandardMaterial({ color: 0x5e1015, roughness: 0.65, metalness: 0.1 })
  );
  tapaTrasera.position.set(PW / 2, 0, -GROSOR / 2 - 0.035);
  libro.add(tapaTrasera);

  const matHoja = () => new THREE.MeshBasicMaterial({ map: null });

  if (estado.esDoble) {
    hojaIzq = new THREE.Mesh(new THREE.PlaneGeometry(PW, PH), matHoja());
    hojaIzq.position.set(-PW / 2, 0, Z_HOJA);
    hojaIzq.visible = false;
    libro.add(hojaIzq);

    hojaDer = new THREE.Mesh(new THREE.PlaneGeometry(PW, PH), matHoja());
    hojaDer.position.set(PW / 2, 0, Z_HOJA);
    libro.add(hojaDer);
    hojaUnica = null;
  } else {
    hojaUnica = new THREE.Mesh(new THREE.PlaneGeometry(PW, PH), matHoja());
    hojaUnica.position.set(PW / 2, 0, Z_HOJA);
    hojaUnica.visible = false;
    libro.add(hojaUnica);
    hojaIzq = null;
    hojaDer = null;
  }

  const coverW = PW + 0.1;
  const coverH = PH + 0.08;
  portadaGrupo = new THREE.Group();
  portadaGrupo.position.set(0, 0, Z_HOJA + 0.012);

  const [texCubierta, texInterior] = crearTexturasTapa(coverW, coverH);
  const matCanto = new THREE.MeshStandardMaterial({ color: 0x5e1015, roughness: 0.6, metalness: 0.12 });
  const matFrente = new THREE.MeshBasicMaterial({ map: texCubierta });
  const matInterior = new THREE.MeshBasicMaterial({ map: texInterior });

  tapa = new THREE.Mesh(
    new THREE.BoxGeometry(coverW, coverH, 0.07),
    [matCanto, matCanto, matCanto, matCanto, matFrente, matInterior]
  );
  tapa.position.set(coverW / 2, 0, 0);
  portadaGrupo.add(tapa);
  portadaGrupo.rotation.y = 0;
  portadaGrupo.visible = true;
  libro.add(portadaGrupo);

  if (el.seccion) el.seccion.hidden = false;
  if (el.lista) el.lista.classList.add('d-none');
  if (el.ayuda) el.ayuda.hidden = false;
}

function crearTexturasTapa(coverW, coverH) {
  const dims = coverW / coverH;
  const W = dims > 1 ? 1400 : 900;
  const H = Math.round(W / dims);

  const cubierta = document.createElement('canvas');
  cubierta.width = W;
  cubierta.height = H;
  const ctx = cubierta.getContext('2d');

  const grad = ctx.createRadialGradient(W * 0.5, H * 0.42, W * 0.05, W * 0.5, H * 0.5, Math.max(W, H) * 0.78);
  grad.addColorStop(0, '#a02128');
  grad.addColorStop(0.55, VINO);
  grad.addColorStop(1, VINO_OSCURO);
  ctx.fillStyle = grad;
  ctx.fillRect(0, 0, W, H);

  for (let i = 0; i < 900; i++) {
    ctx.fillStyle = `rgba(${Math.random() > 0.5 ? '255,220,200' : '30,0,0'},${0.015 + Math.random() * 0.03})`;
    ctx.fillRect(Math.random() * W, Math.random() * H, 1 + Math.random() * 2, 1);
  }

  const margen = Math.min(W, H) * 0.045;
  ctx.strokeStyle = 'rgba(197,160,89,.85)';
  ctx.lineWidth = Math.max(3, Math.min(W, H) * 0.004);
  ctx.strokeRect(margen, margen, W - margen * 2, H - margen * 2);
  ctx.strokeStyle = 'rgba(197,160,89,.35)';
  ctx.lineWidth = Math.max(1.5, Math.min(W, H) * 0.0016);
  ctx.strokeRect(margen * 1.45, margen * 1.45, W - margen * 2.9, H - margen * 2.9);

  const lado = Math.min(W, H);
  const logoW = dims > 1 ? W * 0.3 : W * 0.6;
  const logoH = lado * 0.34;
  if (logo) {
    dibujarAjustado(ctx, logo, (W - logoW) / 2, H * 0.14, logoW, logoH);
  } else {
    ctx.textAlign = 'center';
    ctx.fillStyle = '#f3e7d3';
    ctx.font = `bold ${Math.round(lado * 0.07)}px Georgia, serif`;
    ctx.fillText('LA BAMBA', W / 2, H * 0.32);
  }

  ctx.textAlign = 'center';
  ctx.fillStyle = ORO;
  ctx.font = `bold ${Math.round(lado * 0.16)}px Georgia, "Times New Roman", serif`;
  ctx.fillText('MENÚ', W / 2, H * 0.64);

  const lineaY = H * 0.69;
  ctx.strokeStyle = 'rgba(197,160,89,.55)';
  ctx.lineWidth = Math.max(1.5, lado * 0.002);
  ctx.beginPath();
  ctx.moveTo(W * 0.32, lineaY);
  ctx.lineTo(W * 0.68, lineaY);
  ctx.stroke();

  ctx.fillStyle = 'rgba(243,231,211,.82)';
  ctx.font = `${Math.round(lado * 0.033)}px Georgia, serif`;
  ctx.fillText('LA BAMBA RESTAURANTE', W / 2, H * 0.755);

  ctx.fillStyle = 'rgba(197,160,89,.75)';
  ctx.font = `${Math.round(lado * 0.024)}px Georgia, serif`;
  ctx.fillText('GASTRONOMÍA MEXICANA', W / 2, H * 0.80);

  const interior = document.createElement('canvas');
  interior.width = W;
  interior.height = H;
  const ictx = interior.getContext('2d');
  const gradI = ictx.createRadialGradient(W * 0.5, H * 0.45, W * 0.05, W * 0.5, H * 0.5, Math.max(W, H) * 0.7);
  gradI.addColorStop(0, '#7a161c');
  gradI.addColorStop(1, '#4a0d11');
  ictx.fillStyle = gradI;
  ictx.fillRect(0, 0, W, H);

  ictx.strokeStyle = 'rgba(197,160,89,.45)';
  ictx.lineWidth = Math.max(2, lado * 0.0022);
  ictx.strokeRect(margen * 1.2, margen * 1.2, W - margen * 2.4, H - margen * 2.4);

  if (logo) {
    const lw = dims > 1 ? W * 0.2 : W * 0.42;
    dibujarAjustado(ictx, logo, (W - lw) / 2, H * 0.34, lw, H * 0.23);
  }

  ictx.textAlign = 'center';
  ictx.fillStyle = 'rgba(197,160,89,.9)';
  ictx.font = `bold ${Math.round(lado * 0.05)}px Georgia, serif`;
  ictx.fillText('LA BAMBA', W / 2, H * 0.68);
  ictx.fillStyle = 'rgba(243,231,211,.55)';
  ictx.font = `${Math.round(lado * 0.024)}px Georgia, serif`;
  ictx.fillText('Bienvenido a nuestra mesa', W / 2, H * 0.73);

  const texCubierta = texturaDeCanvas(cubierta, false);
  const texInterior = texturaDeCanvas(interior, false);
  return [texCubierta, texInterior];
}

function recibirPlatillos(items) {
  estado.platillos = Array.isArray(items) ? items.filter((p) => p && (p.nombre || p.id)) : [];
  precargarImagenes(estado.platillos).then(() => {
    construirPaginas();
    estado.pagina = 0;
    limpiarTexturas();
    if (estado.listo) {
      actualizarHojas();
      actualizarIndicador();
      actualizarBotones();
    }
  });
}

function precargarImagenes(items) {
  const urls = [...new Set(items.map((p) => p.imagen).filter(Boolean))];
  return Promise.all(urls.map((url) => {
    if (imagenes.has(url)) return null;
    return cargarImagen(url)
      .then((img) => imagenes.set(url, img))
      .catch(() => imagenes.set(url, null));
  }));
}

function construirPaginas() {
  canvasesPagina = [];
  const total = Math.max(1, Math.ceil(estado.platillos.length / ITEMS_POR_PAGINA));

  for (let i = 0; i < total; i++) {
    const items = estado.platillos.slice(i * ITEMS_POR_PAGINA, i * ITEMS_POR_PAGINA + ITEMS_POR_PAGINA);
    canvasesPagina.push(canvasPagina(items, i, total));
  }

  if (estado.esDoble && canvasesPagina.length % 2 === 0) {
    canvasesPagina.push(canvasPaginaVacia());
  }

  if (estado.platillos.length === 0) {
    canvasesPagina = [canvasPagina([], 0, 1)];
  }
}

function canvasPagina(items, indice, total) {
  const lienzo = document.createElement('canvas');
  lienzo.width = CANVAS_W;
  lienzo.height = CANVAS_H;
  const ctx = lienzo.getContext('2d');

  const fondo = ctx.createLinearGradient(0, 0, 0, CANVAS_H);
  fondo.addColorStop(0, '#fdfaf0');
  fondo.addColorStop(0.5, PAPEL);
  fondo.addColorStop(1, '#f6efdc');
  ctx.fillStyle = fondo;
  ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);

  for (let i = 0; i < 500; i++) {
    ctx.fillStyle = `rgba(120,90,50,${0.012 + Math.random() * 0.02})`;
    ctx.fillRect(Math.random() * CANVAS_W, Math.random() * CANVAS_H, 1 + Math.random() * 2, 1);
  }

  const margen = 54;
  dibujarCabeceraPagina(ctx);

  const arriba = 204;
  const abajo = CANVAS_H - 66;
  const alto = (abajo - arriba) / ITEMS_POR_PAGINA;

  for (let i = 0; i < ITEMS_POR_PAGINA; i++) {
    const item = items[i];
    const y = arriba + i * alto;

    if (!item) {
      if (items.length > 0) {
        ctx.textAlign = 'center';
        ctx.fillStyle = 'rgba(125,22,28,.35)';
        ctx.font = 'italic 34px Georgia, serif';
        ctx.fillText('Gracias por su visita', CANVAS_W / 2, y + alto * 0.45);
        ctx.fillStyle = ORO_OSCURO;
        ctx.font = 'bold 26px Georgia, serif';
        ctx.fillText('LA BAMBA', CANVAS_W / 2, y + alto * 0.58);
      }
      continue;
    }

    const imgX = margen;
    const centro = y + Math.max(0, (alto - 330) / 2);
    const imgY = centro;
    const imgW = 270;
    const imgH = 230;
    dibujarImagenCubierta(ctx, imagenes.get(item.imagen), imgX, imgY, imgW, imgH, 14);

    ctx.textAlign = 'left';
    ctx.fillStyle = BURDEOS;
    ctx.font = 'bold 34px Georgia, "Times New Roman", serif';
    ctx.fillText(String(item.categoria || '').toUpperCase(), imgX, imgY + imgH + 40);

    const precio = '$' + Number(item.precio || 0).toLocaleString('es-MX', { minimumFractionDigits: 2 });
    ctx.font = 'bold 26px Georgia, "Times New Roman", serif';
    const anchoPrecio = ctx.measureText(precio).width;

    const textoX = imgX + imgW + 28;
    const anchoTexto = CANVAS_W - margen - textoX;

    ctx.fillStyle = BURDEOS;
    ctx.font = 'bold 26px Georgia, "Times New Roman", serif';
    const nombre = recortar(ctx, String(item.nombre || 'Platillo'), anchoTexto - anchoPrecio - 16);
    ctx.fillText(nombre, textoX, imgY + 36);

    ctx.textAlign = 'right';
    ctx.fillStyle = ORO_OSCURO;
    ctx.font = 'bold 26px Georgia, "Times New Roman", serif';
    ctx.fillText(precio, CANVAS_W - margen, imgY + 36);

    ctx.textAlign = 'left';
    ctx.fillStyle = TINTA;
    ctx.font = '21px Georgia, "Times New Roman", serif';
    const lineas = envolver(ctx, String(item.descripcion || ''), anchoTexto, 4);
    lineas.forEach((linea, j) => ctx.fillText(linea, textoX, imgY + 80 + j * 29));

    if (i < ITEMS_POR_PAGINA - 1) {
      ctx.strokeStyle = 'rgba(168,133,63,.25)';
      ctx.lineWidth = 1;
      ctx.setLineDash([7, 7]);
      ctx.beginPath();
      ctx.moveTo(margen, y + alto - 16);
      ctx.lineTo(CANVAS_W - margen, y + alto - 16);
      ctx.stroke();
      ctx.setLineDash([]);
    }
  }

  return lienzo;
}

function dibujarCabeceraPagina(ctx) {
  if (logo) {
    dibujarAjustado(ctx, logo, CANVAS_W / 2 - 80, 40, 160, 82);
  } else {
    ctx.textAlign = 'center';
    ctx.fillStyle = BURDEOS;
    ctx.font = 'bold 40px Georgia, serif';
    ctx.fillText('LA BAMBA', CANVAS_W / 2, 100);
  }

  ctx.textAlign = 'center';
  ctx.fillStyle = ORO_OSCURO;
  ctx.font = 'bold 20px Georgia, serif';
  ctx.fillText('LA BAMBA RESTAURANTE', CANVAS_W / 2, 152);

  ctx.strokeStyle = 'rgba(168,133,63,.45)';
  ctx.lineWidth = 1.5;
  ctx.beginPath();
  ctx.moveTo(54, 176);
  ctx.lineTo(CANVAS_W - 54, 176);
  ctx.stroke();
}

function canvasPaginaVacia() {
  const lienzo = document.createElement('canvas');
  lienzo.width = CANVAS_W;
  lienzo.height = CANVAS_H;
  const ctx = lienzo.getContext('2d');

  const fondo = ctx.createLinearGradient(0, 0, 0, CANVAS_H);
  fondo.addColorStop(0, '#fdfaf0');
  fondo.addColorStop(1, '#f6efdc');
  ctx.fillStyle = fondo;
  ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);

  dibujarCabeceraPagina(ctx);

  if (logo) {
    ctx.globalAlpha = 0.28;
    dibujarAjustado(ctx, logo, CANVAS_W / 2 - 180, CANVAS_H * 0.3, 360, CANVAS_H * 0.24);
    ctx.globalAlpha = 1;
  }

  ctx.textAlign = 'center';
  ctx.fillStyle = 'rgba(125,22,28,.5)';
  ctx.font = 'italic 34px Georgia, serif';
  ctx.fillText('Gracias por su visita', CANVAS_W / 2, CANVAS_H * 0.68);

  return lienzo;
}

function canvasPaginaCargando() {
  const lienzo = document.createElement('canvas');
  lienzo.width = CANVAS_W;
  lienzo.height = CANVAS_H;
  const ctx = lienzo.getContext('2d');
  ctx.fillStyle = PAPEL;
  ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);
  ctx.textAlign = 'center';
  ctx.fillStyle = 'rgba(125,22,28,.45)';
  ctx.font = 'italic 32px Georgia, serif';
  ctx.fillText('Cargando menú…', CANVAS_W / 2, CANVAS_H / 2);
  return lienzo;
}

function texturaPagina(indice, espejo) {
  if (!espejo && texturasPagina.has(indice)) return texturasPagina.get(indice);
  const lienzo = canvasesPagina[indice] || canvasPaginaCargando();
  const textura = texturaDeCanvas(lienzo, espejo);
  if (!espejo) texturasPagina.set(indice, textura);
  return textura;
}

function limpiarTexturas() {
  texturasPagina.forEach((t) => t.dispose());
  texturasPagina = new Map();
}

function totalVistas() {
  if (estado.esDoble) {
    return Math.max(1, 1 + Math.ceil(Math.max(0, canvasesPagina.length - 1) / 2));
  }
  return Math.max(1, canvasesPagina.length);
}

function actualizarHojas() {
  if (estado.esDoble && hojaIzq && hojaDer) {
    hojaDer.material.map = texturaPagina(estado.pagina * 2, false);
    hojaDer.material.needsUpdate = true;
    if (estado.pagina === 0) {
      hojaIzq.visible = false;
    } else {
      hojaIzq.visible = true;
      hojaIzq.material.map = texturaPagina(estado.pagina * 2 - 1, false);
      hojaIzq.material.needsUpdate = true;
    }
  } else if (hojaUnica) {
    hojaUnica.material.map = texturaPagina(estado.pagina, false);
    hojaUnica.material.needsUpdate = true;
  }
}

function abrirLibro() {
  if (estado.abierto || animApertura) return;
  animApertura = {
    t: 0,
    dur: reducido ? 0.15 : 0.85,
  };
  if (hojaUnica) hojaUnica.visible = true;
  if (el.ayuda) el.ayuda.hidden = true;
}

function girar(delta) {
  if (!estado.abierto || animHoja || animApertura) return;
  const total = totalVistas();
  const destino = estado.pagina + delta;
  if (destino < 0 || destino >= total) return;

  const desde = estado.pagina;
  estado.pagina = destino;
  crearHojaGiro(delta, desde, destino);
  actualizarBotones();
}

function crearHojaGiro(dir, desde, hacia) {
  const geo = new THREE.PlaneGeometry(PW, PH, 24, 1);
  const grupo = new THREE.Group();
  grupo.position.set(0, 0, Z_HOJA + 0.006);

  let idxFrente;
  let idxReverso;

  if (estado.esDoble) {
    if (dir > 0) {
      idxFrente = desde * 2;
      idxReverso = hacia * 2 - 1;
      hojaDer.material.map = texturaPagina(hacia * 2, false);
      hojaDer.material.needsUpdate = true;
    } else {
      idxFrente = hacia * 2;
      idxReverso = desde * 2 - 1;
      if (hacia === 0) {
        hojaIzq.visible = false;
      } else {
        hojaIzq.visible = true;
        hojaIzq.material.map = texturaPagina(hacia * 2 - 1, false);
        hojaIzq.material.needsUpdate = true;
      }
    }
  } else {
    if (dir > 0) {
      idxFrente = desde;
      idxReverso = hacia;
      hojaUnica.material.map = texturaPagina(hacia, false);
      hojaUnica.material.needsUpdate = true;
    } else {
      idxFrente = hacia;
      idxReverso = desde;
    }
  }

  const frente = new THREE.Mesh(geo, new THREE.MeshBasicMaterial({ map: texturaPagina(idxFrente, false) }));
  frente.position.x = PW / 2;
  grupo.add(frente);

  const reverso = new THREE.Mesh(geo, new THREE.MeshBasicMaterial({ map: texturaPagina(idxReverso, true) }));
  reverso.position.set(PW / 2, 0, -0.0015);
  reverso.rotation.y = Math.PI;
  grupo.add(reverso);

  grupo.rotation.y = dir > 0 ? 0 : -Math.PI;
  libro.add(grupo);

  animHoja = {
    t: 0,
    dur: reducido ? 0.15 : 0.68,
    dir,
    desde,
    hacia,
    grupo,
    geo,
    frente,
    reverso,
  };
}

function finalizarGiro() {
  const a = animHoja;
  animHoja = null;
  if (!a) return;

  if (estado.esDoble) {
    if (a.dir > 0) {
      hojaIzq.visible = true;
      hojaIzq.material.map = texturaPagina(a.hacia * 2 - 1, false);
      hojaIzq.material.needsUpdate = true;
    } else {
      hojaDer.material.map = texturaPagina(a.hacia * 2, false);
      hojaDer.material.needsUpdate = true;
      if (a.hacia === 0) hojaIzq.visible = false;
    }
  } else if (a.dir < 0) {
    hojaUnica.material.map = texturaPagina(a.hacia, false);
    hojaUnica.material.needsUpdate = true;
  }

  libro.remove(a.grupo);
  a.frente.material.dispose();
  if (a.reverso.material.map) a.reverso.material.map.dispose();
  a.reverso.material.dispose();
  a.geo.dispose();
  actualizarIndicador();
  actualizarBotones();
}

function actualizarIndicador() {
  if (!el.pagina) return;
  const total = totalVistas();
  el.pagina.textContent = `Hoja ${estado.pagina + 1} / ${total}`;
}

function actualizarBotones() {
  const total = totalVistas();
  const bloqueado = !estado.abierto || !!animHoja || !!animApertura;
  if (el.prev) {
    el.prev.hidden = !estado.abierto;
    el.prev.disabled = bloqueado || estado.pagina <= 0;
  }
  if (el.next) {
    el.next.hidden = !estado.abierto;
    el.next.disabled = bloqueado || estado.pagina >= total - 1;
  }
}

function activarModo3D(activar) {
  estado.modo3d = activar;
  if (el.seccion) el.seccion.hidden = !activar;
  if (el.lista) el.lista.classList.toggle('d-none', activar);
  if (el.toggle) {
    el.toggle.innerHTML = '<i class="bi bi-eye" aria-hidden="true"></i>';
    el.toggle.setAttribute('aria-label', activar ? 'Ver menú en lista' : 'Ver menú en 3D');
    el.toggle.removeAttribute('title');
  }
  if (activar && renderer) {
    ajustar();
    ultimo = performance.now();
  }
}

function limites() {
  const baseIzq = estado.esDoble ? -PW : -PW / 2;
  const baseDer = estado.esDoble ? PW : PW / 2;
  return { izq: baseIzq, der: baseDer };
}

function ajustar() {
  if (!renderer || !camara || !el.montar) return;
  const w = el.montar.clientWidth || 1;
  const h = el.montar.clientHeight || 1;
  renderer.setSize(w, h, false);
  camara.aspect = w / h;

  const { izq, der } = limites();
  const ancho = (der - izq) * 1.05;
  const alto = (PH + 0.2) * 1.1;
  const medioFov = THREE.MathUtils.degToRad(camara.fov) / 2;
  const dAlto = (alto / 2) / Math.tan(medioFov);
  const dAncho = (ancho / 2) / (Math.tan(medioFov) * camara.aspect);
  camara.position.set(0, 0, Math.max(dAlto, dAncho, 4.2));
  camara.updateProjectionMatrix();
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
}

function loop(ahora) {
  const dt = Math.min((ahora - ultimo) / 1000, 0.05);
  ultimo = ahora;
  if (visible && estado.modo3d && renderer) {
    tick(dt);
    renderer.render(escena, camara);
  }
  requestAnimationFrame(loop);
}

function tick(dt) {
  relojT += dt;

  if (animApertura) {
    animApertura.t += dt;
    const p = Math.min(animApertura.t / animApertura.dur, 1);
    const e = easeInOut(p);
    estado.apertura = e;
    if (portadaGrupo) {
      portadaGrupo.rotation.y = -Math.PI * e;
      const zT = Math.max(0, (e - 0.8) / 0.2);
      portadaGrupo.position.z = THREE.MathUtils.lerp(Z_HOJA + 0.012, Z_HOJA - 0.055, zT);
    }
    if (libro) libro.position.x = -(PW / 2) * (estado.esDoble ? (1 - e) : 1);
    if (p >= 1) {
      animApertura = null;
      estado.abierto = true;
      if (libro) libro.position.x = estado.esDoble ? 0 : -PW / 2;
      if (!estado.esDoble && portadaGrupo) portadaGrupo.visible = false;
      actualizarBotones();
      actualizarIndicador();
      if (el.pagina) el.pagina.hidden = false;
    }
  }

  if (animHoja) {
    animHoja.t += dt;
    const p = Math.min(animHoja.t / animHoja.dur, 1);
    const e = easeInOut(p);
    animHoja.grupo.rotation.y = animHoja.dir > 0 ? -Math.PI * e : -Math.PI * (1 - e);
    aplicarCurva(animHoja.geo, Math.sin(Math.PI * p) * 0.13);
    if (p >= 1) finalizarHojaAnimacion();
  }

  if (reducido) {
    pivote.rotation.x = 0;
    pivote.rotation.y = 0;
    return;
  }

  if (!estado.abierto) {
    libro.position.y = Math.sin(relojT * 0.8) * 0.018;
    libro.rotation.z = Math.sin(relojT * 0.55) * 0.005;
  } else {
    libro.position.y = THREE.MathUtils.damp(libro.position.y, 0, 6, dt);
    libro.rotation.z = THREE.MathUtils.damp(libro.rotation.z, 0, 6, dt);
  }

  tiltActual.x = THREE.MathUtils.damp(tiltActual.x, objetivoTilt.x, 5, dt);
  tiltActual.y = THREE.MathUtils.damp(tiltActual.y, objetivoTilt.y, 5, dt);
  pivote.rotation.x = tiltActual.x;
  pivote.rotation.y = tiltActual.y;
}

function finalizarHojaAnimacion() {
  finalizarGiro();
}

function aplicarCurva(geo, curva) {
  const pos = geo.attributes.position;
  for (let i = 0; i < pos.count; i++) {
    const x = pos.getX(i);
    const u = (x + PW / 2) / PW;
    pos.setZ(i, curva * Math.sin(Math.PI * Math.min(Math.max(u, 0), 1)));
  }
  pos.needsUpdate = true;
}

function easeInOut(t) {
  return t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
}

function texturaDeCanvas(canvas, espejo) {
  const textura = new THREE.CanvasTexture(canvas);
  textura.colorSpace = THREE.SRGBColorSpace;
  textura.anisotropy = maxAniso;
  if (espejo) {
    textura.wrapS = THREE.RepeatWrapping;
    textura.repeat.x = -1;
    textura.offset.x = 1;
  }
  textura.needsUpdate = true;
  return textura;
}

function crearTexturaSombra() {
  const lienzo = document.createElement('canvas');
  lienzo.width = 256;
  lienzo.height = 256;
  const ctx = lienzo.getContext('2d');
  const grad = ctx.createRadialGradient(128, 128, 12, 128, 128, 126);
  grad.addColorStop(0, 'rgba(0,0,0,.5)');
  grad.addColorStop(0.55, 'rgba(0,0,0,.22)');
  grad.addColorStop(1, 'rgba(0,0,0,0)');
  ctx.fillStyle = grad;
  ctx.fillRect(0, 0, 256, 256);
  return texturaDeCanvas(lienzo, false);
}

function redondear(ctx, x, y, w, h, r) {
  if (typeof ctx.roundRect === 'function') {
    ctx.roundRect(x, y, w, h, r);
    return;
  }
  ctx.moveTo(x + r, y);
  ctx.arcTo(x + w, y, x + w, y + h, r);
  ctx.arcTo(x + w, y + h, x, y + h, r);
  ctx.arcTo(x, y + h, x, y, r);
  ctx.arcTo(x, y, x + w, y, r);
  ctx.closePath();
}

function dibujarAjustado(ctx, imagen, x, y, w, h) {
  const escala = Math.min(w / imagen.width, h / imagen.height);
  const ancho = imagen.width * escala;
  const alto = imagen.height * escala;
  ctx.drawImage(imagen, x + (w - ancho) / 2, y + (h - alto) / 2, ancho, alto);
}

function dibujarImagenCubierta(ctx, imagen, x, y, w, h, r) {
  ctx.save();
  ctx.beginPath();
  redondear(ctx, x, y, w, h, r);
  ctx.clip();

  if (!imagen) {
    ctx.fillStyle = '#e8dcc0';
    ctx.fillRect(x, y, w, h);
    ctx.fillStyle = 'rgba(125,22,28,.35)';
    ctx.textAlign = 'center';
    ctx.font = '20px Georgia, serif';
    ctx.fillText('Sin imagen', x + w / 2, y + h / 2);
    ctx.restore();
    return;
  }

  const escala = Math.max(w / imagen.width, h / imagen.height);
  const sw = w / escala;
  const sh = h / escala;
  const sx = (imagen.width - sw) / 2;
  const sy = (imagen.height - sh) / 2;
  ctx.drawImage(imagen, sx, sy, sw, sh, x, y, w, h);
  ctx.restore();

  ctx.strokeStyle = 'rgba(168,133,63,.35)';
  ctx.lineWidth = 2;
  ctx.beginPath();
  redondear(ctx, x, y, w, h, r);
  ctx.stroke();
}

function recortar(ctx, texto, maxAncho) {
  if (ctx.measureText(texto).width <= maxAncho) return texto;
  let recorte = texto;
  while (recorte.length > 1 && ctx.measureText(recorte + '…').width > maxAncho) {
    recorte = recorte.slice(0, -1);
  }
  return recorte.trimEnd() + '…';
}

function envolver(ctx, texto, maxAncho, maxLineas) {
  const palabras = String(texto).split(/\s+/).filter(Boolean);
  const lineas = [];
  let actual = '';
  let consumidas = 0;

  for (const palabra of palabras) {
    const prueba = actual ? actual + ' ' + palabra : palabra;
    if (ctx.measureText(prueba).width <= maxAncho) {
      actual = prueba;
      consumidas++;
    } else {
      if (actual) lineas.push(actual);
      actual = palabra;
      consumidas++;
      if (lineas.length === maxLineas) break;
    }
  }

  if (actual && lineas.length < maxLineas) lineas.push(actual);

  if (lineas.length === maxLineas && consumidas < palabras.length) {
    let recorte = lineas[maxLineas - 1];
    while (recorte.length > 1 && ctx.measureText(recorte + '…').width > maxAncho) {
      recorte = recorte.slice(0, -1);
    }
    lineas[maxLineas - 1] = recorte.trimEnd() + '…';
  }

  return lineas;
}

function descartarGrupo(grupo) {
  grupo.traverse((obj) => {
    if (obj.geometry) obj.geometry.dispose();
    if (obj.material) {
      const mats = Array.isArray(obj.material) ? obj.material : [obj.material];
      mats.forEach((m) => {
        if (m.map) m.map.dispose();
        m.dispose();
      });
    }
  });
  grupo.clear();
}

function cargarImagen(src) {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.onload = () => resolve(img);
    img.onerror = () => reject(new Error('No se pudo cargar ' + src));
    img.src = src;
  });
}
