<?php
session_start();

header('Content-Type_ aplication/json');

if ($_SERVER['RQUEST_METHOD'] === 'GET') {

    $url= "http://localhost:5106/api/Clasificacion/ObtenerClasificaciones:" //CAMBIAR
    $token= $_COOKIE['token'] ?? null;

    if (!$token) {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "status" => 401,
            "message" => "No se proporcionó token de autentificación"
        ]);
        exit;
    }

    $ch = curl_init($url);
    curl_setopt_array($ch,[
        CURLOPT_RETURNTRANSFER => true
        CURLOPT_HTTPGET => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: aplication/json',
            "Authorization: Bearer $token"
        ]
        ]);

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "error" => curl_error($ch)
        ]);
        curl_close($ch);
        exit;
    }

    curl_close($ch);

    $json = json_decode($response, true);
    if ($json === null && json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(502);
        echo json_encode([
            "success" => false,
            "status" => 502,
            "message" => "Respuesta inválida del servidor remoto"
        ]);
        exit;
    }

    http_response_code($httpcode);
    echo json_encode($json);

} else {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "status" => 405,
        "message" => "Método no permitido. Usa GET."
    ]);
}
?>