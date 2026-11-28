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

$values = $tienda;
$error = null;
$esEdicion = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($values as $campo => $valor) {
        if ($campo !== 'id_tienda') {
            $values[$campo] = trim((string) ($_POST[$campo] ?? ''));
        }
    }

    if (!csrfValid()) {
        $error = 'La sesion del formulario no es valida. Recarga la pagina.';
    } else {
        try {
            $modelo->update($id, $values);

            header('Location: index.php?resultado=actualizada');
            exit;

        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();

        } catch (PDOException $e) {
            $error = 'No fue posible actualizar la tienda.';
        }
    }
}

$pageTitle = 'Editar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="container py-5">
    <div class="mb-4">
        <a href="index.php" class="text-decoration-none">
            Volver a tiendas
        </a>
        <h1 class="fw-bold mt-3">Editar tienda</h1>
        <p class="text-secondary">
            Modificando el registro <?= h($id) ?>.
        </p>
    </div>

    <div class="soft-card p-4">
        <?php if ($error !== null): ?>
            <div class="alert alert-danger">
                <?= h($error) ?>
            </div>
        <?php endif; ?>

        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>