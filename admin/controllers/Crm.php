<?php
/**
 * Controlador CRM - Compatible con DataTables API antigua
 */

header('Content-Type: application/json; charset=utf-8');

// Incluir el modelo
require_once('../models/Crm.php');

/**
 * Clase CrmController - Compatible con DataTables versión antigua
 */
class CrmController {
    
    public function procesarPeticion() {
        try {
            // Detectar si viene por GET (API antigua) o POST (API nueva)
            $accion = $_POST['accion'] ?? $_GET['accion'] ?? $_GET['action'] ?? '';
            
            switch ($accion) {
                case 'listar':
                case 'getElementsAjax':
                    $this->listarLegacy();
                    break;
                    
                case 'guardar':
                    $this->guardar();
                    break;
                    
                case 'eliminar':
                    $this->eliminar();
                    break;
                    
                case 'consultarPorId':
                    $this->consultarPorId();
                    break;
                    
                default:
                    $this->responderError('Acción no válida');
                    break;
            }
            
        } catch (Exception $e) {
            $this->responderError('Error en el servidor: ' . $e->getMessage());
        }
    }
    
    /**
     * Listar registros - Compatible con API antigua de DataTables
     */
    private function listarLegacy() {
        // Capturar parámetros de API antigua
        $sEcho = intval($_GET['sEcho'] ?? $_POST['sEcho'] ?? 1);
        $iDisplayStart = intval($_GET['iDisplayStart'] ?? $_POST['iDisplayStart'] ?? 0);
        $iDisplayLength = intval($_GET['iDisplayLength'] ?? $_POST['iDisplayLength'] ?? 10);
        $sSearch = $_GET['sSearch'] ?? $_POST['sSearch'] ?? '';
        $iSortCol = intval($_GET['iSortCol_0'] ?? $_POST['iSortCol_0'] ?? 0);
        $sSortDir = $_GET['sSortDir_0'] ?? $_POST['sSortDir_0'] ?? 'DESC';
        
        // Convertir parámetros a formato del modelo
        $params = [
            'draw' => $sEcho,
            'start' => $iDisplayStart,
            'length' => $iDisplayLength,
            'search' => [
                'value' => $sSearch
            ],
            'order' => [
                [
                    'column' => $iSortCol,
                    'dir' => $sSortDir
                ]
            ]
        ];
        
        $resultado = Crm::listarParaDataTable($params);
        
        if ($resultado['error']) {
            // Respuesta con error en formato legacy
            echo json_encode([
                'sEcho' => $sEcho,
                'iTotalRecords' => 0,
                'iTotalDisplayRecords' => 0,
                'aaData' => [],
                'error' => $resultado['mensaje']
            ]);
        } else {
            // Respuesta exitosa en formato legacy
            echo json_encode([
                'sEcho' => $sEcho,
                'iTotalRecords' => $resultado['recordsTotal'],
                'iTotalDisplayRecords' => $resultado['recordsFiltered'],
                'aaData' => $resultado['data']
            ]);
        }
    }
    
    /**
     * Guardar (crear o actualizar) un registro
     */
    private function guardar() {
        $crmid = intval($_POST['crmid'] ?? 0);
        
        $data = [
            'nombre' => $_POST['nombre'] ?? '',
            'empresa' => $_POST['empresa'] ?? '',
            'correo' => $_POST['correo'] ?? '',
            'ciudad' => $_POST['ciudad'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'mediocontacto' => $_POST['mediocontacto'] ?? '',
            'estadoseguimiento' => $_POST['estadoseguimiento'] ?? 'Nuevo',
            'responsable' => $_POST['responsable'] ?? '',
            'fechaproxcontacto' => $_POST['fechaproxcontacto'] ?? '',
            'prioridad' => $_POST['prioridad'] ?? 'Media',
            'notas' => $_POST['notas'] ?? ''
        ];
        
        if ($crmid > 0) {
            // Actualizar registro existente
            $resultado = Crm::actualizar($crmid, $data);
        } else {
            // Crear nuevo registro
            $resultado = Crm::crear($data);
        }
        
        echo json_encode($resultado);
    }
    
    /**
     * Eliminar un registro
     */
    private function eliminar() {
        $crmid = intval($_POST['crmid'] ?? 0);
        
        if ($crmid <= 0) {
            $this->responderError('ID no válido');
            return;
        }
        
        $resultado = Crm::eliminar($crmid);
        echo json_encode($resultado);
    }
    
    /**
     * Consultar un registro por ID
     */
    private function consultarPorId() {
        $crmid = intval($_POST['crmid'] ?? $_GET['crmid'] ?? 0);
        
        if ($crmid <= 0) {
            $this->responderError('ID no válido');
            return;
        }
        
        $resultado = Crm::obtenerPorId($crmid);
        echo json_encode($resultado);
    }
    
    /**
     * Responder con un mensaje de error
     */
    private function responderError($mensaje) {
        echo json_encode([
            'error' => true,
            'mensaje' => $mensaje,
            'icono' => 'error'
        ]);
    }
}

// Instanciar y procesar la petición
$controller = new CrmController();
$controller->procesarPeticion();
?>
