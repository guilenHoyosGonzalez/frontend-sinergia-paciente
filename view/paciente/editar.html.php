<div class="x_content">
    <h2>Editar Paciente</h2>
    <form class="form-horizontal" method="POST" id="matenimiento"
        action="<?php echo crearUrl('paciente', 'paciente', 'actualizar') ?>">

        <div class="mb-3">
            <input type="hidden" name="id" value="<?= htmlspecialchars($paciente['id']) ?>" class="form-control"
                required>
            <label>Tipo de Documento</label>
            <select name="tipo_documento_id" class="form-control" required>
                <option value="">Seleccione un tipo de documento</option>
                <?php foreach ($tiposDocumento as $td):

                    if ($td['id'] == $paciente['tipo_documento_id']) { ?>
                        <option selected="" value="<?php echo $paciente['tipo_documento_id'] ?>">
                            <?php echo $td['nombre'] ?>
                        </option>
                        <?php
                    } else { ?>
                        <option value="<?= htmlspecialchars($td['id']) ?>">
                            <?= htmlspecialchars($td['nombre']) ?>
                        </option>
                        <?php
                    }


                endforeach; ?>



            </select>
        </div>

        <div class="mb-3">
            <label>Numero Documento</label>
            <input type="text" name="numero_documento" value="<?= htmlspecialchars($paciente['numero_documento']) ?>"
                class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Primer Nombre</label>
            <input type="text" name="nombre1" value=" <?= htmlspecialchars($paciente['nombre1']) ?>"
                class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Segundo Nombre</label>
            <input type="text" name="nombre2" class="form-control"
                value="<?= htmlspecialchars($paciente['nombre2']) ?>">
        </div>
        <div class=" mb-3">
            <label>Primer Apellido</label>
            <input type="text" name="apellido1" value="<?= htmlspecialchars($paciente['apellido1']) ?>"
                class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Segundo Apellido</label>
            <input type="text" name="apellido2" value="<?= htmlspecialchars($paciente['apellido2']) ?>"
                class="form-control">
        </div>
        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($paciente['correo']) ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo de Documento</label><br>

            <?php foreach ($generos as $td): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="genero_id"
                        id="tipo_doc_<?= htmlspecialchars($td['id']) ?>" value="<?= htmlspecialchars($td['id']) ?>"
                        <?= ($td['id'] == $paciente['genero_id']) ? 'checked' : '' ?> required>
                    <label class="form-check-label" for="genero_id<?= htmlspecialchars($td['id']) ?>">
                        <?= htmlspecialchars($td['nombre']) ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>



        <div class="mb-3">
            <label>Departamento</label>
            <select name="departamento_id" class="form-control" required>
                <option value="">Seleccione un departamento</option>


                <?php foreach ($departamentos as $td):

                    if ($td['id'] == $paciente['departamento_id']) { ?>
                        <option selected="" value="<?php echo $paciente['departamento_id'] ?>">
                            <?php echo $td['nombre'] ?>
                        </option>
                        <?php
                    } else { ?>
                        <option value="<?= htmlspecialchars($td['id']) ?>">
                            <?= htmlspecialchars($td['nombre']) ?>
                        </option>
                        <?php
                    }


                endforeach; ?>



            </select>

        </div>
        <div class="mb-3">
            <label>Municipio</label>
            <select name="municipio_id" class="form-control" required>
                <option value="">Seleccione un municipios</option>
                <?php foreach ($municipios as $td):

                    if ($td['id'] == $paciente['municipio_id']) { ?>
                        <option selected="" value="<?php echo $paciente['municipio_id'] ?>">
                            <?php echo $td['nombre'] ?>
                        </option>
                        <?php
                    } else { ?>
                        <option value="<?= htmlspecialchars($td['id']) ?>">
                            <?= htmlspecialchars($td['nombre']) ?>
                        </option>
                        <?php
                    }


                endforeach; ?>
            </select>
        </div>


        <div class="mb-3 form-group" style="text-align: center;">
            <div class="col-md-6 col-sm-6 col-xs-11 col-md-offset-3">
                <button type="submit" class="btn btn-primary">Editar</button>
            </div>
        </div>
    </form>
</div>