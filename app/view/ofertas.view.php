<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ofertas | Gran Hotel Campestre</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/images/css/styles2.css">
</head>
<body class="has-navbar-fixed-top">

    <header class="is-fixed-top">
        <div class="has-background-dark has-text-white px-4 py-2 is-size-7 is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap">
            <span class="has-text-weight-bold is-hidden-mobile">Gran Hotel Campestre Celaya</span>
            <div class="is-flex is-align-items-center is-justify-content-center top-bar-mobile-wrap ml-auto-tablet top-bar-contact">
                <a href="https://wa.me/524611391273?text=Hola%2C%20me%20gustaria%20comunicarme%20con%20ustedes%20por%20medio%20de%20Whatsapp" target="_blank" rel="noopener" class="has-text-white is-flex is-align-items-center hover-gold">
                    <i class="fa-brands fa-whatsapp is-size-5 mr-1"></i> 
                    <span class="is-hidden-mobile">WhatsApp</span>
                </a>
                <span class="is-flex is-align-items-center pl-4 phone-divider">
                    <i class="fa-solid fa-phone mr-2"></i> +52 (461) 139 1273
                </span>
            </div>
        </div>

        <nav class="navbar has-shadow is-white py-2 px-3" role="navigation" aria-label="main navigation">
            <div class="navbar-brand is-align-items-center w-100-mobile is-justify-content-space-between">
                <a class="navbar-item" href="index.html">
                    <img src="public/images/hotel logo.png" alt="Logo" class="mr-2 logo-nav">
                    <span class="has-text-weight-bold has-text-grey-dark is-size-6 is-hidden-mobile">GRAN HOTEL CAMPESTRE</span>
                </a>
                <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="menuBulma">
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                </a>
            </div>

            <div id="menuBulma" class="navbar-menu">
                <div class="navbar-end is-align-items-center has-text-centered">
                    <a href="index.html" class="navbar-item has-text-weight-bold has-text-grey">INICIO</a>
                    <a href="restaurante.html" class="navbar-item has-text-weight-bold has-text-grey">RESTAURANTE</a>
                    <div class="navbar-item w-100-mobile">
                        <a href="reservacion.html" class="button btn-brand-red has-text-weight-bold px-5 is-fullwidth-mobile">
                            RESERVAR
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="section mt-5">
        <div class="container">
            <h1 class="title is-2 has-text-grey-dark mb-6">Ofertas Especiales</h1>

            <article class="box mb-5">
                <div class="columns is-vcentered">
                    <div class="column is-4">
                        <figure class="image is-4by3">
                            <img src="public/images/desayuno.jpg" alt="piscina incluida">
                        </figure>
                    </div>
                    <div class="column is-8">
                        <h2 class="title is-4 mb-2">Escapada de Fin de Semana</h2>
                        <p class="subtitle is-6 has-text-grey mb-4">Reserva 2 noches de viernes a domingo y obtén el desayuno buffet incluido para 2 personas en La Bamba Restaurante.</p>
                        <div class="buttons">
                            <a href="#" class="button is-dark is-outlined">Más información</a>
                            <a href="#" class="button btn-brand-red">Reservar con oferta</a>
                        </div>
                    </div>
                </div>
            </article>

            
            <article class="box mb-5">
                <div class="columns is-vcentered">
                    <div class="column is-4">
                        <figure class="image is-4by3">
                            <img src="public/images/piscina.jpg" alt="desayuno incluido">
                        </figure>
                    </div>
                    <div class="column is-8">
                        <h2 class="title is-4 mb-2">Reserva Anticipada</h2>
                        <p class="subtitle is-6 has-text-grey mb-4">Obtén un 15% de descuento al reservar tu estadía con al menos 30 días de anticipación. Válido en todas nuestras habitaciones.</p>
                        <div class="buttons">
                            <a href="#" class="button is-dark is-outlined">Más información</a>
                            <a href="#" class="button btn-brand-red">Reservar con oferta</a>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </main>

    <footer class="footer has-background-dark has-text-white-ter pt-6 pb-4">
        <div class="container">
            <div class="columns is-multiline mb-5">
                <div class="column is-4">
                    <img src="public/images/hotel logo.png" alt="Logo" class="mb-3 logo-nav">
                    <p class="is-size-7 mb-3 opacity-75">Más de 30 años de tradición y descanso en Celaya. Un oasis de paz y serenidad en el corazón del Bajío.</p>
                    <div class="is-flex gap-1">
                        <a href="#" class="social-icon"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="column is-2 is-half-mobile">
                    <h5 class="has-text-weight-bold text-gold mb-3">Hotel</h5>
                    <ul class="is-size-7 is-flex is-flex-direction-column gap-05">
                        <li><a href="habitaciones.html" class="footer-link">Habitaciones</a></li>
                        <li><a href="restaurante.html" class="footer-link">Restaurante</a></li>
                        <li><a href="#" class="footer-link">Reuniones y eventos</a></li>
                        <li><a href="galeria.html" class="footer-link">Galería</a></li>
                    </ul>
                </div>
                
                <div class="column is-3 is-half-mobile">
                    <h5 class="has-text-weight-bold text-gold mb-3">Soporte</h5>
                    <ul class="is-size-7 is-flex is-flex-direction-column gap-05">
                        <li><a href="reservacion.html" class="footer-link">Reservaciones</a></li>
                        <li><a href="#" class="footer-link">Comuníquese con nosotros</a></li>
                        <li><a href="ofertas.html" class="footer-link">Descuentos especiales</a></li>
                        <li><a href="#" class="footer-link">Noticias</a></li>
                    </ul>
                </div>
                
                <div class="column is-3">
                    <h5 class="has-text-weight-bold text-gold mb-3">Legal</h5>
                    <ul class="is-size-7 is-flex is-flex-direction-column gap-05">
                        <li><a href="#" class="footer-link">Aviso legal</a></li>
                        <li><a href="#" class="footer-link">Aviso de privacidad</a></li>
                    </ul>
                </div>
            </div>
            
            <hr class="divider-footer">
            
            <div class="has-text-centered is-size-7 mt-4 opacity-50">
                &copy; 2026 Gran Hotel Campestre. Todos los derechos reservados.
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const $navbarBurgers = Array.prototype.slice.call(document.querySelectorAll('.navbar-burger'), 0);
            $navbarBurgers.forEach( el => {
                el.addEventListener('click', () => {
                    const target = el.dataset.target;
                    const $target = document.getElementById(target);
                    el.classList.toggle('is-active');
                    $target.classList.toggle('is-active');
                });
            });
        });
    </script>
</body>
</html>