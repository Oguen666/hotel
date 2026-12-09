<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Bamba - Restaurante y Menú | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <style>
        .brand-logo-rest {
            height: 64px;
            width: auto;
        }
        .hero-logo-rest {
            width: min(240px, 60vw);
            height: auto;
        }
        .hero-restaurante {
            background: linear-gradient(rgba(10, 10, 10, 0.65), rgba(10, 10, 10, 0.78)), url('/images/comida.jpg') center/cover no-repeat;
            min-height: 75vh;
            display: flex;
            align-items: center;
            padding-top: 6.5rem;
        }
        .menu-card {
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 1.25rem 2.5rem rgba(0, 0, 0, 0.12) !important;
        }
        #menu,
        #reservaciones {
            scroll-margin-top: 6.5rem;
        }
        .menu-vitrina {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 2.5rem;
        }
        .menu-vitrina-foto {
            position: relative;
            grid-column: span 2;
            min-height: 250px;
            overflow: hidden;
            border-radius: 1rem;
            background: #17110f;
            box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.14);
        }
        .menu-vitrina-foto img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .menu-vitrina-foto:hover img {
            transform: scale(1.04);
        }
        .menu-vitrina-foto::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(10, 8, 7, 0) 45%, rgba(10, 8, 7, 0.82) 100%);
        }
        .menu-vitrina-foto span {
            position: absolute;
            left: 1.2rem;
            right: 1.2rem;
            bottom: 1rem;
            z-index: 2;
            color: #fff;
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.25;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
        }
        .menu-dato {
            display: flex;
            gap: 0.85rem;
            align-items: flex-start;
            padding: 1.1rem;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 0.6rem 1.4rem rgba(0, 0, 0, 0.06);
        }
        .menu-dato i {
            color: var(--gold);
            font-size: 1.4rem;
            line-height: 1;
        }
        .menu-dato h3 {
            margin: 0 0 0.2rem;
            color: #2d2622;
            font-size: 1rem;
            font-weight: 700;
        }
        .menu-dato p {
            margin: 0;
            color: #6c757d;
            font-size: 0.85rem;
            line-height: 1.35;
        }
        .menu-stage {
            position: relative;
        }
        .menu-stage .carta3d-section {
            border-radius: 1rem;
        }
        .menu-vista-toggle {
            position: absolute;
            top: 1rem;
            right: 1rem;
            z-index: 5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            padding: 0;
            border: 1px solid rgba(197, 160, 89, 0.7);
            border-radius: 50%;
            background: rgba(20, 12, 12, 0.62);
            color: #f3e7d3;
            font-size: 1.35rem;
            backdrop-filter: blur(8px);
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        .menu-vista-toggle:hover {
            background: var(--gold);
            color: #1b1111;
            transform: translateY(-1px);
        }
        .menu-vista-toggle[hidden] {
            display: none !important;
        }
        .menu-stage #vistaLista {
            padding: 6rem 0 1.5rem;
        }
        .reserva-foto {
            position: relative;
            min-height: 420px;
            overflow: hidden;
            border-radius: 1rem;
            background: #17110f;
            box-shadow: 0 1.25rem 2.5rem rgba(0, 0, 0, 0.16);
        }
        .reserva-foto img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .reserva-foto::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(10, 8, 7, 0) 45%, rgba(10, 8, 7, 0.82) 100%);
        }
        .reserva-foto-texto {
            position: absolute;
            left: 1.5rem;
            right: 1.5rem;
            bottom: 1.5rem;
            z-index: 2;
            color: #fff;
        }
        .reserva-foto-texto span {
            display: block;
            margin-bottom: 0.35rem;
            color: var(--gold);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .reserva-foto-texto h3 {
            margin: 0;
            font-size: clamp(1.5rem, 2vw, 2rem);
            font-weight: 700;
        }

        .carta3d-section {
            position: relative;
            height: clamp(560px, 90vh, 940px);
            overflow: hidden;
            background: #0f0a0a;
            isolation: isolate;
            display: flex;
            flex-direction: column;
        }
        .carta3d-section::before {
            content: "";
            position: absolute;
            inset: -18px;
            background: url('/images/la bamba.jpeg') center/cover no-repeat;
            filter: blur(3px) saturate(0.85) brightness(0.7);
            transform: scale(1.05);
            opacity: 0.55;
            z-index: 0;
        }
        .carta3d-section::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 50% 45%, rgba(0, 0, 0, 0.15), rgba(8, 5, 5, 0.9) 72%),
                linear-gradient(180deg, rgba(15, 10, 10, 0.6), rgba(15, 10, 10, 0.94));
            z-index: 0;
        }
        .carta3d-section[hidden] {
            display: none !important;
        }
        .carta3d-mount {
            position: relative;
            flex: 1 1 auto;
            min-height: 0;
            z-index: 1;
            touch-action: pan-y;
            cursor: pointer;
        }
        .carta3d-mount:active {
            cursor: grabbing;
        }
        .carta3d-mount canvas {
            display: block;
            width: 100% !important;
            height: 100% !important;
        }
        .carta-flecha {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 3;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: 1px solid rgba(197, 160, 89, 0.55);
            background: rgba(22, 13, 13, 0.55);
            color: #c5a059;
            font-size: 1.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(6px);
            transition: background 0.2s ease, color 0.2s ease;
        }
        .carta-flecha[hidden] {
            display: none !important;
        }
        .carta-flecha:hover:not(:disabled) {
            background: #c5a059;
            color: #1b1111;
        }
        .carta-flecha:disabled {
            opacity: 0.3;
            cursor: default;
        }
        .carta-flecha-izq { left: max(14px, 4vw); }
        .carta-flecha-der { right: max(14px, 4vw); }

        .carta-ayuda {
            position: absolute;
            left: 50%;
            bottom: 68px;
            transform: translateX(-50%);
            z-index: 3;
            padding: 0.6rem 1.4rem;
            border-radius: 999px;
            border: 1px solid rgba(197, 160, 89, 0.5);
            background: rgba(20, 12, 12, 0.65);
            color: #f3e7d3;
            font-size: 0.9rem;
            letter-spacing: 0.04em;
            backdrop-filter: blur(6px);
            pointer-events: none;
            animation: latidoAyuda 2.6s ease-in-out infinite;
        }
        .carta-ayuda[hidden] {
            display: none !important;
        }
        @keyframes latidoAyuda {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 1; }
        }

        .carta3d-pie {
            position: relative;
            z-index: 3;
            display: flex;
            justify-content: center;
            padding: 0 0 0.9rem;
            pointer-events: none;
        }
        .carta3d-pie .badge {
            background: rgba(20, 12, 12, 0.6);
            border: 1px solid rgba(197, 160, 89, 0.4);
            color: #f3e7d3;
            font-weight: 600;
            letter-spacing: 0.03em;
        }
        .carta3d-pie .badge[hidden] {
            display: none !important;
        }

        @media (prefers-reduced-motion: reduce) {
            .carta-ayuda { animation: none; }
        }
        @media (max-width: 991.98px) {
            .carta3d-section {
                height: clamp(480px, 78vh, 720px);
            }
        }
        @media (max-width: 991.98px) {
            .menu-vitrina {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .menu-vitrina-foto {
                grid-column: span 2;
            }
            .reserva-foto {
                min-height: 320px;
            }
        }
        @media (max-width: 575.98px) {
            .brand-logo-rest {
                height: 52px;
            }
            .hero-restaurante {
                padding-top: 5.5rem;
            }
            .carta-flecha {
                width: 44px;
                height: 44px;
                font-size: 1.3rem;
            }
            .carta-ayuda {
                bottom: 56px;
                font-size: 0.8rem;
                padding: 0.45rem 1rem;
            }
            .menu-vitrina {
                grid-template-columns: 1fr;
            }
            .menu-vitrina-foto,
            .menu-dato {
                grid-column: span 1;
            }
            .menu-vitrina-foto {
                min-height: 210px;
            }
            .reserva-foto {
                min-height: 260px;
            }
        }
    </style>
</head>
<body class="bg-marble">

<header class="site-header fixed-top w-100">
  <nav class="navbar navbar-expand-lg navbar-dark main-nav px-3 px-lg-4 py-2">
    <div class="container-fluid p-0">
      <a class="navbar-brand text-white d-flex align-items-center" href="/">
        <img src="/images/la bamba logo.png" alt="Logo" class="me-2 brand-logo-rest">
        <span class="fw-bold fs-6 text-white">LA BAMBA RESTAURANTE</span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navRest">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navRest">
        <ul class="navbar-nav ms-auto gap-lg-3 align-items-center">
          <li class="nav-item ms-lg-2">
            <a class="btn bg-burgundy text-white fw-bold px-4 py-2 rounded-pill text-uppercase" href="/">Volver al inicio</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<section class="hero-restaurante text-white text-center">
    <div class="container py-5">
        <img src="/images/la bamba logo.png" alt="Logo del restaurante" class="mb-3 hero-logo-rest">
        <h1 class="display-4 fw-bold tracking-wide">LA BAMBA RESTAURANTE</h1>
        <p class="fs-4 fw-light opacity-75 mb-4">El mejor sabor y tradición gastronómica de todo Celaya</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="#menu" class="btn btn-gold text-dark fw-bold rounded-pill px-5 py-2">Explorar Menú</a>
            <a href="#reservaciones" class="btn btn-outline-light fw-semibold rounded-pill px-5 py-2">Reservar Mesa</a>
        </div>
    </div>
</section>

<!-- MENÚ: libro 3D alimentado por GET /api/menu -->
<section id="menu" class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="text-gold fw-bold text-uppercase small tracking-wide">Nuestra carta</span>
            <h2 class="display-6 fw-bold text-burgundy mb-0">Conoce Nuestro Menú</h2>
        </div>

        <div class="menu-vitrina">
            <figure class="menu-vitrina-foto mb-0">
                <img src="/images/bar.jpg" alt="Bar de La Bamba Restaurante" loading="lazy">
                <span>Bar y coctelería de la casa</span>
            </figure>
            <figure class="menu-vitrina-foto mb-0">
                <img src="/images/restaurente_servicio.jpg" alt="Servicio en La Bamba Restaurante" loading="lazy">
                <span>Servicio cálido en cada mesa</span>
            </figure>
            <article class="menu-dato">
                <i class="bi bi-egg-fried"></i>
                <div>
                    <h3>Cocina Mexicana</h3>
                    <p>Sabores tradicionales con ingredientes de la región.</p>
                </div>
            </article>
            <article class="menu-dato">
                <i class="bi bi-people"></i>
                <div>
                    <h3>Ambiente Familiar</h3>
                    <p>Espacios cómodos para compartir en pareja, familia o con amigos.</p>
                </div>
            </article>
            <article class="menu-dato">
                <i class="bi bi-cup-straw"></i>
                <div>
                    <h3>Bar y Coctelería</h3>
                    <p>Bebidas clásicas y propuestas de la casa para acompañar tu comida.</p>
                </div>
            </article>
            <article class="menu-dato">
                <i class="bi bi-stars"></i>
                <div>
                    <h3>Sabor Tradicional</h3>
                    <p>Recetas que celebran la cocina de Guanajuato y México.</p>
                </div>
            </article>
        </div>

        <div class="menu-stage">
            <button id="toggleVista" class="menu-vista-toggle" type="button" hidden aria-label="Ver menú en lista" title="Ver en lista" aria-controls="carta3d vistaLista">
                <i class="bi bi-eye"></i>
            </button>

            <div id="carta3d" class="carta3d-section" hidden aria-label="Carta interactiva en 3D">
                <div id="carta3dMount" class="carta3d-mount"></div>
                <button id="cartaPrev" class="carta-flecha carta-flecha-izq" type="button" aria-label="Hoja anterior" hidden>
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button id="cartaNext" class="carta-flecha carta-flecha-der" type="button" aria-label="Hoja siguiente" hidden>
                    <i class="bi bi-chevron-right"></i>
                </button>
                <div class="carta3d-pie">
                    <span id="cartaPagina" class="badge rounded-pill px-3 py-2" hidden>Hoja 1 / 1</span>
                </div>
            </div>

            <div id="vistaLista">
                <div id="gridMenuRestaurante" class="row g-4">
                    <div class="col-12 text-center py-4">
                        <div class="spinner-border text-burgundy" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- RESERVACIONES -->
<section id="reservaciones" class="py-5 bg-white border-top">
    <div class="container py-3">
        <div class="row g-4 align-items-stretch justify-content-center">
            <div class="col-lg-6">
                <div class="reserva-foto h-100">
                    <img src="/images/restaurente_servicio.jpg" alt="Servicio en La Bamba Restaurante" loading="lazy">
                    <div class="reserva-foto-texto">
                        <span>Vive la experiencia</span>
                        <h3>La Bamba Restaurante</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100">
                    <div class="card-header bg-burgundy text-white text-center py-3">
                        <h3 class="h4 mb-0 text-gold fw-bold">Reserva tu Mesa</h3>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <?php if (isset($_GET['ok'])): ?>
                            <div class="alert alert-success text-center fw-semibold">¡Reserva registrada con éxito!</div>
                        <?php endif; ?>

                        <?php if (!empty($errores)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errores as $error): ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="/restaurante/guardar" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nombre completo</label>
                                <input class="form-control" type="text" name="nombre" placeholder="Ej. Juan Pérez"
                                       minlength="2" maxlength="100"
                                       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,100}"
                                       title="Solo letras y espacios, entre 2 y 100 caracteres"
                                       value="<?= htmlspecialchars($datos_previos['nombre'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Teléfono / WhatsApp</label>
                                <input class="form-control" type="text" name="telefono" placeholder="Ej. 461 123 4567"
                                       maxlength="20"
                                       pattern="[0-9\s()+-]{7,20}"
                                       title="Ingresa un teléfono válido, ej. 461 123 4567"
                                       value="<?= htmlspecialchars($datos_previos['telefono'] ?? '') ?>" required>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label fw-semibold">Fecha</label>
                                    <input class="form-control" type="date" name="fecha" min="<?= date('Y-m-d') ?>"
                                           value="<?= htmlspecialchars($datos_previos['fecha'] ?? '') ?>" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-semibold">Personas</label>
                                    <input class="form-control" type="number" name="personas" min="1" max="99"
                                           value="<?= htmlspecialchars($datos_previos['personas'] ?? '') ?>" required>
                                </div>
                            </div>

                            <button type="submit" class="btn bg-burgundy text-white fw-bold w-100 py-2 rounded-pill">
                                Confirmar Reserva
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white py-4">
    <div class="container text-center small opacity-75">
        <p class="mb-1">&copy; 2026 La Bamba Restaurante - Gran Hotel Campestre.</p>
        <p class="mb-0">
            <a href="/" class="text-gold text-decoration-none">Volver al inicio</a> |
            <a href="/admin" class="text-white text-decoration-none">Panel Admin</a>
        </p>
    </div>
