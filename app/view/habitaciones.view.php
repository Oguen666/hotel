<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habitaciones | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <style>
        .hero-rooms {
            background: linear-gradient(rgba(15, 15, 15, 0.62), rgba(15, 15, 15, 0.72)), url('/images/habitacion3.jpg') center/cover no-repeat;
            padding: 7.5rem 0 4rem;
        }
        .price-badge {
            background: var(--burgundy);
            color: #fff;
            padding: 0.45rem 0.95rem;
            border-radius: 50rem;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 0.5rem 1.5rem rgba(36, 31, 27, 0.18);
        }
        .room-showcase {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(300px, 0.75fr);
            gap: clamp(1.25rem, 3vw, 2.5rem);
            align-items: center;
            margin-bottom: clamp(3rem, 6vw, 5rem);
        }
        .room-showcase.is-reverse {
            grid-template-columns: minmax(300px, 0.75fr) minmax(0, 1.25fr);
        }
        .room-showcase.is-reverse .showcase-photo {
            grid-column: 2;
            grid-row: 1;
        }
        .room-showcase.is-reverse .showcase-info {
            grid-column: 1;
            grid-row: 1;
            margin-top: -3.25rem;
        }
        .showcase-photo {
            position: relative;
            display: block;
            width: 100%;
            border: 0;
            padding: 0;
            border-radius: 1.5rem;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 1.5rem 3.5rem rgba(36, 31, 27, 0.16);
            text-align: left;
            cursor: pointer;
            appearance: none;
        }
        .showcase-photo:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 4px;
        }
        .showcase-photo::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(15, 13, 12, 0.55) 0%, rgba(15, 13, 12, 0) 58%);
            pointer-events: none;
        }
        .showcase-photo img {
            display: block;
            width: 100%;
            height: clamp(340px, 38vw, 460px);
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .showcase-photo:hover img {
            transform: scale(1.04);
        }
        .showcase-photo .price-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            z-index: 2;
        }
        .showcase-info {
            position: relative;
            margin-top: 3.25rem;
            padding: clamp(1.5rem, 3vw, 2.25rem);
            border-radius: 1.35rem;
            background: #fff;
            border: 1px solid #eee8dd;
            box-shadow: 0 1.5rem 3.5rem rgba(36, 31, 27, 0.12);
        }
        .showcase-eyebrow {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--burgundy);
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }
        .showcase-info h2 {
            margin: 0 0 0.75rem;
            color: #2b2521;
            font-size: clamp(1.55rem, 2.4vw, 2.1rem);
            font-weight: 800;
        }
        .showcase-desc {
            margin: 0;
            color: #6f665f;
            line-height: 1.7;
        }
        .amenity-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
            margin: 1.35rem 0;
        }
        .amenity {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.7rem 0.8rem;
            border-radius: 0.75rem;
            background: #faf7f1;
            color: #4b433d;
            font-size: 0.84rem;
            font-weight: 600;
        }
        .amenity i {
            flex: 0 0 auto;
            width: 1rem;
            color: var(--burgundy);
            text-align: center;
        }
        .showcase-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
        }
        .showcase-actions .btn {
            border-radius: 999px;
            font-weight: 700;
        }
        .gallery-carousel img {
            width: 100%;
            height: min(62vh, 540px);
            object-fit: cover;
        }
        .gallery-carousel .carousel-control-prev,
        .gallery-carousel .carousel-control-next {
            width: 12%;
        }
        @media (max-width: 991.98px) {
            .room-showcase,
            .room-showcase.is-reverse {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .room-showcase.is-reverse .showcase-photo,
            .room-showcase.is-reverse .showcase-info {
                grid-column: auto;
                grid-row: auto;
            }
            .showcase-photo,
            .room-showcase.is-reverse .showcase-photo {
                order: 1;
            }
            .showcase-info,
            .room-showcase.is-reverse .showcase-info {
                order: 2;
                margin-top: 0;
            }
            .showcase-photo img {
                height: 330px;
            }
        }
        @media (max-width: 575.98px) {
            .amenity-grid {
                grid-template-columns: 1fr;
            }
            .showcase-photo img {
                height: 270px;
            }
            .gallery-carousel img {
                height: 46vh;
            }
        }
    </style>
</head>
<body class="bg-marble">

<header class="site-header fixed-top w-100">
  <nav class="navbar navbar-expand-lg navbar-dark main-nav px-3 px-lg-4 py-2">
    <div class="container-fluid p-0">
      <a class="navbar-brand text-white d-flex align-items-center" href="/">
        <img src="/images/hotel logo.png" alt="Logo" height="45" class="me-2">
        <span class="fw-bold fs-6 text-white">GRAN HOTEL CAMPESTRE</span>
      </a>
      <button class="navbar-toggler shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menuNav">
        <ul class="navbar-nav ms-auto gap-lg-3 align-items-center">
          <li class="nav-item ms-lg-2">
            <a class="btn bg-burgundy text-white fw-bold px-4 py-2 rounded-pill text-uppercase" href="/">Volver al inicio</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<section class="hero-rooms text-white text-center">
    <div class="container">
        <span class="badge bg-gold text-dark rounded-pill px-3 py-2 mb-2 text-uppercase fw-bold">Confort & Naturaleza</span>
        <h1 class="display-5 fw-bold">Encuentra tu Espacio Ideal</h1>
        <p class="lead opacity-75 mb-0">Consulte nuestro catálogo de habitaciones y tarifas por noche</p>
    </div>
</section>

<main class="container py-5">
    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success rounded-4 shadow-sm">¡Habitación registrada con éxito!</div>
    <?php endif; ?>

    <!-- Barra de filtro en vivo + botón de nueva habitación -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
        <div class="row g-3 align-items-center">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="filtroTexto" class="form-control border-0 bg-light" placeholder="Buscar por nombre o amenidad...">
                </div>
            </div>
            <div class="col-md-5">
                <select id="filtroCapacidad" class="form-select border-0 bg-light">
                    <option value="0">Todas las capacidades</option>
                    <option value="1">1 o más personas</option>
                    <option value="2">2 o más personas</option>
                    <option value="3">3 personas (máximo)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Listado de habitaciones -->
    <div id="gridHabitaciones" class="row g-4">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-burgundy" role="status"></div>
            <p class="text-muted mt-2">Cargando habitaciones...</p>
        </div>
    </div>
</main>

<!-- Galería de fotos de habitación -->
<div class="modal fade" id="modalGaleriaHabitacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="modal-header bg-burgundy text-white border-0 py-3 px-4">
                <div>
                    <h5 id="galeriaTitulo" class="modal-title fw-bold mb-0"></h5>
                    <span id="galeriaSubtitulo" class="small opacity-75"></span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-0 bg-dark">
                <div id="carruselGaleria" class="carousel slide gallery-carousel" data-bs-ride="false">
                    <div id="galeriaInterior" class="carousel-inner"></div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carruselGaleria" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carruselGaleria" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Siguiente</span>
                    </button>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white px-4 py-3">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
                <a id="galeriaBtnReservar" href="/reservacion" class="btn bg-burgundy text-white rounded-pill px-4 fw-bold">Reservar esta habitación</a>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center small opacity-75">
        <p class="mb-1">&copy; 2026 Gran Hotel Campestre. Todos los derechos reservados.</p>
        <p class="mb-0">Boulevard Adolfo López Mateos #1256, Celaya, Guanajuato.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let catalogoHabitaciones = [];
let galeriaInstancia = null;

const galeriasPorHabitacion = {
    '3': ['/images/habitacion1.jpeg', '/images/ba%C3%B1o.jpg', '/images/habitacion_sencilla.jpg', '/images/room_service.jpg'],
    '4': ['/images/ejecutiva.jpg', '/images/ba%C3%B1o2.jpg', '/images/habitaciones_sencillas.jpg', '/images/room_service.jpg'],
    '5': ['/images/presidencial.jpg', '/images/ba%C3%B1o.jpg', '/images/habitacion3.jpg', '/images/room_service.jpg'],
    '7': ['/images/habitacion3.jpg', '/images/ba%C3%B1o2.jpg', '/images/ejecutiva.jpg', '/images/room_service.jpg']
};

function esc(valor) {
    const mapa = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
    return String(valor ?? '').replace(/[&<>"']/g, caracter => mapa[caracter]);
}

function formatoPrecio(valor) {
    return '$' + Number(valor || 0).toLocaleString('es-MX', { minimumFractionDigits: 2 });
}

function capacidadMaxima(habitacion) {
    return Math.min(Math.max(Number(habitacion.capacidad) || 1, 1), 3);
}

function obtenerCamas(habitacion) {
    const texto = (String(habitacion.descripcion || '') + ' ' + String(habitacion.nombre || '')).toLowerCase();
    if (texto.includes('2 camas') || texto.includes('dos camas')) return '2 camas matrimoniales';
    if (texto.includes('king')) return '1 cama king size';
    if (texto.includes('queen')) return '1 cama queen size';
    if (texto.includes('suite')) return '1 cama king size';
    return '1 cama doble';
}

function obtenerGaleria(habitacion) {
    return galeriasPorHabitacion[String(habitacion.id)] || [
        habitacion.imagen || '/images/habitacion1.jpeg',
        '/images/ba%C3%B1o.jpg',
        '/images/habitacion3.jpg',
        '/images/room_service.jpg'
    ];
}

function renderHabitaciones(lista) {
    const grid = document.getElementById('gridHabitaciones');
    if (!Array.isArray(lista) || lista.length === 0) {
        grid.innerHTML = '<div class="col-12"><div class="alert alert-light text-center rounded-4 shadow-sm">No se encontraron habitaciones con ese filtro.</div></div>';
        return;
    }

    grid.innerHTML = lista.map((h, indice) => {
        const invertida = indice % 2 === 1;
        const imagen = h.imagen || '/images/habitacion1.jpeg';
        const reservaUrl = `/reservacion?habitacion=${encodeURIComponent(h.nombre || '')}`;
        return `
            <div class="col-12">
                <article class="room-showcase ${invertida ? 'is-reverse' : ''}">
                    <button type="button" class="showcase-photo" aria-label="Ver galería de ${esc(h.nombre)}" onclick="verGaleriaHabitacion(${Number(h.id) || 0})">
                        <img src="${esc(imagen)}" alt="${esc(h.nombre)}" loading="lazy">
                        <span class="price-badge">${formatoPrecio(h.precio)} / noche</span>
                    </button>
                    <div class="showcase-info">
                        <span class="showcase-eyebrow">Habitación ${String(indice + 1).padStart(2, '0')}</span>
                        <h2>${esc(h.nombre)}</h2>
                        <p class="showcase-desc">${esc(h.descripcion)}</p>
                        <div class="amenity-grid">
                            <span class="amenity"><i class="bi bi-wifi"></i> Wi-Fi de alta velocidad</span>
                            <span class="amenity"><i class="bi bi-tv"></i> Smart TV</span>
                            <span class="amenity"><i class="bi bi-bed"></i> ${esc(obtenerCamas(h))}</span>
                            <span class="amenity"><i class="bi bi-people"></i> Hasta ${capacidadMaxima(h)} personas</span>
                            <span class="amenity"><i class="bi bi-snow"></i> Aire acondicionado</span>
                            <span class="amenity"><i class="bi bi-thermometer-half"></i> Radiador</span>
                            <span class="amenity"><i class="bi bi-water"></i> Baño privado</span>
                            <span class="amenity"><i class="bi bi-cup-hot"></i> Servicio a habitación</span>
                        </div>
                        <div class="showcase-actions">
                            <a href="${esc(reservaUrl)}" class="btn bg-burgundy text-white px-4">Reservar ahora</a>
                        </div>
                    </div>
                </article>
            </div>
        `;
    }).join('');
}

function verGaleriaHabitacion(id) {
    const habitacion = catalogoHabitaciones.find(h => String(h.id) === String(id));
    if (!habitacion) return;

    const fotos = obtenerGaleria(habitacion);
    document.getElementById('galeriaTitulo').textContent = habitacion.nombre || 'Habitación';
    document.getElementById('galeriaSubtitulo').textContent = `${fotos.length} fotos · hasta ${capacidadMaxima(habitacion)} personas`;
    document.getElementById('galeriaBtnReservar').href = `/reservacion?habitacion=${encodeURIComponent(habitacion.nombre || '')}`;
    document.getElementById('galeriaInterior').innerHTML = fotos.map((foto, indice) => `
        <div class="carousel-item ${indice === 0 ? 'active' : ''}">
            <img src="${esc(foto)}" class="d-block w-100" alt="${esc(habitacion.nombre)} - foto ${indice + 1}" loading="${indice === 0 ? 'eager' : 'lazy'}">
        </div>
    `).join('');
    galeriaInstancia.show();
}

function aplicarFiltros() {
    const texto = document.getElementById('filtroTexto').value.toLowerCase().trim();
    const capMin = parseInt(document.getElementById('filtroCapacidad').value, 10) || 0;
    const filtradas = catalogoHabitaciones.filter(h => {
        const coincideTexto = !texto || ((h.nombre || '') + ' ' + (h.descripcion || '')).toLowerCase().includes(texto);
        const coincideCap = capacidadMaxima(h) >= capMin;
        return coincideTexto && coincideCap;
    });
    renderHabitaciones(filtradas);
}

document.addEventListener('DOMContentLoaded', () => {
    galeriaInstancia = new bootstrap.Modal(document.getElementById('modalGaleriaHabitacion'));
    document.getElementById('filtroTexto').addEventListener('input', aplicarFiltros);
    document.getElementById('filtroCapacidad').addEventListener('change', aplicarFiltros);

    fetch('/api/habitaciones')
        .then(res => res.json())
        .then(data => {
            catalogoHabitaciones = Array.isArray(data) ? data : [];
            renderHabitaciones(catalogoHabitaciones);

            const params = new URLSearchParams(window.location.search);
            if (params.get('ver')) {
                verGaleriaHabitacion(params.get('ver'));
            }
        });
});
</script>
</body>
</html>
