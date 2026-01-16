<div class="x_content">
    <h2>Registro de Paciente</h2>
    <form class="form-horizontal" method="POST" id="matenimiento"
        action="<?php echo crearUrl('paciente', 'paciente', 'guardar') ?>">

        <div class="mb-3">
            <label>Tipo de Documento</label>
            <select name="tipo_documento_id" class="form-control" required>
                <option value="">Seleccione un tipo de documento</option>
                <?php foreach ($tiposDocumento as $td): ?>
                    <option value="<?= htmlspecialchars($td['id']) ?>">
                        <?= htmlspecialchars($td['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Numero Documento</label>
            <input type="text" name="numero_documento" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Primer Nombre</label>
            <input type="text" name="nombre1" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Segundo Nombre</label>
            <input type="text" name="nombre2" class="form-control">
        </div>
        <div class="mb-3">
            <label>Primer Apellido</label>
            <input type="text" name="apellido1" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Segundo Apellido</label>
            <input type="text" name="apellido2" class="form-control">
        </div>
        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Genero</label><br>
            <?php foreach ($generos as $g): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="genero_id"
                        id="genero<?= htmlspecialchars($g['id']) ?>" value="<?= htmlspecialchars($g['id']) ?>" required>
                    <label data-toggle-class="btn-primary" data-toggle-passive-class="btn-default" class="form-check-label"
                        for="genero<?= htmlspecialchars($g['id']) ?>">
                        <?= htmlspecialchars($g['nombre']) ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>


        <div class="mb-3">
            <label>Departamento</label>
            <select name="departamento_id" class="form-control" required>
                <option value="">Seleccione un departamento</option>
                <?php foreach ($departamentos as $d): ?>
                    <option value="<?= htmlspecialchars($d['id']) ?>">
                        <?= htmlspecialchars($d['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

        </div>
        <div class="mb-3">
            <label>Municipio</label>
            <select name="municipio_id" class="form-control" required>
                <option value="">Seleccione un municipios</option>
                <?php foreach ($municipios as $d): ?>
                    <option value="<?= htmlspecialchars($d['id']) ?>">
                        <?= htmlspecialchars($d['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>


        <div class="mb-3 form-group" style="text-align: center;">
            <div class="col-md-6 col-sm-6 col-xs-11 col-md-offset-3">
                <button type="submit" class="btn btn-primary">Registrar</button>
            </div>
        </div>
    </form>
</div>