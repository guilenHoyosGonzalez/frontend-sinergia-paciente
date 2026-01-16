<?php

include_once('../lib/config/helper.php');


if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    include_once('../view/templates/header.html.php');

}

if (isset($_GET['controlador']) && isset($_GET['modulo']) && isset($_GET['accion'])) {
    $modulo = ucwords($_GET['modulo']);
    $controlador = $_GET['controlador'];
    $accion = $_GET['accion'];
    $rutaControlador = "../controller/" . $modulo . "/" . $controlador . "Controller.php";
    include_once($rutaControlador);

    $nombreClase = ucwords($controlador) . "Controller";
    $objControlador = new $nombreClase();

    //Invocamos la funcion del controlador
    $objControlador->$accion();

} else {
    include_once('../view/templates/principal.html.php');
}



if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    include_once('../view/templates/footer.html.php');

}



?>

