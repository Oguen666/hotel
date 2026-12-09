<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <style>
        body.eventos-page {
            background: #faf9f6;
            color: #2f2925;
        }
        .eventos-page .main-nav {
            background: rgba(20, 19, 18, 0.66);
            backdrop-filter: blur(12px) saturate(1.1);
            -webkit-backdrop-filter: blur(12px) saturate(1.1);
        }
        .eventos-page .main-nav .nav-link {
            color: rgba(255, 255, 255, 0.82);
        }
        .eventos-page .main-nav .nav-link:hover {
            color: var(--gold) !important;
        }
        .eventos-hero {
            position: relative;
            padding-top: 74px;
            background: #faf9f6;
            overflow: hidden;
        }
        .eventos-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(360px, 0.85fr);
            min-height: calc(100vh - 74px);
        }
        .eventos-stage {
            position: relative;
            min-height: 680px;
            overflow: hidden;
            isolation: isolate;
        }
        .eventos-stage::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 3;
            pointer-events: none;
            background:
                linear-gradient(90deg, rgba(15, 13, 12, 0.22) 0%, rgba(15, 13, 12, 0) 35%, rgba(15, 13, 12, 0.58) 76%, rgba(15, 13, 12, 0.98) 100%),
                linear-gradient(0deg, rgba(15, 13, 12, 0.78) 0%, rgba(15, 13, 12, 0) 38%);
        }
        .evento-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1.6s ease;
            z-index: 1;
        }
        .evento-slide.is-active {
            opacity: 1;
            z-index: 2;
        }
        .evento-slide img {
            width: 112%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.08) translateX(-4%);
            filter: saturate(0.92) contrast(1.03);
        }
        .evento-slide.is-active img {
            animation: eventoPan 9s linear both;
        }
        @keyframes eventoPan {
            from { transform: scale(1.08) translateX(-4%); }
            to { transform: scale(1.08) translateX(4%); }
        }
        .stage-caption {
            position: absolute;
            left: clamp(1.25rem, 5vw, 4.5rem);
            bottom: clamp(1.5rem, 5vw, 4rem);
            z-index: 5;
            max-width: 540px;
            color: #fff;
        }
        .stage-caption span {
            display: inline-block;
            margin-bottom: 0.8rem;
            color: var(--gold);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }
        .stage-caption h2 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 4rem);
            line-height: 1.02;
            font-weight: 800;
            text-shadow: 0 8px 32px rgba(0, 0, 0, 0.55);
        }
        .stage-caption p {
            max-width: 420px;
            margin: 1rem 0 0;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.65;
        }
        .stage-glow {
            position: absolute;
            z-index: 4;
            top: 12%;
            right: -16%;
            width: 52%;
            height: 78%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(22, 0, 2, 0.42) 0%, rgba(155, 27, 34, 0.08) 45%, rgba(15, 13, 12, 0) 72%);
            filter: blur(18px);
            pointer-events: none;
        }
        .eventos-hero-copy {
            position: relative;
            z-index: 6;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(2rem, 4vw, 4.5rem) clamp(1.5rem, 3.2vw, 3.5rem);
            background: #fff;
            border-left: 1px solid #eee8dd;
        }
        .hero-eyebrow {
            color: var(--burgundy);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.26em;
            text-transform: uppercase;
        }
        .eventos-hero-copy h1 {
            margin: 0.9rem 0 1.1rem;
            color: #241f1b;
            font-size: clamp(2rem, 3vw, 3.15rem);
            line-height: 1.05;
            font-weight: 800;
        }
        .eventos-hero-copy > p {
            margin: 0 0 1.6rem;
            color: #6f665f;
            line-height: 1.75;
            max-width: 440px;
        }
        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 2.2rem;
        }
        .hero-actions .btn {
            border-radius: 999px;
            padding: 0.8rem 1.35rem;
            font-weight: 700;
            font-size: 0.86rem;
        }
        .hero-actions .btn-outline-dark {
            border-color: rgba(43, 37, 33, 0.28);
            color: #3b332e;
        }
        .hero-actions .btn-outline-dark:hover {
            background: #2b2521;
            border-color: #2b2521;
            color: #fff;
        }
        .evento-cards {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            grid-template-rows: 150px 150px;
            gap: 0.85rem;
        }
        .evento-card {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            background: #211b18;
            box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.28);
        }
        .evento-card--a {
            grid-row: span 2;
        }
        .evento-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.35s ease, transform 0.6s ease;
            opacity: 1;
        }
        .evento-card:hover img {
            transform: scale(1.05);
        }
        .evento-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(12, 10, 9, 0.9) 0%, rgba(12, 10, 9, 0.08) 65%);
            pointer-events: none;
        }
        .evento-card-body {
            position: absolute;
            z-index: 2;
            left: 1rem;
            right: 1rem;
            bottom: 0.9rem;
            color: #fff;
            transition: opacity 0.35s ease;
        }
        .evento-card-tag {
            display: block;
            color: var(--gold);
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }
        .evento-card-body h3 {
            margin: 0;
            font-size: 1rem;
            line-height: 1.2;
            font-weight: 700;
        }
        .evento-card.is-changing img,
        .evento-card.is-changing .evento-card-body {
            opacity: 0.15;
        }
        .eventos-reglamento {
            position: relative;
            padding: clamp(3.5rem, 7vw, 6.5rem) 0;
            background: #faf9f6;
        }
        .section-eyebrow {
            color: var(--burgundy);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }
        .eventos-reglamento h2,
        .eventos-contacto h2 {
            margin: 0.65rem 0 0.8rem;
            color: #241f1b;
            font-size: clamp(2rem, 3.4vw, 3.2rem);
            line-height: 1.08;
            font-weight: 800;
        }
        .eventos-reglamento .lead,
        .eventos-contacto .lead {
            max-width: 690px;
            color: #6f665f;
            line-height: 1.75;
        }
        .schedule-card {
            height: 100%;
            padding: 1.35rem;
            border-radius: 1rem;
            background: #fff;
            border: 1px solid #eee8dd;
            box-shadow: 0 0.8rem 2rem rgba(36, 31, 27, 0.06);
        }
        .schedule-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            margin-bottom: 0.85rem;
            border-radius: 50%;
            color: var(--burgundy);
            background: rgba(155, 27, 34, 0.08);
        }
        .schedule-card small {
            display: block;
            color: #9a8f84;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }
        .schedule-card strong {
            display: block;
            margin: 0.2rem 0 0.35rem;
            color: #2b2521;
            font-size: 1.15rem;
        }
        .schedule-card p {
            margin: 0;
            color: #746a62;
            font-size: 0.9rem;
            line-height: 1.6;
        }
        .rules-panel {
            margin-top: 1.2rem;
            padding: clamp(1.35rem, 3vw, 2rem);
            border-radius: 1.2rem;
            background: #fff;
            border: 1px solid #eee8dd;
            box-shadow: 0 0.8rem 2rem rgba(36, 31, 27, 0.06);
        }
        .rules-panel h3 {
            margin: 0 0 1.1rem;
            color: #2b2521;
            font-size: 1.1rem;
            font-weight: 800;
        }
        .rules-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem 1.5rem;
        }
        .rule-item {
            display: flex;
            gap: 0.75rem;
            color: #6f665f;
            font-size: 0.9rem;
            line-height: 1.55;
        }
        .rule-item i {
            flex: 0 0 auto;
            width: 1.35rem;
            margin-top: 0.18rem;
            color: var(--gold);
        }
        .rule-item strong {
            color: #3b332e;
        }
        .eventos-contacto {
            position: relative;
            padding: clamp(3.5rem, 7vw, 6rem) 0;
            background: #f5f2ec;
        }
        .eventos-contacto h2 {
            color: #241f1b;
        }
        .eventos-contacto .lead {
            color: #6f665f;
        }
        .contact-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 1.6rem;
            border-radius: 1.1rem;
            background: #fff;
            border: 1px solid #eee8dd;
            box-shadow: 0 1rem 2.4rem rgba(36, 31, 27, 0.07);
            color: #6f665f;
        }
        .contact-card h3 {
            margin: 0.95rem 0 0.55rem;
            color: #2b2521;
            font-size: 1.2rem;
            font-weight: 800;
        }
        .contact-card p {
            flex: 1 1 auto;
            margin: 0 0 1.25rem;
            font-size: 0.9rem;
            line-height: 1.65;
            color: #746a62;
        }
        .contact-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            color: var(--burgundy);
            background: rgba(155, 27, 34, 0.08);
            border: 1px solid rgba(155, 27, 34, 0.16);
            font-size: 1.1rem;
        }
        .contact-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            width: 100%;
            min-height: 48px;
            margin-top: auto;
            padding: 0.75rem 1rem;
            border-radius: 0.7rem;
            color: #fff;
            font-size: 0.86rem;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .contact-link:hover {
            color: #fff;
            transform: translateY(-1px);
        }
        .contact-link.whatsapp {
            background: #1f9d55;
        }
        .contact-link.whatsapp:hover {
            background: #188144;
        }
        .contact-link.facebook {
            background: #1877f2;
        }
        .contact-link.facebook:hover {
            background: #125fc6;
        }
        .eventos-footer {
            padding: 2rem 0;
            background: #fff;
            border-top: 1px solid #eee8dd;
            color: #7a7068;
            font-size: 0.84rem;
        }
        .eventos-footer a {
            color: #5d544d;
            text-decoration: none;
        }
        .eventos-footer a:hover {
            color: var(--burgundy);
        }
        @media (max-width: 1199.98px) {
            .eventos-hero-grid {
                grid-template-columns: minmax(0, 1.25fr) minmax(340px, 0.85fr);
            }
            .eventos-stage {
                min-height: 620px;
            }
            .evento-cards {
                grid-template-rows: 132px 132px;
            }
        }
        @media (max-width: 991.98px) {
            .eventos-hero {
                padding-top: 68px;
            }
            .eventos-hero-grid {
                grid-template-columns: 1fr;
                min-height: 0;
            }
            .eventos-stage {
                min-height: 460px;
            }
            .eventos-hero-copy {
                padding: 2.5rem 1.5rem 3rem;
                border-left: 0;
                border-top: 1px solid rgba(255, 255, 255, 0.08);
            }
            .evento-cards {
                grid-template-columns: 1.1fr 0.9fr;
                grid-template-rows: 160px 160px;
            }
        }
        @media (max-width: 575.98px) {
            .eventos-stage {
                min-height: 380px;
            }
            .stage-caption {
                left: 1.2rem;
                right: 1.2rem;
                bottom: 1.3rem;
            }
            .stage-caption h2 {
                font-size: 2rem;
            }
            .stage-caption p {
                font-size: 0.88rem;
            }
            .evento-cards {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: 138px 138px;
            }
            .evento-card--a {
                grid-row: span 2;
            }
            .rules-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .evento-slide,
            .evento-card img,
            .evento-card-body {
                transition: none;
            }
            .evento-slide.is-active img {
                animation: none;
                transform: scale(1.04);
            }
        }
    </style>
