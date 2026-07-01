<?php
/**
 * FileUploadController
 * Controlador para manejar la carga de archivos del perfil extendido
 * (Cédula, Pasaporte, etc.)
 * 
 * TODO: Integrar con el formulario principal cuando esté listo
 */

header("Content-Type: application/json; charset=utf-8");

// Incluir configuración de base de datos
require_once('../../config/init_db.php');

session_start();

// Validar que el usuario esté autenticado
if (!isset($_SESSION['idUsuario']) || empty($_SESSION['idUsuario'])) {
    sendResponse(false, "Usuario no autenticado", 401);
    exit;
}

$userId = $_SESSION['idUsuario'];

// Si se pasa un userId y el usuario tiene permisos, puede subir archivos para otro usuario
// Verificar tanto en POST (para uploads) como en GET (para eliminaciones)
$targetUserIdParam = null;
if (isset($_POST['userId']) && !empty($_POST['userId'])) {
    $targetUserIdParam = $_POST['userId'];
} elseif (isset($_GET['userId']) && !empty($_GET['userId'])) {
    $targetUserIdParam = $_GET['userId'];
}

if ($targetUserIdParam !== null) {
    // Validar permisos (solo administradores)
    if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] >= 6) {
        $targetUserId = filter_var($targetUserIdParam, FILTER_VALIDATE_INT);
        if ($targetUserId) {
            $userId = $targetUserId;
        }
    }
}

// Configuración de uploads
define('UPLOAD_DIR', '../../assets/empleados/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf']);

/**
 * Procesar upload de archivo
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $tipoDocumento = $_POST['tipo'] ?? '';
    
    // Tipos permitidos expandidos
    $tiposPermitidos = [
        'cedula', 'pasaporte', 'tratamiento_datos', 'reglamento_trabajo', 'licencia'
    ];
    
    // También permitir tipos dinámicos para incapacidades y contratos
    if (strpos($tipoDocumento, 'incapacidad_') === 0 || strpos($tipoDocumento, 'contrato_') === 0) {
        // Es válido
    } elseif (!in_array($tipoDocumento, $tiposPermitidos)) {
        sendResponse(false, "Tipo de documento inválido", 400);
        exit;
    }
    
    // Validar que se haya subido un archivo
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] === UPLOAD_ERR_NO_FILE) {
        sendResponse(false, "No se ha seleccionado ningún archivo", 400);
        exit;
    }
    
    $file = $_FILES['archivo'];
    
    // Validar errores de upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMsg = getUploadErrorMessage($file['error']);
        sendResponse(false, "Error al subir el archivo: $errorMsg", 400);
        exit;
    }
    
    // Validar tamaño
    if ($file['size'] > MAX_FILE_SIZE) {
        sendResponse(false, "El archivo es muy grande. Máximo 5MB", 400);
        exit;
    }
    
    // Validar tipo MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_TYPES)) {
        sendResponse(false, "Tipo de archivo no permitido. Solo JPG, PNG o PDF", 400);
        exit;
    }
    
    // Crear directorio si no existe
    $userDir = UPLOAD_DIR . $userId . '/';
    if (!file_exists($userDir)) {
        if (!mkdir($userDir, 0755, true)) {
            sendResponse(false, "Error al crear directorio de usuario", 500);
            exit;
        }
    }
    
    // Generar nombre único para el archivo
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nombreArchivo = $tipoDocumento . '_' . $userId . '_' . time() . '.' . $extension;
    $rutaDestino = $userDir . $nombreArchivo;
    
    // Eliminar archivo anterior si existe (para evitar acumulación)
    $pattern = $userDir . $tipoDocumento . '_' . $userId . '_*';
    foreach (glob($pattern) as $oldFile) {
        @unlink($oldFile);
    }
    
    // Mover archivo subido
    if (move_uploaded_file($file['tmp_name'], $rutaDestino)) {
        
        // Actualizar BD con la ruta del archivo (solo para ciertos tipos)
        $rutaRelativa = 'assets/empleados/' . $userId . '/' . $nombreArchivo;
        
        // Solo actualizar BD para documentos principales (no incapacidades ni contratos individuales)
        if (in_array($tipoDocumento, ['cedula', 'pasaporte', 'tratamiento_datos', 'reglamento_trabajo'])) {
            $actualizado = actualizarRutaArchivo($userId, $tipoDocumento, $rutaRelativa);
            
            if (!$actualizado) {
                @unlink($rutaDestino);
                sendResponse(false, "Error al actualizar la base de datos", 500);
                exit;
            }
        }
        
        sendResponse(true, "Archivo subido correctamente", 200, [
            'ruta' => $rutaRelativa,
            'nombre' => $nombreArchivo
        ]);
        
    } else {
        sendResponse(false, "Error al guardar el archivo", 500);
    }
}

/**
 * Manejar eliminación de archivos (DELETE)
 */
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $tipo = $_GET['tipo'] ?? '';
    
    // Validar tipo de documento
    if (!in_array($tipo, ['cedula', 'pasaporte', 'tratamiento_datos', 'reglamento_trabajo', 'licencia'])) {
        sendResponse(false, "Tipo de documento inválido", 400);
        exit;
    }
    
    try {
        // Mapeo de tipos a campos de BD
        $mapaCampos = [
            'cedula' => 'rutafotocedula',
            'pasaporte' => 'rutafotopasaporte',
            'tratamiento_datos' => 'tratamiento_datos',
            'reglamento_trabajo' => 'reglamento_trabajo',
            'licencia' => 'rutafotolicencia'
        ];
        
        // Si se elimina la licencia, también eliminar categorías asociadas
        if ($tipo === 'licencia') {
            DB::delete('ludus_empleados_categorias_licencia', "usuarioid=%i", $userId);
        }
        
        $campo = $mapaCampos[$tipo] ?? null;
        
        if (!$campo) {
            sendResponse(false, "Campo no encontrado", 400);
            exit;
        }
        
        // Obtener ruta actual del archivo
        $registro = DB::queryFirstRow(
            "SELECT $campo FROM ludus_empleados_datos WHERE usuarioid = %i", 
            $userId
        );
        
        if ($registro && !empty($registro[$campo])) {
            $rutaArchivo = '../../' . $registro[$campo];
            
            // Eliminar archivo físico si existe
            if (file_exists($rutaArchivo)) {
                @unlink($rutaArchivo);
            }
            
            // Actualizar BD (limpiar ruta)
            DB::update(
                'ludus_empleados_datos',
                [$campo => null],
                "usuarioid=%i",
                $userId
            );
            
            sendResponse(true, "Archivo eliminado correctamente", 200);
        } else {
            sendResponse(false, "No hay archivo para eliminar", 404);
        }
        
    } catch (Exception $e) {
        error_log("Error al eliminar archivo: " . $e->getMessage());
        sendResponse(false, "Error al eliminar el archivo", 500);
    }
    exit;
}

