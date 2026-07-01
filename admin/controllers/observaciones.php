<?php
include_once('../models/observaciones.php');
@session_start();

// Verificar autenticación
if (!isset($_SESSION['idUsuario'])) {
    echo json_encode(['error' => true, 'message' => 'No autorizado']);
    exit();
}

// Instanciar el modelo
$observacionesModel = new Observaciones();

// Manejar peticiones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'crear':
            crearObservacion($observacionesModel);
            break;
        case 'listar':
            listarObservaciones($observacionesModel);
            break;
        case 'eliminar':
            eliminarObservacion($observacionesModel);
            break;
        default:
            echo json_encode(['error' => true, 'message' => 'Acción no válida']);
            break;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    if ($action === 'listar') {
        listarObservaciones($observacionesModel);
    } else {
        echo json_encode(['error' => true, 'message' => 'Acción no válida']);
    }
}

/**
 * Crear una nueva observación
 */
function crearObservacion($model) {
    try {
        // Obtener y validar datos
        $usuarioId = intval($_POST['usuario_id'] ?? 0);
        $observacion = trim($_POST['observacion'] ?? '');
        $creadorId = $_SESSION['idUsuario'];
        
        // Validaciones básicas
        if ($usuarioId <= 0) {
            echo json_encode(['error' => true, 'message' => 'ID de usuario no válido']);
            return;
        }
        
        // Validar contenido de la observación
        $erroresValidacion = Observaciones::validarDatos($observacion);
        if (!empty($erroresValidacion)) {
            echo json_encode(['error' => true, 'message' => implode(', ', $erroresValidacion)]);
            return;
        }
        
        // Crear observación usando el modelo
        $observacionCreada = $model->crear($usuarioId, $observacion, $creadorId);
        
        if ($observacionCreada) {
            echo json_encode([
                'error' => false, 
                'message' => 'Observación creada exitosamente',
                'observacion' => $observacionCreada
            ]);
        } else {
            echo json_encode(['error' => true, 'message' => 'Error al crear la observación']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['error' => true, 'message' => 'Error del sistema: ' . $e->getMessage()]);
    }
}

/**
 * Listar observaciones de un usuario
 */
function listarObservaciones($model) {
    try {
        // Obtener ID del usuario
        $usuarioId = intval($_GET['usuario_id'] ?? $_POST['usuario_id'] ?? 0);
        
        if ($usuarioId <= 0) {
            echo json_encode(['error' => true, 'message' => 'ID de usuario no válido']);
            return;
        }
        
        // Obtener observaciones usando el modelo
        $observaciones = $model->listarPorUsuario($usuarioId);
        
        echo json_encode([
            'error' => false, 
            'observaciones' => $observaciones,
            'total' => count($observaciones)
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['error' => true, 'message' => 'Error del sistema: ' . $e->getMessage()]);
    }
}

/**
 * Eliminar una observación
 */
function eliminarObservacion($model) {
    try {
        // Obtener ID de la observación y del editor
        $observacionId = intval($_POST['observacion_id'] ?? 0);
        $editorId = $_SESSION['idUsuario'];
        
        if ($observacionId <= 0) {
            echo json_encode(['error' => true, 'message' => 'ID de observación no válido']);
            return;
        }
        
        // Verificar que la observación existe
        if (!$model->existe($observacionId)) {
            echo json_encode(['error' => true, 'message' => 'La observación no existe o ya fue eliminada']);
            return;
        }
        
        // Eliminar observación usando el modelo (incluye editor_id)
        $eliminada = $model->eliminar($observacionId, $editorId);
        
        if ($eliminada) {
            echo json_encode([
                'error' => false, 
                'message' => 'Observación eliminada exitosamente'
            ]);
        } else {
            echo json_encode(['error' => true, 'message' => 'No se pudo eliminar la observación']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['error' => true, 'message' => 'Error del sistema: ' . $e->getMessage()]);
    }
}
?>