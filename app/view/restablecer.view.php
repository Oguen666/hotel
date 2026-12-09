<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body class="bg-marble d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-dark px-4 py-2">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="/images/hotel logo.png" alt="Logo" height="40" class="me-2">
                <span class="fw-bold text-gold">GRAN HOTEL CAMPESTRE</span>
            </a>
            <a href="/login" class="btn btn-outline-light btn-sm">Volver al login</a>
        </div>
    </nav>

    <main class="container my-auto py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-burgundy text-white text-center py-3">
                        <h4 class="mb-0 text-gold fw-bold">Restablecer Contraseña</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($alerta)): ?>
                            <div class="alert alert-<?= htmlspecialchars($alerta['tipo']) ?>">
                                <?= htmlspecialchars($alerta['mensaje']) ?>
                            </div>
                        <?php endif; ?>

                        <form action="/restablecer?correo=<?= urlencode($correo ?? '') ?>&token=<?= urlencode($token ?? '') ?>" method="POST">
                            <input type="hidden" name="correo" value="<?= htmlspecialchars($correo ?? '') ?>">
                            <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
                            <div class="mb-3">
                                <label for="contrasena" class="form-label fw-semibold">Nueva contraseña</label>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" autocomplete="new-password" required>
                            </div>
                            <div class="mb-4">
                                <label for="confirmar_contrasena" class="form-label fw-semibold">Confirmar contraseña</label>
                                <input type="password" class="form-control" id="confirmar_contrasena" name="confirmar_contrasena" autocomplete="new-password" required>
                            </div>
                            <button type="submit" class="btn bg-burgundy text-white fw-bold w-100 py-2">Confirmar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const formulario = document.querySelector('form');
        const confirmar = document.getElementById('confirmar_contrasena');
        formulario.addEventListener('submit', function (e) {
            if (document.getElementById('contrasena').value !== confirmar.value) {
                e.preventDefault();
                confirmar.setCustomValidity('Las contraseñas no coinciden.');
                confirmar.reportValidity();
            }
        });
        confirmar.addEventListener('input', function () {
            confirmar.setCustomValidity('');
        });
    </script>

</body>
</html>
