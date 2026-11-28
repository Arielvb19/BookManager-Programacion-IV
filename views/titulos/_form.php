<?php
$accion = $esEdicion
    ? 'editar.php?id=' . rawurlencode($id)
    : 'crear.php';

$fechaFormulario = str_replace(
    ' ',
    'T',
    substr((string)($values['fecha_pub'] ?? ''), 0, 16)
);
?>

<form method="POST" action="<?= h($accion) ?>">
    <input type="hidden"
           name="_token"
           value="<?= h(csrfToken()) ?>">

    <div class="row g-3">

        <div class="col-md-4">
            <label for="id_titulo" class="form-label fw-semibold">
                Codigo del libro
            </label>
            <input type="text"
                   id="id_titulo"
                   name="id_titulo"
                   class="form-control"
                   maxlength="6"
                   value="<?= h($values['id_titulo']) ?>"
                   <?= $esEdicion ? 'readonly' : 'required' ?>>
            <div class="form-text">
                Maximo 6 caracteres y debe ser unico.
            </div>
        </div>

        <div class="col-md-8">
            <label for="titulo" class="form-label fw-semibold">
                Titulo del libro
            </label>
            <input type="text"
                   id="titulo"
                   name="titulo"
                   class="form-control"
                   maxlength="60"
                   value="<?= h($values['titulo']) ?>"
                   required>
        </div>

        <div class="col-md-6">
            <label for="tipo" class="form-label fw-semibold">
                Categoria
            </label>
            <input type="text"
                   id="tipo"
                   name="tipo"
                   class="form-control"
                   maxlength="15"
                   value="<?= h($values['tipo']) ?>"
                   required>
        </div>

        <div class="col-md-6">
            <label for="id_pub" class="form-label fw-semibold">
                Editorial
            </label>
            <select id="id_pub"
                    name="id_pub"
                    class="form-select"
                    required>

                <option value="">Selecciona una editorial</option>

                <?php foreach ($publicadores as $editorial): ?>
                    <option
                        value="<?= h($editorial['id_pub']) ?>"
                        <?= (string)$values['id_pub'] ===
                            (string)$editorial['id_pub']
                            ? 'selected'
                            : '' ?>>
                        <?= h($editorial['nombre_pub']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
            <div class="form-text">
                Editoriales cargadas desde MySQL.
            </div>
        </div>

        <div class="col-md-4">
            <label for="precio" class="form-label fw-semibold">
                Precio
            </label>
            <input type="number"
                   id="precio"
                   name="precio"
                   class="form-control"
                   min="0"
                   step="0.01"
                   value="<?= h($values['precio'] ?? '') ?>">
            <div class="form-text">
                Puede quedar vacio.
            </div>
        </div>

        <div class="col-md-4">
            <label for="avance" class="form-label fw-semibold">
                Avance
            </label>
            <input type="number"
                   id="avance"
                   name="avance"
                   class="form-control"
                   min="0"
                   step="0.01"
                   value="<?= h($values['avance'] ?? '') ?>">
        </div>

        <div class="col-md-4">
            <label for="total_ventas" class="form-label fw-semibold">
                Total de ventas
            </label>
            <input type="number"
                   id="total_ventas"
                   name="total_ventas"
                   class="form-control"
                   min="0"
                   step="1"
                   value="<?= h($values['total_ventas'] ?? '') ?>">
        </div>

        <div class="col-md-6">
            <label for="fecha_pub" class="form-label fw-semibold">
                Fecha de publicacion
            </label>
            <input type="datetime-local"
                   id="fecha_pub"
                   name="fecha_pub"
                   class="form-control"
                   value="<?= h($fechaFormulario) ?>"
                   required>
        </div>

        <div class="col-md-6">
            <label for="contrato" class="form-label fw-semibold">
                Contrato
            </label>
            <select id="contrato"
                    name="contrato"
                    class="form-select">
                <option value="1"
                    <?= (string)$values['contrato'] === '1'
                        ? 'selected' : '' ?>>
                    Si
                </option>
                <option value="0"
                    <?= (string)$values['contrato'] === '0'
                        ? 'selected' : '' ?>>
                    No
                </option>
            </select>
        </div>

        <div class="col-12">
            <label for="notas" class="form-label fw-semibold">
                Descripcion o notas
            </label>
            <textarea id="notas"
                      name="notas"
                      class="form-control"
                      rows="4"
                      maxlength="255"><?= h($values['notas']) ?></textarea>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary px-4">
            <?= $esEdicion
                ? 'Guardar cambios'
                : 'Registrar libro' ?>
        </button>

        <a href="index.php" class="btn btn-outline-secondary">
            Cancelar
        </a>
    </div>
</form>