</footer>

<!-- Modal alimentado por GET /api/menu?id=X -->
<div class="modal fade" id="modalPlatillo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <img id="platilloImg" src="/images/comida.jpg" class="w-100 object-fit-cover" height="230" alt="Platillo">
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span id="platilloCat" class="badge bg-dark rounded-pill"></span>
                    <span id="platilloPrecio" class="fw-bold text-burgundy fs-4"></span>
                </div>
                <h4 id="platilloNombre" class="fw-bold text-dark mb-2"></h4>
                <p id="platilloDesc" class="text-secondary mb-3"></p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">ID API #<span id="platilloId"></span></span>
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let platillosRestaurante = [];
let modalPlatillo = null;

function renderPlatillos(lista) {
    const grid = document.getElementById('gridMenuRestaurante');
    if (!Array.isArray(lista) || lista.length === 0) {
        grid.innerHTML = '<div class="col-12"><div class="alert alert-light text-center">No hay platillos registrados.</div></div>';
        return;
    }
    grid.innerHTML = lista.map(p => `
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm menu-card bg-white">
                <img src="${p.imagen || '/images/comida.jpg'}" class="card-img-top object-fit-cover" height="220" alt="${p.nombre}">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-dark rounded-pill">${p.categoria}</span>
                        <span class="fw-bold text-burgundy fs-5">$${Number(p.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 })}</span>
                    </div>
                    <h4 class="h5 fw-bold text-dark mb-1">${p.nombre}</h4>
                    <p class="text-muted small flex-grow-1">${p.descripcion}</p>
                    <button class="btn btn-outline-dark btn-sm rounded-pill mt-2 align-self-start px-3" onclick="verPlatillo(${p.id})">
                        <i class="bi bi-eye me-1"></i>Ver platillo (API)
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

// Consumo GET (Uno): /api/menu?id=X
function verPlatillo(id) {
    fetch(`/api/menu?id=${id}`)
        .then(res => res.json())
        .then(p => {
            if (!p || !p.id) return;
            document.getElementById('platilloId').textContent = p.id;
            document.getElementById('platilloNombre').textContent = p.nombre;
            document.getElementById('platilloDesc').textContent = p.descripcion;
            document.getElementById('platilloCat').textContent = p.categoria;
            document.getElementById('platilloPrecio').textContent = '$' + Number(p.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 });
            document.getElementById('platilloImg').src = p.imagen || '/images/comida.jpg';
            modalPlatillo.show();
        });
}

document.addEventListener('DOMContentLoaded', () => {
    modalPlatillo = new bootstrap.Modal(document.getElementById('modalPlatillo'));
    // Consumo GET (Todos): /api/menu
    fetch('/api/menu')
        .then(res => res.json())
        .then(data => {
            platillosRestaurante = Array.isArray(data) ? data : [];
            renderPlatillos(platillosRestaurante);
            window.menuData = platillosRestaurante;
            window.dispatchEvent(new CustomEvent('menu-listo', { detail: platillosRestaurante }));
        });
});
</script>
<script type="module" src="/js/menu3d.js"></script>
</body>
</html>
