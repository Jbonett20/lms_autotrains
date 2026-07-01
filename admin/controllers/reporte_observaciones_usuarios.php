<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once('../models/reporte_observaciones_usuarios.php');
@session_start();

// Verificar autenticación
if (!isset($_SESSION['idUsuario'])) {
    echo json_encode(['error' => true, 'message' => 'No autorizado']);
    exit();
}

// Verificar permisos de administrador
if (!isset($_SESSION['max_rol']) || $_SESSION['max_rol'] < 6) {
    echo json_encode(['error' => true, 'message' => 'Permisos insuficientes']);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$reporteModel = new ReporteObservacionesUsuarios();

/**
 * Limpiar cadenas problemáticas para JavaScript/jQuery
 */
function cleanString($str) {
    if (empty($str) || $str === 'N/A') {
        return $str;
    }
    
    // Escapar HTML y caracteres problemáticos para jQuery
    $cleaned = htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
    
    // Reemplazar caracteres que pueden causar problemas en selectores jQuery
    $cleaned = str_replace(['(', ')', '[', ']', '{', '}', '"', "'", '\\'], '', $cleaned);
    
    return $cleaned;
}

switch ($method) {
    case 'POST':
        $opcn = $_POST['opcn'] ?? '';
        $action = $_POST['action'] ?? '';
        
        // Manejar por 'opcn' (formato anterior)
        if (!empty($opcn)) {
            switch ($opcn) {
                case 'getObservaciones':
                    obtenerObservaciones($reporteModel);
                    break;
                case 'descargar':
                    descargarExcel($reporteModel);
                    break;
                case 'getEstadisticas':
                    obtenerEstadisticas($reporteModel);
                    break;
                default:
                    echo json_encode(['error' => true, 'message' => 'Acción no válida']);
            }
        }
        // Manejar por 'action' (nuevo formato)
        elseif (!empty($action)) {
            switch ($action) {
                case 'obtener_estadisticas':
                    obtenerEstadisticas($reporteModel);
                    break;
                default:
                    echo json_encode(['error' => true, 'message' => 'Acción no válida']);
            }
        } else {
            echo json_encode(['error' => true, 'message' => 'Parámetro de acción requerido']);
        }
        break;
    
    case 'GET':
        $action = $_GET['action'] ?? '';
        
        if ($action === 'getObservaciones') {
            obtenerObservaciones($reporteModel);
        } else {
            echo json_encode(['error' => true, 'message' => 'Acción no válida']);
        }
        break;
    
    default:
        echo json_encode(['error' => true, 'message' => 'Método no permitido']);
}

/**
 * Obtener observaciones con filtros y paginación
 */
function obtenerObservaciones($model) {
    try {
        // Debug: log de parámetros recibidos (remover en producción)
        error_log('Parámetros recibidos: ' . print_r($_REQUEST, true));
        
        // Parámetros de DataTable (versión antigua)
        $draw = intval($_REQUEST['sEcho'] ?? $_REQUEST['draw'] ?? 1);
        $start = intval($_REQUEST['iDisplayStart'] ?? $_REQUEST['start'] ?? 0);
        $length = intval($_REQUEST['iDisplayLength'] ?? $_REQUEST['length'] ?? 10);
        $searchValue = $_REQUEST['sSearch'] ?? $_REQUEST['search']['value'] ?? '';
        
        // Parámetros de ordenamiento (versión antigua)
        $orderColumn = intval($_REQUEST['iSortCol_0'] ?? $_REQUEST['order'][0]['column'] ?? 0);
        $orderDir = $_REQUEST['sSortDir_0'] ?? $_REQUEST['order'][0]['dir'] ?? 'asc';
        
        // Mapeo de columnas para ordenamiento (debe coincidir con el orden en JavaScript)
        $columns = [
            0 => 'u.identification',    // Identificación
            1 => 'u.first_name',       // Nombres
            2 => 'u.last_name',        // Apellidos
            3 => 'd.dealer',           // Dealer/Concesionario
            4 => 'h.headquarter',      // Sede
            5 => 'r.region',           // Región
            6 => 'u.status_id',        // Estado
            7 => 'o.fecha_creacion',   // Fecha Creación
            8 => 'creador.first_name', // Creado Por
            9 => 'o.observaciones'     // Observación
        ];
        
        $orderBy = $columns[$orderColumn] ?? 'o.fecha_creacion';
        
        // Obtener datos del modelo
        $resultado = $model->obtenerObservacionesConFiltros($start, $length, $searchValue, $orderBy, $orderDir);
        
        // Formatear datos para DataTable (orden debe coincidir con aoColumns)
        $data = [];
        foreach ($resultado['data'] as $row) {
            $statusBadge = $row['status_usuario'] == 1 
                ? '<span class="badge badge-success">Activo</span>' 
                : '<span class="badge badge-danger">Inactivo</span>';
            
            // Limpiar y escapar datos para evitar problemas con caracteres especiales
            $identification = cleanString($row['identification'] ?? 'N/A');
            $firstName = cleanString($row['first_name'] ?? 'N/A');
            $lastName = cleanString($row['last_name'] ?? 'N/A');
            $dealer = cleanString($row['dealer'] ?? 'N/A');
            $headquarter = cleanString($row['headquarter'] ?? 'N/A');
            $region = cleanString($row['region'] ?? 'N/A');
            $creadorNombre = cleanString(($row['creador_nombre'] ?? 'N/A') . ' ' . ($row['creador_apellido'] ?? ''));
            $observacion = cleanString($row['observaciones'] ?? '');
            
            // Orden: Identificación, Nombres, Apellidos, Dealer, Sede, Región, Estado, Fecha, Creador, Observación
            $data[] = [
                $identification,    // 0
                $firstName,         // 1
                $lastName,          // 2
                $dealer,            // 3
                $headquarter,       // 4
                $region,            // 5
                $statusBadge,       // 6
                $row['fecha_creacion'] ?? 'N/A', // 7
                $creadorNombre,     // 8
                $observacion        // 9
            ];
        }
        
        // Respuesta para DataTable (versión antigua)
        $response = [
            'sEcho' => $draw,
            'iTotalRecords' => $resultado['total'],
            'iTotalDisplayRecords' => $resultado['filtered'],
            'aaData' => $data
        ];
        
        echo json_encode($response);
        
    } catch (Exception $e) {
        echo json_encode([
            'sEcho' => $draw ?? 1,
            'iTotalRecords' => 0,
            'iTotalDisplayRecords' => 0,
            'aaData' => [],
            'error' => 'Error del sistema: ' . $e->getMessage()
        ]);
    }
}

/**
 * Descargar reporte en Excel
 */
function descargarExcel($model) {
    try {
        // Obtener todos los datos sin paginación
        $datos = $model->obtenerTodosLosDatos();
        
        if (empty($datos)) {
            header('Location: ../reporte_observaciones_usuarios.php?error=no_data');
            exit();
        }
        
        // Configurar headers para descarga de Excel
        $filename = 'reporte_observaciones_' . date('Y-m-d_H-i-s') . '.xls';
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Crear contenido del archivo Excel
        echo "<!DOCTYPE html>";
        echo "<html>";
        echo "<head>";
        echo "<meta charset='UTF-8'>";
        echo "<style>";
        echo "table { border-collapse: collapse; width: 100%; }";
        echo "th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }";
        echo "th { background-color: #bd272c; color: white; font-weight: bold; }";
        echo "</style>";
        echo "</head>";
        echo "<body>";
        
        echo "<h2>Reporte de Observaciones de Usuarios</h2>";
        echo "<p>Generado el: " . date('d/m/Y H:i:s') . "</p>";
        
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Identificación</th>";
        echo "<th>Nombres</th>";
        echo "<th>Apellidos</th>";
        echo "<th>Empresa</th>";
        echo "<th>Sede</th>";
        echo "<th>País</th>";
        echo "<th>Estado Usuario</th>";
        echo "<th>Fecha Observación</th>";
        echo "<th>Creado Por</th>";
        echo "<th>Observación</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        
        foreach ($datos as $row) {
            $status = $row['status_usuario'] == 1 ? 'Activo' : 'Inactivo';
            $creador = ($row['creador_nombre'] ?? 'N/A') . ' ' . ($row['creador_apellido'] ?? '');
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['identification'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['first_name'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['last_name'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['dealer'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['headquarter'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['region'] ?? 'N/A') . "</td>";
            echo "<td>" . $status . "</td>";
            echo "<td>" . ($row['fecha_creacion'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($creador) . "</td>";
            echo "<td>" . htmlspecialchars($row['observaciones'] ?? 'N/A') . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
        echo "</body>";
        echo "</html>";
        
        exit();
        
    } catch (Exception $e) {
        header('Location: ../reporte_observaciones_usuarios.php?error=' . urlencode($e->getMessage()));
        exit();
    }
}

/**
 * Obtener estadísticas generales
 */
function obtenerEstadisticas($model) {
    try {
        $estadisticas = $model->obtenerEstadisticas();
        
        // Formatear respuesta para JavaScript
        echo json_encode([
            'success' => true,
            'data' => [
                'total_observaciones' => $estadisticas['total_observaciones'] ?? 0,
                'usuarios_con_observaciones' => $estadisticas['usuarios_con_observaciones'] ?? 0
            ]
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => true,
            'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
        ]);
    }
}
?>