<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../tiendas/_helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

try {
    $db = (new Database())->getConnection();
    $modelo = new Titulo($db);
    $titulos = $modelo->getAll();
    $error = null;
} catch (PDOException $e) {
    $titulos = [];
    $error = 'No se pudieron consultar los libros.';
}

$mensajes = [
    'creado' => 'Libro registrado correctamente.',
    'actualizado' => 'Libro actualizado correctamente.',
    'eliminado' => 'Libro eliminado correctamente.'
];

$resultado = (string)($_GET['resultado'] ?? '');
$mensaje = $mensajes[$resultado] ?? null;

$pageTitle = 'Gestion de libros';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="container">

    <div class="page-heading d-flex flex-wrap
                justify-content-between align-items-center gap-3">
        <div>
            <div class="text-primary fw-semibold small mb-2">
                BOOKMANAGER / CATALOGO
            </div>

            <h1 class="fw-bold mb-2">Gestion de libros</h1>

            <p class="text-secondary mb-0">
                Administra titulos y editoriales en dblibreria.
            </p>
        </div>

        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-primary fs-6 px-3 py-2">
                <?= count($titulos) ?> titulos
            </span>

            <a href="crear.php" class="btn btn-primary">
                + Nuevo libro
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
            <h5 class="fw-bold mb-1">Catalogo de titulos</h5>

            <p class="text-secondary small mb-0">
                Libros y editoriales consultados desde MySQL.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Libro</th>
                        <th>Categoria</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Publicacion</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($titulos as $libro): ?>
                        <tr>
                            <td>
                                <span class="badge text-bg-light">
                                    <?= h($libro['id_titulo']) ?>
                                </span>
                            </td>

                            <td class="store-name">
                                <?= h($libro['titulo']) ?>
                            </td>

                            <td><?= h($libro['tipo']) ?></td>

                            <td>
                                <?= h($libro['nombre_pub'] ?? 'Sin editorial') ?>
                            </td>

                            <td>
                                <?php if ($libro['precio'] === null): ?>
                                    <span class="text-secondary">
                                        Sin precio
                                    </span>
                                <?php else: ?>
                                    US$ <?= number_format(
                                        (float)$libro['precio'], 2
                                    ) ?>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= h(substr($libro['fecha_pub'], 0, 10)) ?>
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-outline-primary btn-sm"
                                       href="editar.php?id=<?= h(rawurlencode($libro['id_titulo'])) ?>">
                                        Editar
                                    </a>

                                    <a class="btn btn-outline-danger btn-sm"
                                       href="eliminar.php?id=<?= h(rawurlencode($libro['id_titulo'])) ?>">
                                        Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$titulos): ?>
                        <tr>
                            <td colspan="7"
                                class="text-center text-secondary py-5">
                                No hay libros registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="alert alert-info mt-4">
        Los libros con registros historicos asociados
        estan protegidos contra eliminaciones accidentales.
    </div>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>