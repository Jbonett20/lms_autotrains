<?php
/**
 * EmpleadoController
 * Controlador para manejar las peticiones del perfil extendido de empleados
 * Recibe datos por POST en formato JSON y devuelve respuestas JSON
 */

// Headers para permitir peticiones y definir tipo de contenido
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Content-Type: application/json; charset=utf-8");

// Obtener método HTTP
$metodo = $_SERVER["REQUEST_METHOD"];

// Incluir el repositorio
require_once("../models/EmpleadoRepository.php");

// Iniciar sesión para validar usuario autenticado
session_start();

/**
 * Maneja los diferentes métodos HTTP
 */
switch ($metodo) {
    
    case "POST":
        handlePost();
        break;
        
    case "GET":
        handleGet();
        break;
        
    default:
        sendResponse(false, "Método no permitido", null, 405);
        break;
}

/**
 * Maneja peticiones POST
 */
function handlePost() {
    try {
        // Leer el body de la petición
        $input = file_get_contents("php://input");
        $request = json_decode($input, true);
        
        // Validar que el JSON sea válido
        if (json_last_error() !== JSON_ERROR_NONE) {
            sendResponse(false, "JSON inválido", json_last_error_msg(), 400);
            return;
        }
        
        // Obtener operación solicitada
        $opc = $request['opc'] ?? null;
        
        switch ($opc) {
            case "guardarPerfil":
                guardarPerfil($request);
                break;
                
            default:
                sendResponse(false, "Operación no válida", null, 400);
                break;
        }
        
    } catch (Exception $e) {
        sendResponse(false, "Error en el servidor", $e->getMessage(), 500);
    }
}

/**
 * Maneja peticiones GET
 */
function handleGet() {
    try {
        $opc = $_GET['opc'] ?? null;
        
        switch ($opc) {
            case "obtenerPerfil":
                obtenerPerfil();
                break;
                
            case "obtenerDepartamentos":
                obtenerDepartamentos();
                break;
                
            case "obtenerCiudades":
                obtenerCiudades();
                break;
                
            default:
                sendResponse(false, "Operación no válida", null, 400);
                break;
        }
        
    } catch (Exception $e) {
        sendResponse(false, "Error en el servidor", $e->getMessage(), 500);
    }
}

/**
 * Guarda el perfil extendido del empleado
 * @param array $request Datos recibidos del cliente
 */
function guardarPerfil($request) {
    // Validar que el usuario esté autenticado
    if (!isset($_SESSION['idUsuario']) || empty($_SESSION['idUsuario'])) {
        sendResponse(false, "Usuario no autenticado", "Debe iniciar sesión", 401);
        return;
    }
    
    $userId = $_SESSION['idUsuario'];
    
    // Si se pasa un userId en el request y el usuario tiene permisos, puede editar otros perfiles
    if (isset($request['userId']) && !empty($request['userId'])) {
        // Validar permisos (solo administradores pueden editar otros perfiles)
        if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] >= 6) {
            $userId = filter_var($request['userId'], FILTER_VALIDATE_INT);
            if (!$userId) {
                sendResponse(false, "ID de usuario inválido", null, 400);
                return;
            }
        }
    }
    
    // Validar estructura de datos
    if (!isset($request['personal']) || !isset($request['preferencias'])) {
        sendResponse(false, "Datos incompletos", "Faltan secciones requeridas", 400);
        return;
    }
    
    // Validar que familia sea un array (puede estar vacío)
    if (!isset($request['familia']) || !is_array($request['familia'])) {
        $request['familia'] = [];
    }
    
    // Validar que incapacidades sea un array (puede estar vacío)
    if (!isset($request['incapacidades']) || !is_array($request['incapacidades'])) {
        $request['incapacidades'] = [];
    }
    
    // Validar que contratos sea un array (puede estar vacío)
    if (!isset($request['contratos']) || !is_array($request['contratos'])) {
        $request['contratos'] = [];
    }
    
    // Validar que categorias_licencia sea un array (puede estar vacío)
    if (!isset($request['categorias_licencia']) || !is_array($request['categorias_licencia'])) {
        $request['categorias_licencia'] = [];
    }
    
    // Preparar datos estructurados
    $data = [
        'personal' => $request['personal'],
        'preferencias' => $request['preferencias'],
        'familia' => $request['familia'],
        'incapacidades' => $request['incapacidades'],
        'contratos' => $request['contratos'],
        'categorias_licencia' => $request['categorias_licencia']
    ];
    
    // Llamar al repositorio para guardar
    $resultado = EmpleadoRepository::saveProfile($userId, $data);
    
    // Enviar respuesta
    if ($resultado['success']) {
        sendResponse(true, $resultado['message'], null, 200);
    } else {
        sendResponse(false, $resultado['message'], $resultado['error'], 500);
    }
}

/**
 * Obtiene el perfil extendido del empleado
 */
function obtenerPerfil() {
    // Validar que el usuario esté autenticado
    if (!isset($_SESSION['idUsuario']) || empty($_SESSION['idUsuario'])) {
        sendResponse(false, "Usuario no autenticado", "Debe iniciar sesión", 401);
        return;
    }
    
    $userId = $_SESSION['idUsuario'];
    
    // Si se pasa un ID por GET y el usuario tiene permisos, puede ver otros perfiles
    if (isset($_GET['userId']) && !empty($_GET['userId'])) {
        // Validar permisos (por ejemplo, solo administradores)
        if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] >= 6) {
            $userId = filter_var($_GET['userId'], FILTER_VALIDATE_INT);
            if (!$userId) {
                sendResponse(false, "ID de usuario inválido", null, 400);
                return;
            }
        }
    }
    
    // Obtener perfil del repositorio
    $perfil = EmpleadoRepository::getProfile($userId);
    
    if ($perfil !== null) {
        sendResponse(true, "Perfil obtenido", $perfil, 200);
    } else {
        sendResponse(false, "No se pudo obtener el perfil", null, 500);
    }
}

/**
 * Obtiene la lista de departamentos desde la base de datos
 */
function obtenerDepartamentos() {
    try {
        $departamentos = EmpleadoRepository::getDepartamentos();
        sendResponse(true, "Departamentos obtenidos", $departamentos, 200);
        
    } catch (Exception $e) {
        sendResponse(false, "Error al obtener departamentos", $e->getMessage(), 500);
    }
}

/**
 * Obtiene las ciudades/áreas de un departamento específico
 */
function obtenerCiudades() {
    try {
        $zoneId = $_GET['zone_id'] ?? null;
        
        if (!$zoneId) {
            sendResponse(false, "Falta el parámetro zone_id", null, 400);
            return;
        }
        
        $ciudades = EmpleadoRepository::getCiudades($zoneId);
        sendResponse(true, "Ciudades obtenidas", $ciudades, 200);
        
    } catch (Exception $e) {
        sendResponse(false, "Error al obtener ciudades", $e->getMessage(), 500);
    }
}

/**
 * Envía respuesta JSON estandarizada
 * @param bool $success
 * @param string $message
 * @param mixed $data
 * @param int $httpCode
 */
function sendResponse($success, $message, $data = null, $httpCode = 200) {
    http_response_code($httpCode);
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        if ($success) {
            $response['data'] = $data;
        } else {
            $response['error'] = $data;
        }
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
