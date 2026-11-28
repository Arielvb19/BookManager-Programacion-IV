<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/_helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$modelo = new Tienda($db);

$id = trim((string) ($_GET['id'] ?? ''));

if ($id === '') {
    header('Location: index.php');
    exit;
}

$tienda = $modelo->getById($id);

if ($tienda === null) {
    http_response_code(404);
    exit('La tienda solicitada no existe.');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrfValid()) {
        $error = 'Formulario no valido. Recarga la pagina.';
    } else {
        try {
            // Evitar borrar tiendas con registros historicos.
            $tablasRelacionadas = ['ventas', 'detalle_venta'];

            $registrosRelacionados = 0;

            foreach ($tablasRelacionadas as $tabla) {
                $stmt = $db->prepare(
                    "SELECT COUNT(*) FROM $tabla WHERE id_tienda = :id"
                );

                $stmt->execute(['id' => $id]);

                $registrosRelacionados += (int) $stmt->fetchColumn();
            }

            if ($registrosRelacionados > 0) {
                $error = 'Esta tienda tiene ventas asociadas. No puede eliminarse sin afectar los datos historicos.';
            } else {
                $modelo->delete($id);

                header('Location: index.php?resultado=eliminada');
                exit;
            }

        } catch (PDOException $e) {
            $error = 'No fue posible eliminar la tienda.';
        }
    }
}

$pageTitle = 'Eliminar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="container py-5">
    <div class="mb-4">
        <a href="index.php" class="text-decoration-none">
            Volver a tiendas
        </a>
        <h1 class="fw-bold mt-3">Eliminar tienda</h1>
    </div>

    <div class="soft-card p-4">

        <?php if ($error !== null): ?>
            <div class="alert alert-danger">
                <?= h($error) ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-warning">
            Estas a punto de eliminar la tienda
            <strong><?= h($tienda['nombre_tienda']) ?></strong>.
            Esta operacion no se puede deshacer.
        </div>

        <dl class="row">
            <dt class="col-sm-3">Codigo</dt>
            <dd class="col-sm-9"><?= h($tienda['id_tienda']) ?></dd>

            <dt class="col-sm-3">Nombre</dt>
            <dd class="col-sm-9"><?= h($tienda['nombre_tienda']) ?></dd>

            <dt class="col-sm-3">Ciudad</dt>
            <dd class="col-sm-9"><?= h($tienda['ciudad']) ?></dd>
        </dl>

        <form method="POST">
            <input type="hidden" name="_token" value="<?= h(csrfToken()) ?>">

            <button type="submit" class="btn btn-danger">
                Confirmar eliminacion
            </button>

            <a href="index.php" class="btn btn-outline-secondary">
                Cancelar
            </a>
        </form>

    </div>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>