/**
 * Actualizar la ruta del archivo en la BD
 */
function actualizarRutaArchivo($userId, $tipo, $ruta) {
    try {
        // Mapeo de tipos a campos de BD
        $mapaCampos = [
            'cedula' => 'rutafotocedula',
            'pasaporte' => 'rutafotopasaporte',
            'tratamiento_datos' => 'tratamiento_datos',
            'reglamento_trabajo' => 'reglamento_trabajo',
            'licencia' => 'rutafotolicencia'
        ];
        
        $campo = $mapaCampos[$tipo] ?? null;
        
        if (!$campo) {
            error_log("Tipo de documento no reconocido: $tipo");
            return false;
        }
        
        // Verificar si existe registro
        $existente = DB::queryFirstRow(
            "SELECT usuarioid FROM ludus_empleados_datos WHERE usuarioid = %i", 
            $userId
        );
        
        if ($existente) {
            // UPDATE
            DB::update(
                'ludus_empleados_datos',
                [$campo => $ruta],
                "usuarioid=%i",
                $userId
            );
        } else {
            // INSERT (crear registro básico)
            DB::insert('ludus_empleados_datos', [
                'usuarioid' => $userId,
                $campo => $ruta
            ]);
        }
        
        return true;
        
    } catch (Exception $e) {
        error_log("Error al actualizar ruta de archivo: " . $e->getMessage());
        return false;
    }
}

/**
 * Obtener mensaje de error de upload
 */
function getUploadErrorMessage($errorCode) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'El archivo excede el tamaño máximo permitido',
        UPLOAD_ERR_FORM_SIZE => 'El archivo excede el tamaño del formulario',
        UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
        UPLOAD_ERR_NO_FILE => 'No se subió ningún archivo',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal',
        UPLOAD_ERR_CANT_WRITE => 'Error al escribir en disco',
        UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la carga'
    ];
    
    return $errors[$errorCode] ?? 'Error desconocido';
}

/**
 * Enviar respuesta JSON
 */
function sendResponse($success, $message, $httpCode = 200, $data = null) {
    http_response_code($httpCode);
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
}
