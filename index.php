<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
requireLogin();

require_once __DIR__ . '/config/database.php';

$datos = [
    'tiendas' => 0,
    'titulos' => 0,
    'publicadores' => 0
];

$conectado = false;

try {
    $db = (new Database())->getConnection();

    foreach (array_keys($datos) as $tabla) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM $tabla");
        $stmt->execute();
        $datos[$tabla] = (int)$stmt->fetchColumn();
    }

    $conectado = true;
} catch (PDOException $e) {
    $conectado = false;
}

$pageTitle = 'Panel principal';
require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <div class="page-heading">
        <div class="text-primary small fw-bold mb-2">
            VISTA GENERAL
        </div>
        <h1 class="fw-bold">Bienvenido a BookManager</h1>
        <p class="text-secondary">
            Sistema de administración de tiendas, libros y editoriales.
        </p>
    </div>

    <?php if ($conectado): ?>
        <div class="alert alert-success">
            ✓ Conexión PDO establecida correctamente con dblibreria.
        </div>
    <?php else: ?>
        <div class="alert alert-danger">
            No fue posible conectar con dblibreria.
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="bm-card">
                <div class="icono">🏬</div>
                <div class="numero"><?= $datos['tiendas'] ?></div>
                <div class="etiqueta">Tiendas registradas</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bm-card">
                <div class="icono">📚</div>
                <div class="numero"><?= $datos['titulos'] ?></div>
                <div class="etiqueta">Libros disponibles</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bm-card">
                <div class="icono">🏢</div>
                <div class="numero"><?= $datos['publicadores'] ?></div>
                <div class="etiqueta">Editoriales registradas</div>
            </div>
        </div>
    </div>

    <section class="bm-card">
        <h3 class="fw-bold mb-3">Administración de librería</h3>
        <p class="text-secondary">
            Gestiona los registros de la base de datos mediante
            PHP orientado a objetos y consultas preparadas con PDO.
        </p>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <a class="btn btn-primary"
               href="<?= htmlspecialchars($base) ?>/views/tiendas/index.php">
                Administrar tiendas
            </a>

            <a class="btn btn-outline-primary"
               href="<?= htmlspecialchars($base) ?>/views/titulos/index.php">
                Administrar libros
            </a>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>