<?php
$pageTitle = $pageTitle ?? 'Panel principal';

$ruta = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$directorio = str_replace('\\', '/', dirname($ruta));
$base = preg_replace('#/views/(tiendas|titulos)$#', '', $directorio);
$base = rtrim($base, '/');

$seccion = 'inicio';
if (str_contains($ruta, '/views/tiendas/')) {
    $seccion = 'tiendas';
} elseif (str_contains($ruta, '/views/titulos/')) {
    $seccion = 'titulos';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?> | BookManager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= htmlspecialchars($base) ?>/assets/css/bookmanager.css" rel="stylesheet">
</head>
<body>

<aside class="bm-sidebar" id="sidebar">
    <div class="bm-brand">
        <span class="bm-brand-icon">📚</span>
        <div>
            <strong>BookManager</strong>
            <small>Gestión de Librería</small>
        </div>
    </div>

    <div class="bm-menu-label">MENÚ PRINCIPAL</div>

    <nav class="bm-nav">
        <a class="<?= $seccion === 'inicio' ? 'active' : '' ?>"
           href="<?= htmlspecialchars($base) ?>/">
            🏠 &nbsp; Inicio
        </a>

        <a class="<?= $seccion === 'tiendas' ? 'active' : '' ?>"
           href="<?= htmlspecialchars($base) ?>/views/tiendas/index.php">
            🏬 &nbsp; Tiendas
        </a>

        <a class="<?= $seccion === 'titulos' ? 'active' : '' ?>"
           href="<?= htmlspecialchars($base) ?>/views/titulos/index.php">
            📖 &nbsp; Títulos / Libros
        </a>
    </nav>

    <div class="bm-sidebar-bottom">
    <a href="/logout.php"
       class="d-block text-white text-decoration-none mb-3">
        Cerrar sesión
    </a>
        <strong>Base de datos</strong>
        <small>● dblibreria · MySQL</small>
    </div>
</aside>

<div class="bm-overlay" id="overlay"></div>

<div class="bm-workspace">
    <header class="bm-topbar">
        <div class="d-flex align-items-center gap-3">
            <button type="button"
                    class="bm-toggle"
                    id="menuButton"
                    aria-label="Abrir menú"
                    aria-expanded="false">☰</button>
            <div>
                <small>BOOKMANAGER / ADMINISTRACIÓN</small>
                <strong><?= htmlspecialchars($pageTitle) ?></strong>
            </div>
        </div>
        <span class="bm-topbar-right">Panel de gestión</span>
    </header>

    <div class="bm-main">