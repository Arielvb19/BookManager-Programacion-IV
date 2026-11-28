<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/_helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

try {
    $db = (new Database())->getConnection();
    $modelo = new Tienda($db);
    $tiendas = $modelo->getAll();
    $error = null;

} catch (PDOException $e) {
    $tiendas = [];
    $error = 'No se pudo consultar la base de datos.';
}

$mensajes = [
    'creada' => 'Tienda registrada correctamente.',
    'actualizada' => 'Tienda actualizada correctamente.',
    'eliminada' => 'Tienda eliminada correctamente.'
];

$resultado = (string) ($_GET['resultado'] ?? '');
$mensaje = $mensajes[$resultado] ?? null;

$pageTitle = 'Gestion de tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="container">

    <div class="page-heading d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="text-primary fw-semibold small mb-2">
                BOOKMANAGER / INVENTARIO
            </div>
            <h1 class="fw-bold mb-2">Gestion de tiendas</h1>
            <p class="text-secondary mb-0">
                Administra las librerias registradas en dblibreria.
            </p>
        </div>

        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-primary fs-6 px-3 py-2">
                <?= count($tiendas) ?> tiendas
            </span>

            <a href="crear.php" class="btn btn-primary">
                + Nueva tienda
            </a>
        </div>
    </div>

    <?php if ($mensaje !== null): ?>
        <div class="alert alert-success">
            <?= h($mensaje) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger">
            <?= h($error) ?>
        </div>
    <?php endif; ?>

    <div class="soft-card overflow-hidden">

        <div class="p-4 border-bottom">
            <h5 class="fw-bold mb-1">Directorio de tiendas</h5>
            <span class="text-secondary small">
                Datos consultados desde MySQL mediante PDO.
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">

                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Nombre</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>Pais</th>
                        <th>Terminos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($tiendas as $tienda): ?>
                        <tr>
                            <td>
                                <span class="badge text-bg-light">
                                    <?= h($tienda['id_tienda']) ?>
                                </span>
                            </td>

                            <td class="store-name">
                                <?= h($tienda['nombre_tienda']) ?>
                            </td>

                            <td><?= h($tienda['ciudad']) ?></td>
                            <td><?= h($tienda['estado']) ?></td>
                            <td><?= h($tienda['pais']) ?></td>
                            <td><?= h($tienda['terminos']) ?></td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-outline-primary btn-sm"
                                       href="editar.php?id=<?= h(rawurlencode($tienda['id_tienda'])) ?>">
                                        Editar
                                    </a>

                                    <a class="btn btn-outline-danger btn-sm"
                                       href="eliminar.php?id=<?= h(rawurlencode($tienda['id_tienda'])) ?>">
                                        Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($tiendas) === 0): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                No hay tiendas registradas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>

    <div class="alert alert-info mt-4">
        Las tiendas con ventas asociadas estan protegidas
        contra eliminaciones accidentales.
    </div>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>