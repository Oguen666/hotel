<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gran Hotel Campestre | Celaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <style>
        .hero-badge {
            background: rgba(197, 160, 89, 0.2);
            border: 1px solid var(--gold);
            color: #fff;
            letter-spacing: 2px;
            font-size: 0.75rem;
        }
        #fuente1 {
            font-size: clamp(2.4rem, 4.2vw, 3.6rem);
            line-height: 1.05;
        }
        #fuente2 {
            font-size: clamp(1.05rem, 1.3vw, 1.25rem);
        }
        .topbar {
            height: 38px;
            overflow: hidden;
            font-size: 0.85rem;
            background: rgba(22, 21, 20, 0.78);
            backdrop-filter: blur(14px) saturate(1.15);
            -webkit-backdrop-filter: blur(14px) saturate(1.15);
            transition: height 0.35s ease;
        }
        .topbar-inner {
            height: 38px;
            transition: transform 0.35s ease;
        }
        .site-header.header-compacto .topbar {
            height: 0;
        }
        .site-header.header-compacto .topbar-inner {
            transform: translateY(-100%);
        }
        .topbar-link {
            transition: color 0.25s ease;
        }
        .topbar-link:hover {
            color: var(--gold) !important;
        }
        @media (max-width: 767.98px) {
            .topbar-label {
                display: none;
            }
        }
        .section-title {
            font-size: clamp(2rem, 2.8vw, 2.6rem);
            line-height: 1.15;
        }
        .section-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 1.5rem 1rem;
            background-color: #faf9f6;
            color: var(--gold);
        }
        .section-divider .divider-line {
            display: block;
            height: 1px;
            width: min(160px, 22vw);
            background: linear-gradient(90deg, transparent, rgba(197, 160, 89, 0.7));
        }
        .section-divider .divider-line:last-child {
            background: linear-gradient(90deg, rgba(197, 160, 89, 0.7), transparent);
        }
        .section-divider img {
            height: 30px;
            width: auto;
            opacity: 0.9;
        }
        .showcase-carousel .carousel-inner {
            border-radius: 1.25rem;
        }
        .showcase-section {
            background: #0e0c0b;
        }
        .showcase-bg {
            position: absolute;
            inset: 0;
            overflow: hidden;
            background: #0e0c0b;
        }
        .showcase-bg-track {
            display: flex;
            height: 100%;
            width: max-content;
            filter: blur(9px);
            animation: showcase-scroll 75s linear infinite;
            will-change: transform;
        }
        .showcase-bg-item {
            flex: 0 0 380px;
            height: 100%;
        }
        .showcase-bg-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.85;
        }
        .showcase-bg-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                rgba(12, 10, 9, 0.90) 0%,
                rgba(12, 10, 9, 0.66) 28%,
                rgba(12, 10, 9, 0.66) 72%,
                rgba(12, 10, 9, 0.90) 100%);
        }
        @keyframes showcase-scroll {
            from { transform: translateX(0) scale(1.08); }
            to { transform: translateX(-25%) scale(1.08); }
        }
        @media (prefers-reduced-motion: reduce) {
            .showcase-bg-track {
                animation: none;
            }
        }
        .showcase-card {
            background: #fff;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 1.5rem 3rem rgba(0, 0, 0, 0.45);
        }
        .showcase-media {
            position: relative;
            min-height: 250px;
        }
        .showcase-media img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .showcase-body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 1.75rem;
        }
        .showcase-title {
            font-size: clamp(1.45rem, 2vw, 2.1rem);
        }
        .showcase-price {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1;
        }
        .carousel-nav {
            display: flex;
        }
        .carousel-arrow-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            transition: all 0.25s ease;
        }
        .carousel-arrow-btn:hover {
            background: var(--gold);
            border-color: var(--gold);
            color: #1a1a1a;
        }
        .showcase-carousel .carousel-indicators {
            position: static;
            margin: 0;
        }
        .showcase-carousel .carousel-indicators [data-bs-target] {
            width: 8px;
            height: 8px;
            border: 0;
            border-radius: 50%;
            margin: 0 4px;
            opacity: 1;
            background: rgba(255, 255, 255, 0.45);
            transition: all 0.25s ease;
        }
        .showcase-carousel .carousel-indicators .active {
            width: 22px;
            border-radius: 50rem;
            background: var(--gold);
        }
        @media (min-width: 992px) {
            .showcase-media {
                min-height: 380px;
            }
            .showcase-body {
                padding: 2.25rem;
            }
        }
        @media (max-width: 991.98px) {
            .showcase-bg-item {
                flex-basis: 260px;
            }
            .showcase-bg-track {
                filter: blur(7px);
            }
        }
        .booking-bar-wrap {
            background: var(--burgundy);
            padding: 1.75rem 0;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12), inset 0 -1px 0 rgba(0, 0, 0, 0.18);
        }
        .booking-bar {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 1rem;
            box-shadow: 0 1rem 2.5rem rgba(0, 0, 0, 0.12);
            padding: 1rem;
        }
        .booking-bar .form-label {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-weight: 700;
            color: #6c757d;
            margin-bottom: 0.3rem;
        }
        .booking-bar .form-control,
        .booking-bar .form-select {
            border-color: #e5e1d8;
            border-radius: 0.65rem;
            min-height: 44px;
        }
        .booking-bar .form-control:focus,
        .booking-bar .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 0.2rem rgba(197, 160, 89, 0.18);
        }
        .booking-bar .btn {
            min-height: 44px;
        }
        .booking-bar-summary {
            min-height: 44px;
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--burgundy);
            line-height: 1.2;
        }
        .reviews-section {
            background: #faf9f6;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }
        .reviews-table {
            min-width: 760px;
        }
        .reviews-table thead th {
            padding: 1rem 1.25rem;
            border-bottom: 0;
            background: #f4efe4;
            color: #6b5a4a;
            font-size: 0.74rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .reviews-table tbody td {
            padding: 1.15rem 1.25rem;
            color: #4b4541;
            vertical-align: middle;
        }
        .reviews-table td:first-child {
            min-width: 190px;
        }
        .reviews-table td:first-child strong,
        .reviews-table td:first-child span {
            white-space: nowrap;
        }
        .reviews-table tbody tr + tr td {
            border-top: 1px solid #efeae1;
        }
        .reviews-stars {
            color: var(--gold);
            font-size: 0.95rem;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }
        .reviews-stars .bi-star {
            color: #d8cec0;
        }
        .amenities-section {
            background: #faf9f6;
            padding: 2.5rem 0;
        }
        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-auto-rows: 190px;
            gap: 1rem;
        }
        .amenity-card {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            background: #1a1a1a;
            box-shadow: 0 0.75rem 1.75rem rgba(0, 0, 0, 0.12);
        }
        .amenity-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .amenity-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(10, 8, 7, 0.85) 0%, rgba(10, 8, 7, 0.35) 48%, rgba(10, 8, 7, 0) 78%);
        }
        .amenity-card:hover img {
            transform: scale(1.05);
        }
        .amenity-label {
            position: absolute;
            left: 1.15rem;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2;
            max-width: 68%;
            margin: 0;
            color: #fff;
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.25;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.55);
        }
        .amenity-card--grande {
            grid-column: span 2;
            grid-row: span 2;
        }
        .amenity-card--grande .amenity-label {
            font-size: 1.35rem;
            max-width: 60%;
        }
        .amenity-card--ancha {
            grid-column: span 2;
        }
        @media (max-width: 991.98px) {
            .amenities-grid {
                grid-template-columns: repeat(2, 1fr);
                grid-auto-rows: 170px;
            }
            .amenity-card--ancha {
                grid-column: span 1;
            }
        }
        @media (max-width: 575.98px) {
            .booking-bar-wrap {
                padding-top: 1rem;
            }
            .amenities-grid {
                grid-template-columns: 1fr;
                grid-auto-rows: 180px;
            }
            .amenity-card--grande,
            .amenity-card--ancha {
                grid-column: span 1;
                grid-row: span 1;
            }
        }
        .whatsapp-float {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 1045;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background-color: #25d366;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(37, 211, 102, 0.4);
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .whatsapp-float:hover,
        .whatsapp-float:focus {
            background-color: #1ebe5d;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(37, 211, 102, 0.5);
        }
    </style>
</head>
<body class="bg-marble">

<header class="site-header fixed-top w-100">
  <div class="topbar">
    <div class="topbar-inner text-white px-3 px-lg-4 d-flex justify-content-end align-items-center gap-3">
      <a href="https://wa.me/524611391273?text=Hola%2C%20me%20gustaria%20comunicarme%20con%20ustedes%20por%20medio%20de%20Whatsapp" target="_blank" rel="noopener" class="topbar-link text-white text-decoration-none d-flex align-items-center">
        <i class="fa-brands fa-whatsapp me-1"></i>
        <span class="topbar-label">Mandanos un WhatsApp</span>
      </a>
      <a href="/login" class="topbar-link text-white text-decoration-none d-flex align-items-center">
        <i class="bi bi-person-lock me-1"></i>
        <span class="topbar-label">Acceso Personal</span>
      </a>
      <span class="border-start border-secondary ps-3 d-flex align-items-center">
        <i class="fa-solid fa-phone me-2 text-gold"></i>Llama a recepción. +52 461 139 1273
      </span>
    </div>
  </div>
  <nav class="navbar navbar-expand-lg navbar-dark main-nav px-3 px-lg-4 py-2">
    <div class="container-fluid p-0">
      <a class="navbar-brand text-white d-flex align-items-center" href="/">
        <img src="/images/hotel logo.png" alt="Logo" height="45" class="me-2">
        <span class="fw-bold fs-6 text-white d-none d-sm-block">GRAN HOTEL CAMPESTRE</span>
      </a>

      <button class="navbar-toggler shadow-none border-0 px-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuPrincipal">
        <ul class="navbar-nav ms-auto gap-lg-3 align-items-center text-center mt-3 mt-lg-0">
          <li class="nav-item"><a class="nav-link text-white fw-bold text-uppercase py-2" href="/habitaciones">Habitaciones</a></li>
          <li class="nav-item"><a class="nav-link text-white fw-bold text-uppercase py-2" href="/restaurante">Restaurante</a></li>
          <li class="nav-item"><a class="nav-link text-white fw-bold text-uppercase py-2" href="/eventos">Eventos</a></li>
          <li class="nav-item"><a class="nav-link text-white fw-bold text-uppercase py-2" href="#ubicanos">Ubícanos</a></li>
          <li class="nav-item"><a class="nav-link text-white fw-bold text-uppercase py-2" href="">Preguntas Frecuentes</a></li>
          <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
            <a class="btn bg-burgundy text-white fw-bold px-4 py-2 rounded-pill text-uppercase shadow-sm" href="/reservacion">
              Reservar Ahora
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<div id="heroCarousel" class="carousel slide carousel-fade position-relative" data-bs-ride="carousel" data-bs-interval="4000">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="/images/piscina.jpg" class="d-block w-100 vh-100 object-fit-cover" alt="Piscina">
      <div class="overlay-dark"></div>
    </div>
    <div class="carousel-item">
      <img src="/images/desayuno.jpg" class="d-block w-100 vh-100 object-fit-cover" alt="Desayunos">
      <div class="overlay-dark"></div>
    </div>
    <div class="carousel-item">
      <img src="/images/jardin.jpg" class="d-block w-100 vh-100 object-fit-cover" alt="Jardines">
      <div class="overlay-dark"></div>
    </div>
  </div>

  <div class="position-absolute top-50 start-50 translate-middle text-center text-white z-2 w-100 px-3">
    <span class="badge hero-badge rounded-pill px-3 py-2 mb-3 text-uppercase">Estancia de Lujo en el Bajío</span>
    <h1 class="fw-bold tracking-wide text-uppercase" id="fuente1">Gran Hotel Campestre</h1>
    <p class="fw-light mb-3" id="fuente2">Naturaleza, gastronomía y descanso exclusivo en Celaya</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="/habitaciones" class="btn btn-gold text-dark rounded-pill px-4 py-2 fw-bold">Explorar Habitaciones</a>
      <a href="/reservacion" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">Reservar Estancia</a>
    </div>
  </div>

  <div class="position-absolute bottom-0 start-0 p-4 text-white z-2 w-100 d-none d-md-flex justify-content-between align-items-end bg-gradient-bottom">
    <div>
        <p class="fs-6 mb-0 fw-bold">CELAYA, GUANAJUATO</p>
        <p class="small mb-0 opacity-75">Boulevard Adolfo López Mateos #1256</p>
    </div>
    <p class="small mb-0 opacity-75">+52 (461) 139 1273</p>
  </div>
</div>

<main class="pb-5">

<!-- BARRA DE RESERVA RÁPIDA -->
<section class="booking-bar-wrap" aria-label="Reserva rápida">
    <div class="container">
        <form id="formReservaRapida" action="/reservacion" method="GET" class="booking-bar">
            <div class="row g-3 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label for="reservaHabitacion" class="form-label">Habitación</label>
                    <select id="reservaHabitacion" name="habitacion" class="form-select" required disabled>
                        <option value="" selected disabled>Cargando habitaciones...</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <label for="reservaEntrada" class="form-label">Check-in</label>
                    <input type="date" id="reservaEntrada" name="fecha_entrada" class="form-control"
                           min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <label for="reservaSalida" class="form-label">Check-out</label>
                    <input type="date" id="reservaSalida" name="fecha_salida" class="form-control"
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                           value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div id="reservaResumen" class="booking-bar-summary">Selecciona una habitación</div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <button type="submit" class="btn btn-gold text-dark fw-bold w-100 rounded-pill">
                        <i class="bi bi-calendar-check me-1"></i>Reservar
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- SECCION HABITACIONES CONSUMIENDO GET /api/habitaciones -->
<section id="habitaciones" class="showcase-section position-relative overflow-hidden py-4">
    <div class="showcase-bg" aria-hidden="true">
        <div id="cintaHabitaciones" class="showcase-bg-track"></div>
        <div class="showcase-bg-overlay"></div>
    </div>

    <div class="container position-relative py-3" style="z-index: 2;">
        <div class="text-center mb-4">
            <span class="text-gold fw-bold text-uppercase small tracking-wide">Confort y Descanso</span>
            <h2 class="section-title fw-bold text-white mb-2">Nuestras Habitaciones</h2>
            <p class="text-white-50 mb-0">Espacios pensados para descansar y disfrutar del campo.</p>
        </div>

        <div id="carruselHabitacionesHome" class="carousel slide showcase-carousel" data-bs-touch="true">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="showcase-card d-flex align-items-center justify-content-center" style="min-height: 380px;">
                        <div class="text-center py-5">
                            <div class="spinner-border text-burgundy" role="status"></div>
                            <p class="text-muted mt-3 mb-0">Cargando habitaciones...</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="navHabitacionesHome" class="carousel-nav d-none align-items-center justify-content-center gap-3 mt-3">
                <button class="carousel-arrow-btn" type="button" data-bs-target="#carruselHabitacionesHome" data-bs-slide="prev" aria-label="Habitación anterior">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <div id="indHabitacionesHome" class="carousel-indicators position-static m-0"></div>
                <button class="carousel-arrow-btn" type="button" data-bs-target="#carruselHabitacionesHome" data-bs-slide="next" aria-label="Habitación siguiente">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
            <a href="/habitaciones" class="btn btn-outline-light rounded-pill px-4 py-2">
                Ver todas las habitaciones
            </a>
            <a href="/reservacion" class="btn btn-gold text-dark rounded-pill px-4 py-2 fw-semibold">
                Reservar
            </a>
        </div>
    </div>
</section>

<!-- MOSAICO DE AMENIDADES -->
<section class="amenities-section" aria-label="Amenidades del hotel">
    <div class="container">
        <div class="text-center mb-4">
            <span class="text-gold fw-bold text-uppercase small tracking-wide">Servicios para tu estancia</span>
            <h2 class="section-title fw-bold text-burgundy mb-2">Amenidades</h2>
        </div>
        <div class="amenities-grid">
            <article class="amenity-card amenity-card--grande">
                <img src="/images/exterior.jpg" alt="Exteriores y alberca del hotel" loading="lazy">
                <p class="amenity-label">Alberca y jardines al aire libre</p>
            </article>
            <article class="amenity-card">
                <img src="/images/parking.jpg" alt="Estacionamiento del hotel" loading="lazy">
                <p class="amenity-label">Estacionamiento privado gratuito</p>
            </article>
            <article class="amenity-card">
                <img src="/images/lavanderia.jpg" alt="Servicio de lavandería" loading="lazy">
                <p class="amenity-label">Servicio de lavandería</p>
            </article>
            <article class="amenity-card">
                <img src="/images/room_service.jpg" alt="Room service del hotel" loading="lazy">
                <p class="amenity-label">Room service disponible</p>
            </article>
            <article class="amenity-card amenity-card--ancha">
                <img src="/images/gimnasio.jpg" alt="Gimnasio del hotel" loading="lazy">
                <p class="amenity-label">Gimnasio abierto las 24 hrs</p>
            </article>
        </div>
    </div>
</section>

<!-- SECCION GASTRONOMIA CONSUMIENDO GET /api/menu -->
<section class="showcase-section position-relative overflow-hidden py-4">
    <div class="showcase-bg" aria-hidden="true">
        <div id="cintaMenu" class="showcase-bg-track"></div>
        <div class="showcase-bg-overlay"></div>
    </div>

    <div class="container position-relative py-3" style="z-index: 2;">
        <div class="text-center mb-4">
            <span class="text-gold fw-bold text-uppercase small tracking-wide">Restaurante La Bamba</span>
            <h2 class="section-title fw-bold text-white mb-2">Especialidades de Nuestro Menú</h2>
        </div>

        <div id="carruselMenuHome" class="carousel slide showcase-carousel" data-bs-touch="true">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="showcase-card d-flex align-items-center justify-content-center" style="min-height: 380px;">
                        <div class="text-center py-5">
                            <div class="spinner-border text-burgundy" role="status"></div>
                            <p class="text-muted mt-3 mb-0">Cargando menú del restaurante...</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="navMenuHome" class="carousel-nav d-none align-items-center justify-content-center gap-3 mt-3">
                <button class="carousel-arrow-btn" type="button" data-bs-target="#carruselMenuHome" data-bs-slide="prev" aria-label="Platillo anterior">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <div id="indMenuHome" class="carousel-indicators position-static m-0"></div>
                <button class="carousel-arrow-btn" type="button" data-bs-target="#carruselMenuHome" data-bs-slide="next" aria-label="Platillo siguiente">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-3">
            <a href="/restaurante" class="btn btn-gold text-dark rounded-pill px-4 py-2 fw-semibold">
                Conoce el restaurante <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<section id="nosotros" class="container my-4 py-3">
    <div class="row align-items-center gy-5 gx-4">
        <div class="col-lg-6">
            <span class="text-gold fw-bold text-uppercase small tracking-wide">Más de 30 años de tradición</span>
            <h2 class="section-title fw-bold text-burgundy mb-3">Nuestra Historia</h2>
            <p class="text-secondary lh-lg mb-4">
                Nacimos hace más de tres décadas con el sueño de crear un oasis de paz y serenidad en el corazón del Bajío. En Celaya, una ciudad con profunda riqueza cultural, abrimos nuestras puertas para ofrecer un refugio donde la frescura del campo te permite pausar el ritmo de la vida.
            </p>
            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="p-3 bg-white rounded-4 shadow-sm h-100">
                        <h3 class="fs-5 fw-bold text-dark"><i class="bi bi-bullseye text-gold me-2"></i>Misión</h3>
                        <p class="small text-muted mb-0">Brindar una hospitalidad cálida, humana y personalizada en cada estancia.</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-white rounded-4 shadow-sm h-100">
                        <h3 class="fs-5 fw-bold text-dark"><i class="bi bi-eye text-gold me-2"></i>Visión</h3>
                        <p class="small text-muted mb-0">Ser el hotel campestre referente en descanso, gastronomía y eventos del Bajío.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="/images/jardin.jpg" alt="Jardines del hotel" class="img-fluid rounded-4 shadow-lg object-fit-cover" style="height: 400px; width: 100%;">
        </div>
    </div>
</section>

<section id="ubicanos" class="container my-4 pb-4">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-lg-5 bg-burgundy text-white p-4 d-flex flex-column justify-content-center">
                <h3 class="fw-bold mb-4">Ubicación y Contacto</h3>

                <div class="d-flex align-items-start mb-4">
                    <i class="bi bi-geo-alt fs-3 text-gold me-3"></i>
                    <div>
                        <strong class="d-block">Dirección:</strong>
                        <span class="opacity-75">Boulevard Adolfo López Mateos #1256, Celaya, Guanajuato.</span>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-4">
                    <i class="bi bi-telephone fs-3 text-gold me-3"></i>
                    <div>
                        <strong class="d-block">Teléfono:</strong>
                        <span class="opacity-75">461 139 1273</span>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-5">
                    <i class="bi bi-clock fs-3 text-gold me-3"></i>
                    <div>
                        <strong class="d-block">Horarios:</strong>
                        <span class="opacity-75">Check-in: 3:00 PM | Check-out: 12:00 PM</span>
                    </div>
                </div>

                <a href="https://maps.google.com/?q=Boulevard+Adolfo+López+Mateos+1256+Celaya" target="_blank" class="btn btn-outline-light rounded-pill align-self-start">
                    <i class="bi bi-box-arrow-up-right me-2"></i>Abrir en Google Maps
                </a>
            </div>
            <div class="col-lg-7">
                <iframe src="https://maps.google.com/maps?q=Boulevard+Adolfo+Lopez+Mateos+1256,+Celaya&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        class="w-100 h-100" style="border:0; min-height: 400px;" allowfullscreen="yes" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

<section class="reviews-section py-5" aria-label="Reseñas de huéspedes">
    <div class="container">
        <div class="text-center mb-4">
            <span class="text-gold fw-bold text-uppercase small tracking-wide">Opiniones</span>
            <h2 class="section-title fw-bold text-burgundy mb-2">Lo que dicen nuestros huéspedes</h2>
            <p class="text-muted mb-0">Experiencias positivas de quienes ya nos visitaron.</p>
        </div>

        <div class="table-responsive bg-white rounded-4 shadow-sm">
            <table class="table align-middle mb-0 reviews-table">
                <thead>
                    <tr>
                        <th scope="col">Huésped</th>
                        <th scope="col">Estancia</th>
                        <th scope="col">Reseña</th>
                        <th scope="col" class="text-center">Calificación</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong class="d-block">María Fernanda R.</strong>
                            <span class="text-muted small">Huésped verificada</span>
                        </td>
                        <td><span class="badge bg-light text-dark border">Suite Master</span></td>
                        <td>“La atención fue excelente y las instalaciones están impecables. El jardín y la alberca son perfectos para descansar.”</td>
                        <td class="text-center">
                            <span class="reviews-stars" aria-label="5 de 5 estrellas">
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                            </span>
                            <span class="d-block small text-muted">5 / 5</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong class="d-block">Jorge Alberto M.</strong>
                            <span class="text-muted small">Huésped verificado</span>
                        </td>
                        <td><span class="badge bg-light text-dark border">Habitación Ejecutiva</span></td>
                        <td>“Un lugar muy tranquilo y limpio. El desayuno del restaurante La Bamba superó nuestras expectativas.”</td>
                        <td class="text-center">
                            <span class="reviews-stars" aria-label="4 de 5 estrellas">
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star" aria-hidden="true"></i>
                            </span>
                            <span class="d-block small text-muted">4 / 5</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong class="d-block">Ana Sofía L.</strong>
                            <span class="text-muted small">Huésped verificada</span>
                        </td>
                        <td><span class="badge bg-light text-dark border">Habitación Presidencial</span></td>
                        <td>“Celebramos nuestro aniversario y el personal hizo que todo fuera especial. Sin duda volveremos.”</td>
                        <td class="text-center">
                            <span class="reviews-stars" aria-label="5 de 5 estrellas">
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                            </span>
                            <span class="d-block small text-muted">5 / 5</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
</main>

<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <img src="/images/hotel logo.png" alt="Logo" height="60" class="mb-3">
                <p class="small opacity-75 pe-lg-4">Más de 30 años de tradición y descanso en Celaya. Un oasis de paz y serenidad en el corazón del Bajío.</p>
            </div>
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold text-gold mb-3">Navegación</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="/habitaciones" class="text-white text-decoration-none opacity-75 hover-gold">Habitaciones</a></li>
                    <li><a href="/restaurante" class="text-white text-decoration-none opacity-75 hover-gold">Restaurante La Bamba</a></li>
                    <li><a href="/restaurante#menu" class="text-white text-decoration-none opacity-75 hover-gold">Menú del Restaurante</a></li>
                    <li><a href="/eventos" class="text-white text-decoration-none opacity-75 hover-gold">Salón de Eventos</a></li>
                    <li><a href="/reservacion" class="text-white text-decoration-none opacity-75 hover-gold">Reservar Estancia</a></li>
                    <li><a href="/aviso-legal" class="text-white text-decoration-none opacity-75 hover-gold">Aviso Legal y Privacidad</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold text-gold mb-3">Administración</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="/login" class="text-white text-decoration-none opacity-75 hover-gold">Iniciar Sesión</a></li>
                    <li><a href="/admin" class="text-white text-decoration-none opacity-75 hover-gold">Panel Administrativo</a></li>
                </ul>
            </div>
        </div>
        <hr class="opacity-25">
        <div class="text-center small opacity-50 mt-3">
            &copy; 2026 Gran Hotel Campestre. Todos los derechos reservados. ·
            <a href="/aviso-legal" class="text-white text-decoration-none hover-gold">Aviso Legal y Privacidad</a>
        </div>
    </div>
</footer>

<a href="https://wa.me/524611391273?text=Hola%2C%20me%20gustaria%20comunicarme%20con%20ustedes%20por%20medio%20de%20Whatsapp" target="_blank" rel="noopener" class="whatsapp-float" aria-label="Contactar por WhatsApp">
    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sinMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const formatearPrecio = (valor) => Number(valor).toLocaleString('es-MX', { minimumFractionDigits: 2 });

    const sumarDia = (fecha) => {
        const [anio, mes, dia] = fecha.split('-').map(Number);
        const siguiente = new Date(Date.UTC(anio, mes - 1, dia + 1));
        return siguiente.toISOString().slice(0, 10);
    };

    const calcularNoches = (entrada, salida) => {
        const [ea, em, ed] = entrada.split('-').map(Number);
        const [sa, sm, sd] = salida.split('-').map(Number);
        const inicio = Date.UTC(ea, em - 1, ed);
        const fin = Date.UTC(sa, sm - 1, sd);
        return Math.round((fin - inicio) / 86400000);
    };

    const formReserva = document.getElementById('formReservaRapida');
    if (formReserva) {
        const selectHab = document.getElementById('reservaHabitacion');
        const entrada = document.getElementById('reservaEntrada');
        const salida = document.getElementById('reservaSalida');
        const resumen = document.getElementById('reservaResumen');

        const actualizarBarra = () => {
            if (entrada.value) {
                salida.min = sumarDia(entrada.value);
                if (!salida.value || salida.value <= entrada.value) {
                    salida.value = salida.min;
                }
            }

            const opcion = selectHab.options[selectHab.selectedIndex];
            const precio = Number(opcion?.dataset?.precio || 0);
            if (!selectHab.value || !precio || !entrada.value || !salida.value) {
                resumen.textContent = 'Selecciona una habitación';
                return;
            }

            const noches = calcularNoches(entrada.value, salida.value);
            if (noches < 1) {
                resumen.textContent = 'La salida debe ser posterior a la entrada';
                return;
            }

            const total = precio * noches;
            resumen.textContent = `${noches} noche${noches === 1 ? '' : 's'} · $${formatearPrecio(total)} MXN`;
        };

        selectHab.addEventListener('change', actualizarBarra);
        entrada.addEventListener('change', actualizarBarra);
        salida.addEventListener('change', actualizarBarra);
        formReserva.addEventListener('submit', (evento) => {
            const noches = calcularNoches(entrada.value, salida.value);
            if (!entrada.value || !salida.value || noches < 1) {
                evento.preventDefault();
                resumen.textContent = 'Revisa las fechas de entrada y salida';
            }
        });

        fetch('/api/habitaciones')
            .then(res => res.json())
            .then(habitaciones => {
                selectHab.innerHTML = '';
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'Selecciona una habitación';
                placeholder.disabled = true;
                placeholder.selected = true;
                selectHab.appendChild(placeholder);

                if (!Array.isArray(habitaciones) || habitaciones.length === 0) {
                    placeholder.textContent = 'No hay habitaciones disponibles';
                    resumen.textContent = 'Sin disponibilidad por el momento';
                    return;
                }

                habitaciones.forEach(h => {
                    const opcion = document.createElement('option');
                    opcion.value = h.nombre;
                    opcion.dataset.precio = h.precio;
                    opcion.textContent = `${h.nombre} — $${formatearPrecio(h.precio)} / noche`;
                    selectHab.appendChild(opcion);
                });
                selectHab.disabled = false;
                actualizarBarra();
            })
            .catch(() => {
                selectHab.innerHTML = '<option value="" selected disabled>No fue posible cargar las habitaciones</option>';
                resumen.textContent = 'Intenta recargar la página';
            });
    }

    const header = document.querySelector('.site-header');
    let ultimoScroll = window.scrollY;

    const manejarHeader = () => {
        const y = window.scrollY;
        if (y <= 80) {
            header.classList.remove('header-compacto');
        } else if (y > ultimoScroll + 4) {
            header.classList.add('header-compacto');
        } else if (y < ultimoScroll - 4) {
            header.classList.remove('header-compacto');
        }
        ultimoScroll = y;
    };
    window.addEventListener('scroll', manejarHeader, { passive: true });

    const prepararIndicadores = (idCarrusel, idIndicadores, cantidad) => {
        document.getElementById(idIndicadores).innerHTML = Array.from({ length: cantidad }, (_, i) => `
            <button type="button" data-bs-target="#${idCarrusel}" data-bs-slide-to="${i}"
                ${i === 0 ? 'class="active" aria-current="true"' : ''} aria-label="Ir al elemento ${i + 1}"></button>
        `).join('');
    };

    const construirCinta = (idCinta, imagenes) => {
        const pista = document.getElementById(idCinta);
        if (!pista) return;
        const fotos = imagenes.length ? imagenes : ['/images/jardin.jpg'];
        const grupo = fotos.map((src) => `
            <div class="showcase-bg-item">
                <img src="${src}" alt="" loading="lazy">
            </div>
        `).join('');
        pista.innerHTML = grupo + grupo + grupo + grupo;
    };

    const activarCarrusel = (idCarrusel, idNav, cantidad, intervalo) => {
        if (cantidad < 2) return;
        document.getElementById(idNav).classList.remove('d-none');
        new bootstrap.Carousel(document.getElementById(idCarrusel), {
            interval: sinMovimiento ? false : intervalo,
            ride: sinMovimiento ? false : 'carousel',
            touch: true,
            wrap: true
        });
    };

    // Consumo GET /api/habitaciones para el carrusel de habitaciones
    fetch('/api/habitaciones')
        .then(res => res.json())
        .then(habitaciones => {
            const inner = document.querySelector('#carruselHabitacionesHome .carousel-inner');
            const listaHab = Array.isArray(habitaciones) ? habitaciones : [];
            construirCinta('cintaHabitaciones', listaHab.map(h => h.imagen || '/images/habitacion1.jpeg'));
            if (!Array.isArray(habitaciones) || habitaciones.length === 0) {
                inner.innerHTML = '<div class="carousel-item active"><div class="alert alert-light text-center m-0 rounded-4">No hay habitaciones registradas por el momento.</div></div>';
                return;
            }
            inner.innerHTML = habitaciones.map((h, i) => `
                <div class="carousel-item ${i === 0 ? 'active' : ''}">
                    <div class="showcase-card">
                        <div class="row g-0">
                            <div class="col-lg-7 showcase-media">
                                <img src="${h.imagen || '/images/habitacion1.jpeg'}" alt="${h.nombre}" ${i === 0 ? '' : 'loading="lazy"'}>
                            </div>
                            <div class="col-lg-5 showcase-body">
                                <span class="text-gold fw-bold text-uppercase small tracking-wide mb-2">Habitación</span>
                                <h3 class="showcase-title fw-bold text-burgundy mb-3">${h.nombre}</h3>
                                <p class="text-muted mb-3">${h.descripcion}</p>
                                <span class="badge bg-light text-dark border align-self-start px-3 py-2 mb-3">
                                    <i class="bi bi-people-fill text-burgundy me-1"></i>${h.capacidad} personas
                                </span>
                                <div>
                                    <span class="text-muted small d-block">Desde</span>
                                    <span class="showcase-price text-dark">$${formatearPrecio(h.precio)}</span>
                                    <span class="text-muted"> / noche</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
            prepararIndicadores('carruselHabitacionesHome', 'indHabitacionesHome', habitaciones.length);
            activarCarrusel('carruselHabitacionesHome', 'navHabitacionesHome', habitaciones.length, 5000);
        })
        .catch(() => {
            document.querySelector('#carruselHabitacionesHome .carousel-inner').innerHTML =
                '<div class="carousel-item active"><div class="alert alert-light text-center m-0 rounded-4">No fue posible cargar las habitaciones.</div></div>';
        });

    // Consumo GET /api/menu para el carrusel del restaurante
    fetch('/api/menu')
        .then(res => res.json())
        .then(platillos => {
            const inner = document.querySelector('#carruselMenuHome .carousel-inner');
            const listaPlatillos = Array.isArray(platillos) ? platillos : [];
            construirCinta('cintaMenu', listaPlatillos.map(p => p.imagen || '/images/comida.jpg'));
            if (!Array.isArray(platillos) || platillos.length === 0) {
                inner.innerHTML = '<div class="carousel-item active"><div class="alert alert-light text-center m-0 rounded-4">No hay platillos registrados.</div></div>';
                return;
            }
            inner.innerHTML = platillos.map((p, i) => `
                <div class="carousel-item ${i === 0 ? 'active' : ''}">
                    <div class="showcase-card">
                        <div class="row g-0">
                            <div class="col-lg-7 showcase-media">
                                <img src="${p.imagen || '/images/comida.jpg'}" alt="${p.nombre}" ${i === 0 ? '' : 'loading="lazy"'}>
                            </div>
                            <div class="col-lg-5 showcase-body">
                                <span class="text-gold fw-bold text-uppercase small tracking-wide mb-2">${p.categoria}</span>
                                <h3 class="showcase-title fw-bold text-burgundy mb-3">${p.nombre}</h3>
                                <p class="text-muted mb-3">${p.descripcion}</p>
                                <div>
                                    <span class="showcase-price text-burgundy">$${formatearPrecio(p.precio)}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
            prepararIndicadores('carruselMenuHome', 'indMenuHome', platillos.length);
            activarCarrusel('carruselMenuHome', 'navMenuHome', platillos.length, 4500);
        })
        .catch(() => {
            document.querySelector('#carruselMenuHome .carousel-inner').innerHTML =
                '<div class="carousel-item active"><div class="alert alert-light text-center m-0 rounded-4">No fue posible cargar el menú.</div></div>';
        });
});
</script>
</body>
</html>
