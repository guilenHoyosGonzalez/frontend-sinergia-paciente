<?php

include_once '../model/paciente/pacienteModel.php';

class pacienteController
{


    function paciente()
    {
        $pacienteModel = new pacienteModel();
        $pacienteModel->paciente();


    }

    function crear()
    {
        $pacienteModel = new pacienteModel();
        $pacienteModel->crear();

    }

    function editar()
    {
        $pacienteModel = new pacienteModel();
        $pacienteModel->editar();

    }

    function actualizar()
    {
        $pacienteModel = new pacienteModel();
        $pacienteModel->actualizar();
    }
     function eliminar()
    {
        $pacienteModel = new pacienteModel();
        $pacienteModel->eliminar();
    }

    function cerrar()
    {
        $pacienteModel = new pacienteModel();
        $pacienteModel->cerrar();


    }

    function guardar()
    {
        $pacienteModel = new pacienteModel();
        $pacienteModel->guardar();
    }

    function listar()
    {
        $pacienteModel = new pacienteModel();
        $pacienteModel->listar();
    }

}

?>