<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="nav-link active" aria-current="page"
            href="<?php echo crearUrl("paciente", "paciente", "listar") ?>">Inicio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">


                <li class="nav-item"><a class="nav-link active" aria-current="page"
                        href="<?php echo crearUrl("paciente", "paciente", "crear") ?>">Nuevo Paciente</a>


                <li class="nav-item"><a class="nav-link active" aria-current="page"
                        href="<?php echo crearUrl("paciente", "paciente", "cerrar") ?>">Cerrar</a>


            </ul>
        </div>
    </div>
</nav>