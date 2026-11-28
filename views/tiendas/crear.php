<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/_helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$modelo = new Tienda($db);

$values = array_fill_keys([
    'id_tienda',
    'nombre_tienda',
    'direcc_tienda',
    'ciudad',
    'estado',
    'pais',
    'cod_postal',
    'terminos'
], '');

$error = null;
$esEdicion = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($values as $campo => $valor) {
        $values[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }

    if (!csrfValid()) {
        $error = 'La sesion del formulario no es valida. Recarga la pagina.';
    } else {
        try {
            $modelo->create($values);

            header('Location: index.php?resultado=creada');
            exit;

        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();

        } catch (PDOException $e) {
            $error = 'No fue posible registrar la tienda. Comprueba que el codigo no exista.';
        }
    }
}

$pageTitle = 'Nueva tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="container py-5">
    <div class="mb-4">
        <a href="index.php" class="text-decoration-none">
            Volver a tiendas
        </a>
        <h1 class="fw-bold mt-3">Registrar nueva tienda</h1>
        <p class="text-secondary">
            Completa los datos para agregar una tienda a dblibreria.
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