<?php
$campos = [
    'nombre_tienda' => ['Nombre de la tienda', 40],
    'direcc_tienda' => ['Direccion', 40],
    'ciudad' => ['Ciudad', 15],
    'estado' => ['Estado / Provincia', 2],
    'pais' => ['Pais', 3],
    'cod_postal' => ['Codigo postal', 5],
    'terminos' => ['Terminos de pago', 6]
];

$accion = $esEdicion
    ? 'editar.php?id=' . rawurlencode($id)
    : 'crear.php';
?>

<form method="POST" action="<?= h($accion) ?>">
    <input type="hidden" name="_token" value="<?= h(csrfToken()) ?>">

    <div class="row g-3">

        <div class="col-md-4">
            <label for="id_tienda" class="form-label fw-semibold">
                Codigo de tienda
            </label>
            <input
                type="text"
                class="form-control"
                id="id_tienda"
                name="id_tienda"
                maxlength="4"
                value="<?= h($values['id_tienda']) ?>"
                <?= $esEdicion ? 'readonly' : 'required' ?>
            >
            <div class="form-text">
                Maximo 4 caracteres. Debe ser unico.
            </div>
        </div>

        <?php foreach ($campos as $nombre => $informacion): ?>
            <div class="col-md-<?= $nombre === 'nombre_tienda' || $nombre === 'direcc_tienda' ? '8' : '4' ?>">
                <label for="<?= h($nombre) ?>" class="form-label fw-semibold">
                    <?= h($informacion[0]) ?>
                </label>
                <input
                    type="text"
                    class="form-control"
                    id="<?= h($nombre) ?>"
                    name="<?= h($nombre) ?>"
                    maxlength="<?= (int) $informacion[1] ?>"
                    value="<?= h($values[$nombre] ?? '') ?>"
                    required
                >
            </div>
        <?php endforeach; ?>

    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary px-4">
            <?= $esEdicion ? 'Guardar cambios' : 'Registrar tienda' ?>
        </button>

        <a href="index.php" class="btn btn-outline-secondary">
            Cancelar
        </a>
    </div>
</form>