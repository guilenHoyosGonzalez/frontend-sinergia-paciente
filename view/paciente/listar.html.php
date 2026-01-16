<h2>Bandeja de Pacientes</h2>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Numero Documento</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Departamento</th>
            <th>Municipio</th>
            <th>Genero</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pacientes as $paciente): ?>
            <tr>
                <td><?= htmlspecialchars($paciente['numero_documento']) ?></td>
                <td><?= htmlspecialchars($paciente['nombre1'] . ' ' . $paciente['nombre2']) ?></td>
                <td><?= htmlspecialchars($paciente['apellido1'] . ' ' . $paciente['apellido2']) ?></td>
                <td><?= htmlspecialchars($paciente['correo']) ?></td>
                <td><?= htmlspecialchars($paciente['departamento_nombre']) ?></td>
                <td><?= htmlspecialchars($paciente['municipio_nombre']) ?></td>
                <td><?= htmlspecialchars($paciente['genero']) ?></td>
                <td>
                    <a data-target="#ventanaModal" data-toggle="modal" class="btn btn-warning  modalAjax"
                        aria-current="page" href="<?php echo crearUrl("paciente", "paciente", "editar",array('id' => $paciente['id'])) ?>">Edtar
                        <i class="fa fa-pencil"></i>
                    </a>

                    <a class="btn btn-danger modalAjax" data-target="#ventanaModal" data-toggle="modal" aria-current="page"
                        href="<?php echo crearUrl("paciente", "paciente", "eliminar",array('id' => $paciente['id'])) ?>">Eliminar
                        <i class="fa fa-trash-o"></i>
                    </a>

                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>