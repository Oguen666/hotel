<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Habitación | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body class="bg-marble">

    <header class="site-header fixed-top w-100">
      <nav class="navbar navbar-expand-lg navbar-dark main-nav px-3 px-lg-4 py-2">
        <div class="container-fluid p-0">
          <a class="navbar-brand text-white d-flex align-items-center" href="/">
            <img src="/images/hotel logo.png" alt="Logo" height="40" class="me-2">
            <span class="fw-bold brand-text text-gold">GRAN HOTEL CAMPESTRE</span>
          </a>
          <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto gap-lg-3 align-items-center">
              <li class="nav-item"><a class="nav-link text-white fw-semibold" href="/habitaciones">HABITACIONES</a></li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <main class="container my-5 pt-5">
        <div class="row justify-content-center pt-3">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="text-burgundy fw-bold text-center mb-4">Agregar Habitación</h3>

                        <?php if (!empty($errores)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errores as $error): ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="/habitaciones/guardar" method="POST" enctype="multipart/form-data">
                            <!-- nombre ================================================== -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nombre</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej. Suite Presidencial"
                                       minlength="2" maxlength="100"
                                       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,100}"
                                       title="Solo letras y espacios, entre 2 y 100 caracteres"
                                       value="<?= htmlspecialchars($datos_previos['nombre'] ?? '') ?>" required>
                            </div>

                            <!-- descripcion =============================================== -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="3"
                                          minlength="2" maxlength="255"
                                          title="Entre 2 y 255 caracteres" required><?= htmlspecialchars($datos_previos['descripcion'] ?? '') ?></textarea>
                            </div>

                            <!-- capacidad y precio ======================================== -->
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-semibold">Capacidad (personas)</label>
                                    <input type="number" name="capacidad" class="form-control" min="1" max="20" required
                                           value="<?= htmlspecialchars($datos_previos['capacidad'] ?? '') ?>">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-semibold">Precio por noche</label>
                                    <input type="number" name="precio" class="form-control" step="0.01" min="0" required
                                           value="<?= htmlspecialchars($datos_previos['precio'] ?? '') ?>">
                                </div>
                            </div>

                            <!-- imagen ==================================================== -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Imagen</label>
                                <input type="file" name="imagen" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" required>
                                <small class="text-muted">JPG, PNG, WEBP o GIF. Máximo 5 MB.</small>
                            </div>

                            <button type="submit" class="btn bg-burgundy text-white fw-bold w-100 py-2">Guardar Habitación</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>