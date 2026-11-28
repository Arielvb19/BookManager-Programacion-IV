<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['bm_autenticado'])) {
    header('Location: /');
    exit;
}

$_SESSION['bm_login_csrf'] ??= bin2hex(random_bytes(32));
$_SESSION['bm_intentos'] ??= 0;
$_SESSION['bm_bloqueo'] ??= 0;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $config = require __DIR__ . '/config/secrets.php';

    $usuario = (string)($_POST['usuario'] ?? '');
    $clave = (string)($_POST['clave'] ?? '');
    $token = (string)($_POST['_token'] ?? '');

    if ($_SESSION['bm_bloqueo'] > time()) {
        $error = 'Demasiados intentos. Espera unos minutos.';
    } elseif (!hash_equals($_SESSION['bm_login_csrf'], $token)) {
        $error = 'Formulario vencido. Actualiza la pagina.';
    } elseif (
        hash_equals($config['admin_user'], $usuario)
        && password_verify($clave, $config['admin_hash'])
    ) {
        session_regenerate_id(true);
        $_SESSION['bm_autenticado'] = true;
        $_SESSION['bm_intentos'] = 0;
        $_SESSION['bm_bloqueo'] = 0;

        header('Location: /');
        exit;
    } else {
        $_SESSION['bm_intentos']++;

        if ($_SESSION['bm_intentos'] >= 5) {
            $_SESSION['bm_bloqueo'] = time() + 300;
            $_SESSION['bm_intentos'] = 0;
        }

        $error = 'Usuario o contrasena incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Acceso | BookManager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #102039, #244e91);
    display: grid;
    place-items: center;
    font-family: system-ui, sans-serif;
}
.login-card {
    width: min(420px, 92vw);
    border-radius: 20px;
    background: white;
    padding: 36px;
    box-shadow: 0 20px 65px #0003;
}
</style>
</head>
<body>
<main class="login-card">
    <h2 class="fw-bold mb-2">📚 BookManager</h2>
    <p class="text-secondary mb-4">
        Inicia sesion para administrar la libreria.
    </p>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="_token"
          value="<?= htmlspecialchars($_SESSION['bm_login_csrf'], ENT_QUOTES, 'UTF-8') ?>">

        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input class="form-control"
                   name="usuario"
                   autocomplete="username"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Contrasena</label>
            <input class="form-control"
                   type="password"
                   name="clave"
                   autocomplete="current-password"
                   required>
        </div>

        <button class="btn btn-primary w-100 py-2">
            Entrar al sistema
        </button>
    </form>
</main>
</body>
</html>