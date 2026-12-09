<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Registro | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="bg-marble admin-page">
<?php
$adminSidebarActivas = [
    'hotel' => 'reservaciones-hotel',
    'restaurante' => 'reservaciones-restaurante',
    'evento' => 'eventos',
    'habitacion' => 'habitaciones',
    'menu' => 'menu',
    'usuario' => 'usuarios',
    'rol' => 'roles',
    'permiso' => 'permisos'
];
$adminSidebarActive = $adminSidebarActivas[$tabla] ?? 'dashboard';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="admin-main">
    <div class="container-fluid">
        <div class="admin-section-heading">
            <div>
                <span class="admin-eyebrow">Panel administrativo</span>
                <h3><?= !empty($registro['id']) ? 'Editar' : 'Nuevo' ?> registro</h3>
                <p>Actualiza la información del registro seleccionado.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-burgundy text-white fw-bold">
                        <?= !empty($registro['id']) ? 'Editar' : 'Nuevo' ?> Registro (<?= htmlspecialchars(strtoupper($tabla)) ?>)
                    </div>
                    <div class="card-body p-4">
                        <form action="/admin/actualizar" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="tabla" value="<?= htmlspecialchars($tabla) ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($registro['id'] ?? '') ?>">

                            <?php if ($tabla === 'hotel'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Correo</label>
                                    <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($registro['correo']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Habitación</label>
                                    <input type="text" name="habitacion" class="form-control" value="<?= htmlspecialchars($registro['habitacion']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Fecha Entrada</label>
                                    <input type="text" name="fecha_entrada" class="form-control" value="<?= htmlspecialchars($registro['fecha_entrada']) ?>" required>
                                </div>

                            <?php elseif ($tabla === 'restaurante'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($registro['telefono']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Fecha</label>
                                    <input type="text" name="fecha" class="form-control" value="<?= htmlspecialchars($registro['fecha']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Personas</label>
                                    <input type="number" name="personas" class="form-control" min="1" value="<?= htmlspecialchars($registro['personas']) ?>" required>
                                </div>

                            <?php elseif ($tabla === 'evento'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Organizador</label>
                                    <input type="text" name="nombre_organizador" class="form-control" value="<?= htmlspecialchars($registro['nombre_organizador']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tipo Evento</label>
                                    <input type="text" name="tipo_evento" class="form-control" maxlength="50" value="<?= htmlspecialchars($registro['tipo_evento']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Fecha Evento</label>
                                    <input type="text" name="fecha_evento" class="form-control" value="<?= htmlspecialchars($registro['fecha_evento']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Invitados</label>
                                    <input type="number" name="num_invitados" class="form-control" min="1" value="<?= htmlspecialchars($registro['num_invitados']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea name="descripcion" class="form-control" rows="3" maxlength="1000"><?= htmlspecialchars($registro['descripcion'] ?? '') ?></textarea>
                                </div>

                            <?php elseif ($tabla === 'habitacion'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($registro['nombre']) ?>" minlength="2" maxlength="100" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <input type="text" name="descripcion" class="form-control" value="<?= htmlspecialchars($registro['descripcion']) ?>" minlength="2" maxlength="255" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Capacidad (personas)</label>
                                    <input type="number" name="capacidad" class="form-control" value="<?= htmlspecialchars($registro['capacidad']) ?>" min="1" max="20" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Precio por noche</label>
                                    <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($registro['precio']) ?>" min="0" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label d-block">Imagen actual</label>
                                    <img src="<?= htmlspecialchars($registro['imagen']) ?>" class="mb-2" style="max-width: 120px;">
                                    <input type="file" name="imagen" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                                    <small class="text-muted">(Opcional, solo para reemplazar la imagen)</small>
                                </div>

                            <?php elseif ($tabla === 'menu'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($registro['nombre']) ?>" minlength="2" maxlength="100" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <input type="text" name="descripcion" class="form-control" value="<?= htmlspecialchars($registro['descripcion']) ?>" minlength="2" maxlength="255" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Categoría</label>
                                    <select name="categoria" class="form-select" required>
                                        <?php foreach (['Desayuno', 'Comida', 'Bebida'] as $categoria): ?>
                                            <option value="<?= htmlspecialchars($categoria) ?>" <?= $registro['categoria'] === $categoria ? 'selected' : '' ?>><?= htmlspecialchars($categoria) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Precio</label>
                                    <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($registro['precio']) ?>" min="0" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label d-block">Imagen actual</label>
                                    <img src="<?= htmlspecialchars($registro['imagen']) ?>" class="mb-2" style="max-width: 120px;">
                                    <input type="file" name="imagen" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                                    <small class="text-muted">(Opcional, solo para reemplazar la imagen)</small>
                                </div>

                            <?php elseif ($tabla === 'usuario'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($registro['nombre'] ?? '') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Correo</label>
                                    <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($registro['correo'] ?? '') ?>"
                                           maxlength="254"
                                           pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                                           title="Ingresa un correo válido, ej. correo@ejemplo.com" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Contraseña <?= !empty($registro['id']) ? '' : '' ?></label>
                                    <input type="password" name="contrasena" class="form-control" <?= !empty($registro['id']) ? '' : 'required' ?>>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label d-block">Rol</label>
                                    <?php foreach ($roles as $rol): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="id_rol" value="<?= $rol['id'] ?>" id="rol<?= $rol['id'] ?>"
                                                   <?= (isset($registro['id_rol']) && $registro['id_rol'] == $rol['id']) ? 'checked' : '' ?> required>
                                            <label class="form-check-label" for="rol<?= $rol['id'] ?>">
                                                <?= htmlspecialchars($rol['rol']) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                            <?php elseif ($tabla === 'rol'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Nombre del Rol</label>
                                    <input type="text" name="rol" class="form-control" value="<?= htmlspecialchars($registro['rol'] ?? '') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label d-block">Permisos</label>
                                    <?php foreach ($permisos as $permiso): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permisos[]" value="<?= $permiso['id'] ?>" id="permiso<?= $permiso['id'] ?>"
                                                   <?= in_array($permiso['id'], $permisos_rol ?? []) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="permiso<?= $permiso['id'] ?>">
                                                <?= htmlspecialchars($permiso['permiso']) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                            <?php elseif ($tabla === 'permiso'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Nombre del Permiso</label>
                                    <input type="text" name="permiso" class="form-control" value="<?= htmlspecialchars($registro['permiso'] ?? '') ?>" required>
                                </div>
                            <?php endif; ?>

                            <div class="mt-4">
                                <button type="submit" class="btn bg-burgundy text-white">Guardar Cambios</button>
                                <a href="/admin" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/admin-panel.js"></script>

</body>
</html>
