<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../tiendas/_helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$modelo = new Titulo($db);

$id = trim((string)($_GET['id'] ?? ''));

if ($id === '') {
    header('Location: index.php');
    exit;
}

$libro = $modelo->getById($id);

if ($libro === null) {
    http_response_code(404);
    exit('El libro solicitado no existe.');
}

$publicadores = $modelo->getPublicadores();
$values = $libro;
$error = null;
$esEdicion = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $campo => $valor) {
        if ($campo !== 'id_titulo') {
            $values[$campo] = trim((string)($_POST[$campo] ?? ''));
        }
    }

    if (!csrfValid()) {
        $error = 'Formulario no valido. Recarga la pagina.';
    } else {
        try {
            $modelo->update($id, $values);
            header('Location: index.php?resultado=actualizado');
            exit;
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        } catch (PDOException $e) {
            $error = 'No fue posible actualizar el libro.';
        }
    }
}

$pageTitle = 'Editar libro';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="container py-5">
    <a href="index.php" class="text-decoration-none">
        Volver al catalogo
    </a>

    <h1 class="fw-bold mt-3">Editar libro</h1>
    <p class="text-secondary mb-4">
        Modificando el titulo <?= h($id) ?>.
    </p>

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