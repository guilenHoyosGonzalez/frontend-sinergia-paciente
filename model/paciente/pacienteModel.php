<?php
include_once '../model/users/userModel.php';

class pacienteModel extends UserModel
{

    private function iniciarSesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['token'])) {
            header("Location: login.php");
            exit;
        }
    }



    function paciente()
    {
        $this->iniciarSesion();

        $token = $_SESSION['token'];

        // 1. Consumir pacientes
        $apiPacientes = "http://127.0.0.1:8000/api/paciente";
        $ch = curl_init($apiPacientes);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $responsePacientes = curl_exec($ch);
        curl_close($ch);
        $pacientes = json_decode($responsePacientes, true);


        // 2. Consumir departamentos
        $apiDepartamentos = "http://127.0.0.1:8000/api/departamento";
        $ch = curl_init($apiDepartamentos);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $responseDepartamentos = curl_exec($ch);
        curl_close($ch);
        $departamentos = json_decode($responseDepartamentos, true);

        // 3. Convertir departamentos en un mapa id => nombre
        $mapDepartamentos = [];
        foreach ($departamentos as $d) {
            $mapDepartamentos[$d['id']] = $d['nombre'];
        }




        $apiMunicipios = "http://127.0.0.1:8000/api/municipio";
        $ch = curl_init($apiMunicipios);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $responseMunicipios = curl_exec($ch);
        curl_close($ch);
        $municipios = json_decode($responseMunicipios, true);


        $mapMunicipios = [];
        foreach ($municipios as $d) {
            $mapMunicipios[$d['id']] = $d['nombre'];
        }


        $apiGeneros = "http://127.0.0.1:8000/api/genero";
        $ch = curl_init($apiGeneros);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $responseGeneros = curl_exec($ch);
        curl_close($ch);
        $generos = json_decode($responseGeneros, true);


        $mapGeneros = [];
        foreach ($generos as $d) {
            $mapGeneros[$d['id']] = $d['nombre'];
        }

        foreach ($pacientes as &$p) {
            $p['departamento_nombre'] = $mapDepartamentos[$p['departamento_id']] ?? '';
            $p['municipio_nombre'] = $mapMunicipios[$p['municipio_id']] ?? '';
            $p['genero'] = $mapGeneros[$p['genero_id']] ?? '';
            $p['tipoDocumento'] = $tiposDocumento[$p['tipo_documento_id']] ?? '';
        }

        include_once("../view/paciente/listar.html.php");
    }

    function crear()
    {
        $this->iniciarSesion();
        $token = $_SESSION['token'];


        // 2. Consumir tipo documentos
        $apiUrl = "http://127.0.0.1:8000/api/tipo-documento";

        // Consumir API de tipo-documento
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $tiposDocumento = json_decode($response, true);
        $mapTiposDocumento = [];
        foreach ($tiposDocumento as $d) {
            $mapTiposDocumento[$d['id']] = $d['nombre'];
        }



        $apiUrl = "http://127.0.0.1:8000/api/departamento";


        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        $departamentos = json_decode($response, true);

        $apiUrl = "http://127.0.0.1:8000/api/municipio";
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        $municipios = json_decode($response, true);

        $apiUrl = "http://127.0.0.1:8000/api/genero";

        // Consumir API de géneros
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $generos = json_decode($response, true);



        include_once("../view/paciente/crear.html.php");
    }

    function editar()
    {
        $this->iniciarSesion();
        $token = $_SESSION['token'];

        // Capturar el id desde la URL
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($id > 0) {
            $apiUrl = "http://127.0.0.1:8000/api/paciente/" . $id;

            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $token,
                'Accept: application/json'
            ]);
            $response = curl_exec($ch);
            curl_close($ch);

            $paciente = json_decode($response, true);
        } else {
            $paciente = null;
        }


        // 2. Consumir tipo documentos
        $apiUrl = "http://127.0.0.1:8000/api/tipo-documento";

        // Consumir API de tipo-documento
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $tiposDocumento = json_decode($response, true);
        $mapTiposDocumento = [];
        foreach ($tiposDocumento as $d) {
            $mapTiposDocumento[$d['id']] = $d['nombre'];
        }



        $apiUrl = "http://127.0.0.1:8000/api/departamento";


        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        $departamentos = json_decode($response, true);

        $apiUrl = "http://127.0.0.1:8000/api/municipio";
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        $municipios = json_decode($response, true);

        $apiUrl = "http://127.0.0.1:8000/api/genero";

        // Consumir API de géneros
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $generos = json_decode($response, true);



        include_once("../view/paciente/editar.html.php");
    }

    function listar()
    {
        $this->paciente();
    }

    function guardar()
    {

        $this->iniciarSesion();

        $token = $_SESSION['token'];
        $apiUrl = "http://127.0.0.1:8000/api/paciente";

        // Recoger datos del formulario
        $data = [
            "tipo_documento_id" => $_POST['tipo_documento_id'],
            "numero_documento" => $_POST['numero_documento'],
            "nombre1" => $_POST['nombre1'],
            "nombre2" => $_POST['nombre2'],
            "apellido1" => $_POST['apellido1'],
            "apellido2" => $_POST['apellido2'],
            "correo" => $_POST['correo'],
            "genero_id" => $_POST['genero_id'],
            "departamento_id" => $_POST['departamento_id'],
            "municipio_id" => $_POST['municipio_id']
        ];

        // Hacer la petición POST
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        // Verificar respuesta
        if (isset($result['id'])) {
            echo "<h3>Paciente registrado con éxito</h3>";
            $this->paciente();
        } else {
            echo "<h3>Error al registrar paciente</h3>";
            echo "<pre>" . print_r($result, true) . "</pre>";
        }

    }

    function actualizar()
    {

        $this->iniciarSesion();
        $token = $_SESSION['token'];

        // Capturar el id desde la URL
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $apiUrl = "http://127.0.0.1:8000/api/paciente/" . $id;

        // Recoger datos del formulario
        $data = [
            "id" => $_POST['id'],
            "tipo_documento_id" => $_POST['tipo_documento_id'],
            "numero_documento" => $_POST['numero_documento'],
            "nombre1" => $_POST['nombre1'],
            "nombre2" => $_POST['nombre2'],
            "apellido1" => $_POST['apellido1'],
            "apellido2" => $_POST['apellido2'],
            "correo" => $_POST['correo'],
            "genero_id" => $_POST['genero_id'],
            "departamento_id" => $_POST['departamento_id'],
            "municipio_id" => $_POST['municipio_id']
        ];

        // Hacer la petición PUT
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        // Verificar respuesta
        if (isset($result['id'])) {
            $this->paciente();
        } else {
            echo "<h3>Error al actualizar paciente</h3>";
            echo "<pre>" . print_r($result, true) . "</pre>";
        }
    }


    function eliminar()
    {
        $this->iniciarSesion();
                $token = $_SESSION['token'];
   
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($id > 0) {
            $apiUrl = "http://127.0.0.1:8000/api/paciente/" . $id;

            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $token,
                'Accept: application/json'
            ]);

            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($response, true);

            // Verificar respuesta
            if (isset($result['message'])) {
                $this->paciente();
            } else {
                echo "<h3>Error al eliminar paciente</h3>";
                echo "<pre>" . print_r($result, true) . "</pre>";
            }
        } else {
            echo "<h3>ID inválido</h3>";
        }

    }

    function cerrar()
    {
        $object = new UserModel();
        $object->cerrar();
         

    }
}
?>