</head>
<body class="eventos-page">

    <header class="site-header fixed-top w-100">
        <nav class="navbar navbar-expand-lg navbar-dark main-nav px-3 px-lg-4 py-2">
            <div class="container-fluid p-0">
                <a class="navbar-brand text-white d-flex align-items-center" href="/">
                    <img src="/images/hotel logo.png" alt="Logo" height="40" class="me-2">
                    <span class="fw-bold brand-text text-gold">GRAN HOTEL CAMPESTRE</span>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuEventos" aria-controls="menuEventos" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menuEventos">
                    <ul class="navbar-nav ms-auto gap-lg-3 align-items-lg-center mt-3 mt-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#reglamento">Reglamento</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                        <li class="nav-item ms-lg-2"><a class="btn btn-gold text-dark fw-bold px-4 py-2 rounded-pill" href="/">Volver al inicio</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="eventos-hero">
            <div class="eventos-hero-grid">
                <div class="eventos-stage" aria-label="Galería de eventos del hotel">
                    <div class="evento-slide is-active">
                        <img src="/images/eventos/evento_gente.jpg" alt="Celebración en el jardín del hotel">
                    </div>
                    <div class="evento-slide">
                        <img src="/images/eventos/conferencia_ejemplo.jpg" alt="Conferencia en el salón de eventos" loading="lazy">
                    </div>
                    <div class="evento-slide">
                        <img src="/images/eventos/evento_alberca_noche.jpg" alt="Evento nocturno junto a la alberca" loading="lazy">
                    </div>
                    <div class="evento-slide">
                        <img src="/images/eventos/evento_restaurante.jpg" alt="Evento en el restaurante del hotel" loading="lazy">
                    </div>
                    <div class="evento-slide">
                        <img src="/images/eventos/fiesta_infantil.jpg" alt="Fiesta infantil en el hotel" loading="lazy">
                    </div>
                    <div class="evento-slide">
                        <img src="/images/eventos/evento_ejemplo2.jpg" alt="Montaje de evento en el salón" loading="lazy">
                    </div>
                    <div class="stage-glow"></div>
                    <div class="stage-caption">
                        <span>Salón y jardines</span>
                        <h2>Espacios para celebrar y compartir ideas</h2>
                        <p>Un entorno campestre, atención cercana y salas flexibles para bodas, presentaciones, conferencias y reuniones de equipo.</p>
                    </div>
                </div>

                <div class="eventos-hero-copy">
                    <span class="hero-eyebrow">Eventos en Gran Hotel Campestre</span>
                    <h1>Momentos y proyectos que merecen un lugar especial</h1>
                    <p>Bodas, XV años y reuniones familiares conviven con conferencias, presentaciones y jornadas de trabajo en un espacio tranquilo, elegante y rodeado de naturaleza.</p>
                    <div class="hero-actions">
                        <a href="#contacto" class="btn btn-gold text-dark">Medios de contacto</a>
                        <a href="#reglamento" class="btn btn-outline-dark">Conocer el reglamento</a>
                    </div>

                    <div class="evento-cards">
                        <article class="evento-card evento-card--a">
                            <img src="/images/eventos/evento_gente.jpg" alt="Boda en el hotel" loading="lazy">
                            <div class="evento-card-body">
                                <span class="evento-card-tag">Bodas</span>
                                <h3>Un inicio para recordar</h3>
                            </div>
                        </article>
                        <article class="evento-card evento-card--b">
                            <img src="/images/eventos/conferencia_ejemplo.jpg" alt="Evento empresarial" loading="lazy">
                            <div class="evento-card-body">
                                <span class="evento-card-tag">Empresarial</span>
                                <h3>Reuniones que fluyen</h3>
                            </div>
                        </article>
                        <article class="evento-card evento-card--c">
                            <img src="/images/eventos/evento_alberca_noche.jpg" alt="Recepción junto a la alberca" loading="lazy">
                            <div class="evento-card-body">
                                <span class="evento-card-tag">Recepciones</span>
                                <h3>Noches junto a la alberca</h3>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="eventos-reglamento" id="reglamento">
            <div class="container">
                <div class="row align-items-end g-4 mb-4 mb-lg-5">
                    <div class="col-lg-7">
                        <span class="section-eyebrow">Todo listo para tu evento</span>
                        <h2>Reglamento y horarios</h2>
                        <p class="lead mb-0">Preparamos cada espacio para que tu celebración, reunión o presentación se disfrute con tranquilidad. Estos son los tiempos y las indicaciones generales que nos ayudan a cuidar cada detalle.</p>
                    </div>
                    <div class="col-lg-5">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                            <span class="badge rounded-pill text-bg-light border px-3 py-2">Salón para 80 personas</span>
                            <span class="badge rounded-pill text-bg-light border px-3 py-2">Jardín para 150 personas</span>
                            <span class="badge rounded-pill text-bg-light border px-3 py-2">Estacionamiento disponible</span>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="schedule-card">
                            <span class="schedule-icon"><i class="fa-solid fa-truck-ramp-box"></i></span>
                            <small>Montaje</small>
                            <strong>8:00 a.m. a 1:00 p.m.</strong>
                            <p>El acceso para proveedores se coordina con anticipación según el paquete contratado.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="schedule-card">
                            <span class="schedule-icon"><i class="fa-solid fa-champagne-glasses"></i></span>
                            <small>Recepción</small>
                            <strong>A partir de 2:00 p.m.</strong>
                            <p>El salón se entrega listo para recibir a tus invitados, ya sea una celebración o una sesión de trabajo.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="schedule-card">
                            <span class="schedule-icon"><i class="fa-solid fa-music"></i></span>
                            <small>Evento y cierre</small>
                            <strong>3:00 p.m. a 11:00 p.m.</strong>
                            <p>El programa, la música y el servicio de alimentos concluyen a las 10:30 p.m. para respetar el descanso del hotel.</p>
                        </div>
                    </div>
                </div>

                <div class="rules-panel">
                    <h3>Indicaciones generales</h3>
                    <div class="rules-grid">
                        <div class="rule-item"><i class="fa-solid fa-users"></i><span><strong>Aforo:</strong> el número de invitados debe respetar la capacidad del espacio elegido y confirmarse antes del evento.</span></div>
                        <div class="rule-item"><i class="fa-solid fa-volume-high"></i><span><strong>Audio:</strong> el volumen se mantiene en niveles moderados; el equipo de sonido debe ser operado por personal responsable.</span></div>
                        <div class="rule-item"><i class="fa-solid fa-wand-magic-sparkles"></i><span><strong>Decoración:</strong> se permite sin dañar muros, jardines ni mobiliario. No se permite confeti metálico ni pirotecnia.</span></div>
                        <div class="rule-item"><i class="fa-solid fa-utensils"></i><span><strong>Alimentos:</strong> el menú y las bebidas se contratan con el hotel. Solo se permite pastel o postre especial con autorización previa.</span></div>
                        <div class="rule-item"><i class="fa-solid fa-person-swimming"></i><span><strong>Alberca:</strong> su uso es responsable y con supervisión. Menores de edad deben estar acompañados por un adulto.</span></div>
                        <div class="rule-item"><i class="fa-solid fa-car"></i><span><strong>Estacionamiento:</strong> sujeto a disponibilidad. El hotel no se hace responsable por objetos dejados en los vehículos.</span></div>
                        <div class="rule-item"><i class="fa-solid fa-calendar-xmark"></i><span><strong>Cancelaciones:</strong> con 15 días de anticipación se reembolsa el 50% del anticipo; con menos de 7 días no hay reembolso.</span></div>
                        <div class="rule-item"><i class="fa-solid fa-shield-heart"></i><span><strong>Cuidado del espacio:</strong> cualquier daño a instalaciones, mobiliario o jardines será cubierto por el organizador del evento.</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="eventos-contacto" id="contacto">
            <div class="container">
                <div class="row align-items-end g-4 mb-4 mb-lg-5">
                    <div class="col-lg-8">
                        <span class="section-eyebrow text-burgundy">Hablemos de tu evento</span>
                        <h2>Estamos para ayudarte</h2>
                        <p class="lead mb-0">Cuéntanos qué tienes en mente. Con gusto revisamos disponibilidad, opciones de montaje y todo lo necesario para tu celebración o reunión.</p>
                    </div>
                    
                </div>

                <div class="row g-3">
                    <div class="col-lg-5">
                        <div class="contact-card">
                            <span class="contact-icon"><i class="fa-solid fa-envelope-open-text"></i></span>
                            <h3>Mándanos un correo</h3>
                            <p>Puedes comunicarte con nosotros a través de nuestro correo electrónico oficial b23070161@itcelaya.edu.mx.</p>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="contact-card">
                            <span class="contact-icon"><i class="fa-brands fa-whatsapp"></i></span>
                            <h3>WhatsApp</h3>
                            <p>Puedes iniciar una conversación directa con nosotros a través de WhatsApp.</p>
                            <a href="https://wa.me/524611391273?text=Hola%2C%20me%20gustaria%20comunicarme%20con%20ustedes%20por%20medio%20de%20Whatsapp" target="_blank" rel="noopener" class="contact-link whatsapp">
                                <i class="fa-brands fa-whatsapp"></i> Abrir WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="contact-card">
                            <span class="contact-icon"><i class="fa-brands fa-facebook-f"></i></span>
                            <h3>Facebook</h3>
                            <p>Conoce nuestros eventos recientes, montajes y promociones especiales en nuestra página oficial.</p>
                            <a href="https://www.facebook.com/granhotelcampestredecelaya" target="_blank" rel="noopener" class="contact-link facebook">
                                <i class="fa-brands fa-facebook-f"></i> Visitar Facebook
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="eventos-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <img src="/images/hotel logo.png" alt="Logo" height="30">
                <span>Gran Hotel Campestre · Celaya</span>
            </div>
            <div class="d-flex gap-3">
                <a href="/">Inicio</a>
                <a href="/aviso-legal">Aviso legal</a>
                <a href="/eventos#contacto">Contacto</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reducirMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const slides = Array.from(document.querySelectorAll('.evento-slide'));
            let slideActual = 0;

            if (!reducirMovimiento && slides.length > 1) {
                setInterval(() => {
                    slides[slideActual].classList.remove('is-active');
                    slideActual = (slideActual + 1) % slides.length;
                    slides[slideActual].classList.add('is-active');
                }, 9000);
            }

            const tarjetas = [
                {
                    elemento: document.querySelector('.evento-card--a'),
                    datos: [
                        { imagen: '/images/eventos/evento_gente.jpg', etiqueta: 'Bodas', titulo: 'Un inicio para recordar' },
                        { imagen: '/images/eventos/fiesta_infantil.jpg', etiqueta: 'XV años', titulo: 'Una noche para soñar' },
                        { imagen: '/images/evento_jardin.jpg', etiqueta: 'Celebraciones', titulo: 'Jardín y aire libre' }
                    ]
                },
                {
                    elemento: document.querySelector('.evento-card--b'),
                    datos: [
                        { imagen: '/images/eventos/conferencia_ejemplo.jpg', etiqueta: 'Empresarial', titulo: 'Reuniones que fluyen' },
                        { imagen: '/images/reuniones.jpg', etiqueta: 'Conferencias', titulo: 'Ideas que se comparten' },
                        { imagen: '/images/conferencia.jpg', etiqueta: 'Equipos', titulo: 'Encuentros productivos' }
                    ]
                },
                {
                    elemento: document.querySelector('.evento-card--c'),
                    datos: [
                        { imagen: '/images/eventos/evento_alberca_noche.jpg', etiqueta: 'Recepciones', titulo: 'Noches junto a la alberca' },
                        { imagen: '/images/evento_piscina.jpg', etiqueta: 'Cócteles', titulo: 'Atardeceres inolvidables' },
                        { imagen: '/images/piscina.jpg', etiqueta: 'Alberca', titulo: 'Un escenario diferente' }
                    ]
                }
            ];

            const rotarTarjeta = (tarjeta, indice) => {
                if (!tarjeta.elemento) return;
                const imagen = tarjeta.elemento.querySelector('img');
                const etiqueta = tarjeta.elemento.querySelector('.evento-card-tag');
                const titulo = tarjeta.elemento.querySelector('h3');
                const siguiente = tarjeta.datos[indice % tarjeta.datos.length];

                tarjeta.elemento.classList.add('is-changing');
                window.setTimeout(() => {
                    imagen.src = siguiente.imagen;
                    imagen.alt = siguiente.titulo;
                    etiqueta.textContent = siguiente.etiqueta;
                    titulo.textContent = siguiente.titulo;
                    tarjeta.elemento.classList.remove('is-changing');
                }, 320);
            };

            if (!reducirMovimiento) {
                tarjetas.forEach((tarjeta, posicion) => {
                    let indice = 0;
                    window.setInterval(() => {
                        indice += 1;
                        rotarTarjeta(tarjeta, indice);
                    }, 5200 + (posicion * 900));
                });
            }
        });
    </script>
</body>
</html>
