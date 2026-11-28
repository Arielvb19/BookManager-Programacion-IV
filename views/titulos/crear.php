<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../tiendas/_helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$modelo = new Titulo($db);
$publicadores = $modelo->getPublicadores();

$values = [
    'id_titulo' => '',
    'titulo' => '',
    'tipo' => 'business',
    'id_pub' => '',
    'precio' => '',
    'avance' => '',
    'total_ventas' => '',
    'notas' => '',
    'fecha_pub' => date('Y-m-d\TH:i'),
    'contrato' => '1'
];

$error = null;
$esEdicion = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $campo => $valor) {
        $values[$campo] = trim((string)($_POST[$campo] ?? ''));
    }

    if (!csrfValid()) {
        $error = 'Formulario no valido. Recarga la pagina.';
    } else {
        try {
            $modelo->create($values);
            header('Location: index.php?resultado=creado');
            exit;
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        } catch (PDOException $e) {
            $error = 'No fue posible registrar el libro. Revisa que el codigo no exista.';
        }
    }
}

$pageTitle = 'Registrar libro';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="container py-5">
    <a href="index.php" class="text-decoration-none">
        Volver al catalogo
    </a>

    <h1 class="fw-bold mt-3">Registrar nuevo libro</h1>
    <p class="text-secondary mb-4">
        Agrega un titulo y asignale una editorial existente.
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