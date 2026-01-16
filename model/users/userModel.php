<?php
class UserModel
{
    private $baseUrl = "http://127.0.0.1:8000/api";
    private $token;

    public function __construct($baseUrl = null, $token = null)
    {
        if ($baseUrl) {
            $this->baseUrl = rtrim($baseUrl, '/');
        }
        $this->token = $token;
    }

    private function request($method, $endpoint, $data = null)
    {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
        $ch = curl_init($url);

        $headers = [
            'Accept: application/json',
            'Content-Type: application/json'
        ];

        // Si ya tenemos token, lo añadimos
        if ($this->token) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));

        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new Exception("Error en la petición: $error");
        }

        return json_decode($response, true);
    }

    // Métodos públicos para CRUD
    public function get($endpoint)
    {
        return $this->request('GET', $endpoint);
    }

    public function post($endpoint, $data)
    {
        return $this->request('POST', $endpoint, $data);
    }

    public function put($endpoint, $data)
    {
        return $this->request('PUT', $endpoint, $data);
    }

    public function delete($endpoint)
    {
        return $this->request('DELETE', $endpoint);
    }

    public function login($email, $password)
    {
        session_start();

        $url = $this->baseUrl . '/login';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'email' => $email,
            'password' => $password
        ]));

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        // Si el login fue exitoso y recibimos token
        if (isset($result['token'])) {
            $this->token = $result['token'];
            $_SESSION['token'] = $result['token'];
            redirect(crearUrl("paciente", "paciente", "paciente"));
            exit;
        } else {
            echo "Error de login: " . ($result['message'] ?? 'Credenciales inválidas');
        }
    }
    public function cerrar(){
        if (isset($_SESSION['token'])) {
          
            unset($_SESSION['token']);
            session_destroy();
                include_once("../view/templates/principal.html.php");
            exit;
        } else {
                 include_once("../view/templates/principal.html.php");
            exit;
        }

    }
}
?>