<?php
$adminSidebarActive = $adminSidebarActive ?? '';
$adminRoles = $_SESSION['roles'] ?? [];
$adminEsAdministrador = in_array('Administrador', $adminRoles, true);
$adminCorreo = $_SESSION['correo'] ?? '';
$adminNombre = trim($_SESSION['nombre'] ?? '');

if ($adminNombre === '' && $adminCorreo !== '') {
    $adminNombre = explode('@', $adminCorreo)[0];
}

$adminNombre = $adminNombre !== '' ? $adminNombre : 'Usuario';
$adminPartes = preg_split('/\s+/', $adminNombre) ?: [];
$adminPrimeraLetra = static function ($texto) {
    return function_exists('mb_substr') ? mb_substr($texto, 0, 1, 'UTF-8') : substr($texto, 0, 1);
};
$adminIniciales = strtoupper($adminPrimeraLetra($adminPartes[0] ?? 'U') . (isset($adminPartes[1]) ? $adminPrimeraLetra($adminPartes[1]) : ''));
$adminRolEtiquetas = array_map(static function ($rol) {
    return $rol === 'Administrador Restaurante' ? 'Restaurante' : $rol;
}, $adminRoles);

$adminNavLink = static function (string $clave, string $href, string $etiqueta, string $icono) use ($adminSidebarActive): void {
    $activo = $adminSidebarActive === $clave;
    echo '<a class="admin-nav-link' . ($activo ? ' is-active' : '') . '" href="' . htmlspecialchars($href, ENT_QUOTES) . '" data-admin-nav="' . htmlspecialchars($clave, ENT_QUOTES) . '"' . ($activo ? ' aria-current="page"' : '') . '>';
    echo '<i class="fa-solid ' . htmlspecialchars($icono, ENT_QUOTES) . '"></i><span>' . htmlspecialchars($etiqueta) . '</span>';
    echo '</a>';
};

ob_start();
?>
<div class="admin-sidebar-inner">
    <a class="admin-brand" href="<?= $adminEsAdministrador ? '/admin#dashboard' : '/admin/eventos' ?>">
        <img src="/images/hotel logo.png" alt="Logo">
        <span>
            Gran Hotel Campestre
            <small>Panel administrativo</small>
        </span>
    </a>

    <div class="admin-user-card">
        <span class="admin-avatar"><?= htmlspecialchars($adminIniciales) ?></span>
        <div class="admin-user-info">
            <strong><?= htmlspecialchars($adminNombre) ?></strong>
            <span><?= htmlspecialchars($adminCorreo) ?></span>
            <?php if (!empty($adminRolEtiquetas)): ?>
                <div class="admin-user-roles">
                    <?php foreach ($adminRolEtiquetas as $rol): ?>
                        <span class="admin-role-badge"><?= htmlspecialchars($rol) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <nav class="admin-nav" aria-label="Navegación del panel">
        <?php if ($adminEsAdministrador): ?>
            <?= $adminNavLink('dashboard', '/admin#dashboard', 'Inicio', 'fa-gauge-high') ?>

            <p class="admin-nav-label">Hotel</p>
            <?= $adminNavLink('reservaciones-hotel', '/admin#reservaciones-hotel', 'Reservaciones', 'fa-hotel') ?>
            <?= $adminNavLink('eventos', '/admin#eventos', 'Eventos', 'fa-calendar-days') ?>
            <?= $adminNavLink('solicitudes', '/admin/eventos', 'Solicitudes de eventos', 'fa-clock-rotate-left') ?>
            <?= $adminNavLink('habitaciones', '/admin#habitaciones', 'Habitaciones', 'fa-bed') ?>
            <?= $adminNavLink('usuarios', '/admin#usuarios', 'Usuarios', 'fa-users') ?>
            <?= $adminNavLink('roles', '/admin#roles', 'Roles', 'fa-user-shield') ?>
            <?= $adminNavLink('permisos', '/admin#permisos', 'Permisos', 'fa-key') ?>

            <div class="admin-nav-divider"><span>Restaurante</span></div>
            <?= $adminNavLink('reservaciones-restaurante', '/admin#reservaciones-restaurante', 'Reservaciones', 'fa-utensils') ?>
            <?= $adminNavLink('menu', '/admin#menu', 'Menú', 'fa-book-open') ?>
        <?php else: ?>
            <p class="admin-nav-label">Eventos</p>
            <?= $adminNavLink('solicitudes', '/admin/eventos', 'Solicitudes de eventos', 'fa-clock-rotate-left') ?>
        <?php endif; ?>

        <div class="admin-nav-footer">
            <?= $adminNavLink('sitio', '/', 'Ver sitio público', 'fa-arrow-up-right-from-square') ?>
            <?= $adminNavLink('salir', '/logout', 'Cerrar sesión', 'fa-right-from-bracket') ?>
        </div>
    </nav>
</div>
<?php $adminSidebarMarkup = ob_get_clean(); ?>

<div class="admin-mobile-bar d-lg-none">
    <button class="btn btn-sm btn-outline-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
        <i class="fa-solid fa-bars"></i>
    </button>
    <span class="admin-mobile-title">Panel administrativo</span>
    <span class="admin-mobile-hotel ms-auto">Gran Hotel Campestre</span>
</div>

<aside class="admin-sidebar-desktop d-none d-lg-block">
    <?= $adminSidebarMarkup ?>
</aside>

<div class="offcanvas offcanvas-start admin-sidebar-offcanvas d-lg-none" tabindex="-1" id="adminSidebar" aria-label="Navegación del panel">
    <div class="offcanvas-body p-0">
        <button class="admin-offcanvas-close" type="button" data-bs-dismiss="offcanvas" aria-label="Cerrar menú">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <?= $adminSidebarMarkup ?>
    </div>
</div>
