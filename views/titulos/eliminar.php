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

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $error = 'Formulario no valido. Recarga la pagina.';
    } else {
        try {
            $modelo->delete($id);

            header('Location: index.php?resultado=eliminado');
            exit;
        } catch (DomainException $e) {
            $error = $e->getMessage();
        } catch (PDOException $e) {
            $error = 'No fue posible eliminar el libro.';
        }
    }
}

$pageTitle = 'Eliminar libro';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="container py-5">
    <a href="index.php" class="text-decoration-none">
        Volver al catalogo
    </a>

    <h1 class="fw-bold mt-3">Eliminar libro</h1>

    <div class="soft-card p-4 mt-4">
        <?php if ($error !== null): ?>
            <div class="alert alert-danger">
                <?= h($error) ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-warning">
            Estas a punto de eliminar
            <strong><?= h($libro['titulo']) ?></strong>.
            Esta operacion no puede deshacerse.
        </div>

        <p>
            <strong>Codigo:</strong>
            <?= h($libro['id_titulo']) ?>
        </p>

        <p>
            <strong>Categoria:</strong>
            <?= h($libro['tipo']) ?>
        </p>

        <form method="POST">
            <input type="hidden"
                   name="_token"
                   value="<?= h(csrfToken()) ?>">

            <button type="submit" class="btn btn-danger">
                Confirmar eliminacion
            </button>

            <a href="index.php"
               class="btn btn-outline-secondary">
                Cancelar
            </a>
        </form>
    </div>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>