<?php
@session_start();
$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            switch ($_POST['opcn']) {
                case 'repositorio':
                    // Clave secreta para la encriptación
                    $secret = "4O1VGqrM7r2024RepLms*"; // esta clave viee del backend del repositorio, debe ser la misma para que funcione la verificación en el repositorio
                    
                    // Preparar los datos del usuario desde la sesión
                    $data = [
                        "id" => isset($_SESSION['idUsuario']) ? $_SESSION['idUsuario'] : '',
                        "email" => isset($_SESSION['eMailUsuario']) ? $_SESSION['eMailUsuario'] : '',
                        "nombre" => isset($_SESSION['NameUsuario']) ? $_SESSION['NameUsuario'] : '',
                        "identificacion" => isset($_SESSION['identification']) ? $_SESSION['identification'] : '',
                        "time" => time()
                    ];
                    
                    // Codificar los datos en base64
                    $payload = base64_encode(json_encode($data));
                    
                    // Crear la firma HMAC SHA256
                    $firma = hash_hmac('sha256', $payload, $secret);
                    
                    // Crear el token final
                    $token = $payload . "." . $firma;
                    
                    // Construir la URL de redirección
                    $url = "https://repositorio.autotrain.com.co/repositorio/index.php?token=" . urlencode($token);
                    
                    // Devolver la URL al frontend
                    echo json_encode([
                        'success' => true,
                        'url' => $url,
                        'token' => $token
                    ]);
                    break;
            }
        break; // fin case POST
    } // Fin switch $method
 ?>
