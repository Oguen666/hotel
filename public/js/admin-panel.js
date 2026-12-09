document.addEventListener('DOMContentLoaded', function () {
    var links = Array.prototype.slice.call(document.querySelectorAll('[data-admin-nav]'));
    var sections = Array.prototype.slice.call(document.querySelectorAll('[data-admin-section]'));

    function setActive(clave) {
        links.forEach(function (link) {
            var activo = link.getAttribute('data-admin-nav') === clave;
            link.classList.toggle('is-active', activo);
            if (activo) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    }

    function closeOffcanvas() {
        var offcanvas = document.getElementById('adminSidebar');
        if (offcanvas && window.bootstrap) {
            var instancia = window.bootstrap.Offcanvas.getInstance(offcanvas);
            if (instancia) {
                instancia.hide();
            }
        }
    }

    var hash = window.location.hash.replace('#', '');
    if (hash) {
        setActive(hash);
    }

    links.forEach(function (link) {
        link.addEventListener('click', function () {
            setActive(link.getAttribute('data-admin-nav'));
            closeOffcanvas();
        });
    });

    if (!sections.length || !('IntersectionObserver' in window)) {
        return;
    }

    var observer = new IntersectionObserver(function (entries) {
        var visible = entries
            .filter(function (entry) {
                return entry.isIntersecting;
            })
            .sort(function (a, b) {
                return b.intersectionRatio - a.intersectionRatio;
            })[0];

        if (visible) {
            setActive(visible.target.id);
        }
    }, {
        rootMargin: '-15% 0px -70% 0px',
        threshold: [0, 0.05, 0.2, 0.5]
    });

    sections.forEach(function (section) {
        observer.observe(section);
    });
});
