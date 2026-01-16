<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/style.css">
        <title>Frontend Sinergia</title>
</head>

<body>

    <?php 
    session_start();

        if (isset($_SESSION['token'])) {
            // Usuario logueado ? mostrar menú
            include_once('menu.html.php');
        } else {
            // Usuario NO logueado ? mostrar mensaje de bienvenida
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1>Saliendo...</h1>
                        <>
                    </div>
                </div>
            </div>
            <?php
        }

    ?>