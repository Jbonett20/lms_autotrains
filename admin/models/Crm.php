<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require "../../config/init_db.php";
DB::$error_handler = false;
DB::$throw_exception_on_error = true;

/**
 * Clase Crm - Modelo para gestión de contactos CRM
 * Implementa patrón Repository y Single Responsibility Principle
 */
class Crm {
    
    /**
     * Obtiene todos los registros con soporte para DataTables server-side
     * @param array $params Parámetros de DataTables (draw, start, length, search, order)
     * @return array Datos formateados para DataTables
     */
    public static function listarParaDataTable($params) {
        $res = [
            'error' => false,
            'mensaje' => '',
            'data' => [],
            'recordsTotal' => 0,
            'recordsFiltered' => 0
        ];

        try {
            // Parámetros de paginación
            $start = intval($params['start'] ?? 0);
            $length = intval($params['length'] ?? 10);
            $searchValue = $params['search']['value'] ?? '';
            $orderColumn = intval($params['order'][0]['column'] ?? 0);
            $orderDir = strtoupper($params['order'][0]['dir'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

            // Mapeo de columnas para ordenamiento
            $columns = [
                0 => 'crmid',
                1 => 'nombre',
                2 => 'empresa',
                3 => 'correo',
                4 => 'ciudad',
                5 => 'telefono',
                6 => 'mediocontacto',
                7 => 'estadoseguimiento',
                8 => 'responsable',
                9 => 'fechaproxcontacto',
                10 => 'prioridad',
                11 => 'fechacreacion'
            ];

            $orderBy = $columns[$orderColumn] ?? 'crmid';

            // Total de registros sin filtrar (solo activos)
            $totalQuery = DB::queryFirstRow("SELECT COUNT(*) as total FROM ludus_crm WHERE estadoid = 1");
            $res['recordsTotal'] = intval($totalQuery['total']);

            // Construir consulta con filtro de búsqueda (solo registros activos)
            $whereClause = ' WHERE estadoid = 1';
            $params = [];
            
            if (!empty($searchValue)) {
                $whereClause .= " AND (nombre LIKE %ss OR empresa LIKE %ss OR correo LIKE %ss 
                                 OR ciudad LIKE %ss OR telefono LIKE %ss OR responsable LIKE %ss 
                                 OR estadoseguimiento LIKE %ss)";
                $params = array_fill(0, 7, $searchValue);
            }

            // Total de registros filtrados (solo activos)
            if (!empty($params)) {
                $filteredQuery = DB::queryFirstRow("SELECT COUNT(*) as total FROM ludus_crm" . $whereClause, ...$params);
                $res['recordsFiltered'] = intval($filteredQuery['total']);
            } else {
                $res['recordsFiltered'] = $res['recordsTotal'];
            }

           
            $query = "SELECT crmid, nombre, empresa, correo, ciudad, telefono, mediocontacto, estadoseguimiento, responsable, fechaproxcontacto, prioridad, notas, fechacreacion, fechaedicion FROM ludus_crm" . $whereClause . " ORDER BY {$orderBy} {$orderDir} LIMIT %i, %i";

            try {
                $data = []; 
                if (!empty($whereClause)) {
                    $params[] = $start;
                    $params[] = $length;
                    
                    $data = DB::query($query, ...$params);
                } else {
                    $data = DB::query($query, $start, $length);
                }
                
            } catch (Exception $e) {
                throw $e;
            }
            
            $res['data'] = $data ?? [];
            $res['mensaje'] = 'Datos obtenidos correctamente';

        } catch (MeekroDBException $e) {
            $res['error'] = true;
            $res['mensaje'] = 'Error al obtener los datos: ' . $e->getMessage();
            $res['data'] = [];
        }

        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        DB::disconnect();
        
        return $res;
    }

    /**
     * Crear un nuevo registro de contacto CRM
     * @param array $data Datos del contacto
     * @return array Resultado de la operación
     */
    public static function crear($data) {
        $res = [
            'error' => false,
            'mensaje' => '',
            'data' => null,
            'icono' => 'success'
        ];

        try {
            // Validación: verificar campos obligatorios
            if (empty($data['nombre']) || empty($data['correo'])) {
                $res['error'] = true;
                $res['mensaje'] = 'Los campos Nombre y Correo son obligatorios';
                $res['icono'] = 'warning';
                return $res;
            }

            // Validación: verificar duplicado por correo (solo en registros activos)
            $existente = DB::queryFirstRow("SELECT crmid FROM ludus_crm WHERE correo = %s AND estadoid = 1", $data['correo']);
            
            if ($existente) {
                $res['error'] = true;
                $res['mensaje'] = 'El correo electrónico ya está registrado en el sistema';
                $res['icono'] = 'warning';
                return $res;
            }

            // Insertar nuevo registro (activo por defecto)
            DB::insert('ludus_crm', [
                'estadoid' => 1,
                'nombre' => $data['nombre'],
                'empresa' => $data['empresa'] ?? '',
                'correo' => $data['correo'],
                'ciudad' => $data['ciudad'] ?? '',
                'telefono' => $data['telefono'] ?? '',
                'mediocontacto' => $data['mediocontacto'] ?? '',
                'estadoseguimiento' => $data['estadoseguimiento'] ?? 'Nuevo',
                'responsable' => $data['responsable'] ?? '',
                'fechaproxcontacto' => !empty($data['fechaproxcontacto']) ? $data['fechaproxcontacto'] : null,
                'prioridad' => $data['prioridad'] ?? 'Media',
                'notas' => $data['notas'] ?? '',
                'fechacreacion' => date('Y-m-d H:i:s'),
                'fechaedicion' => date('Y-m-d H:i:s')
            ]);

            $res['data'] = DB::insertId();
            $res['mensaje'] = 'Contacto creado exitosamente';
            $res['icono'] = 'success';

        } catch (MeekroDBException $e) {
            $res['error'] = true;
            $res['mensaje'] = 'Error al crear el contacto: ' . $e->getMessage();
            $res['icono'] = 'error';
        }

        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        DB::disconnect();
        
        return $res;
    }

    /**
     * Actualizar un registro existente
     * @param int $id ID del registro
     * @param array $data Datos actualizados
     * @return array Resultado de la operación
     */
    public static function actualizar($id, $data) {
        $res = [
            'error' => false,
            'mensaje' => '',
            'data' => null,
            'icono' => 'success'
        ];

        try {
            // Validación: verificar campos obligatorios
            if (empty($data['nombre']) || empty($data['correo'])) {
                $res['error'] = true;
                $res['mensaje'] = 'Los campos Nombre y Correo son obligatorios';
                $res['icono'] = 'warning';
                return $res;
            }

            // Validación: verificar duplicado por correo (excluyendo el registro actual, solo activos)
            $existente = DB::queryFirstRow("SELECT crmid FROM ludus_crm WHERE correo = %s AND crmid != %i AND estadoid = 1", 
                                          $data['correo'], $id);
            
            if ($existente) {
                $res['error'] = true;
                $res['mensaje'] = 'El correo electrónico ya está registrado en otro contacto';
                $res['icono'] = 'warning';
                return $res;
            }

            // Actualizar registro
            DB::update('ludus_crm', [
                'nombre' => $data['nombre'],
                'empresa' => $data['empresa'] ?? '',
                'correo' => $data['correo'],
                'ciudad' => $data['ciudad'] ?? '',
                'telefono' => $data['telefono'] ?? '',
                'mediocontacto' => $data['mediocontacto'] ?? '',
                'estadoseguimiento' => $data['estadoseguimiento'] ?? 'Nuevo',
                'responsable' => $data['responsable'] ?? '',
                'fechaproxcontacto' => !empty($data['fechaproxcontacto']) ? $data['fechaproxcontacto'] : null,
                'prioridad' => $data['prioridad'] ?? 'Media',
                'notas' => $data['notas'] ?? '',
                'fechaedicion' => date('Y-m-d H:i:s')
            ], "crmid = %i", $id);

            $res['mensaje'] = 'Contacto actualizado exitosamente';
            $res['icono'] = 'success';

        } catch (MeekroDBException $e) {
            $res['error'] = true;
            $res['mensaje'] = 'Error al actualizar el contacto: ' . $e->getMessage();
            $res['icono'] = 'error';
        }

        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        DB::disconnect();
        
        return $res;
    }

    /**
     * Eliminar un registro (Soft Delete)
     * @param int $id ID del registro a eliminar
     * @return array Resultado de la operación
     */
    public static function eliminar($id) {
        $res = [
            'error' => false,
            'mensaje' => '',
            'data' => null,
            'icono' => 'success'
        ];

        try {
            // Verificar si el registro existe y está activo
            $existe = DB::queryFirstRow("SELECT crmid FROM ludus_crm WHERE crmid = %i AND estadoid = 1", $id);
            
            if (!$existe) {
                $res['error'] = true;
                $res['mensaje'] = 'El contacto no existe o ya fue eliminado';
                $res['icono'] = 'warning';
                return $res;
            }

            // Soft Delete: marcar como eliminado en lugar de borrar físicamente
            DB::update('ludus_crm', [
                'estadoid' => 0,
                'fechaedicion' => date('Y-m-d H:i:s')
            ], "crmid = %i", $id);

            $res['mensaje'] = 'Contacto eliminado exitosamente';
            $res['icono'] = 'success';

        } catch (MeekroDBException $e) {
            $res['error'] = true;
            $res['mensaje'] = 'Error al eliminar el contacto: ' . $e->getMessage();
            $res['icono'] = 'error';
        }

        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        DB::disconnect();
        
        return $res;
    }

    /**
     * Obtener un registro por ID
     * @param int $id ID del registro
     * @return array Resultado de la operación
     */
    public static function obtenerPorId($id) {
        $res = [
            'error' => false,
            'mensaje' => '',
            'data' => null,
            'icono' => 'success'
        ];

        try {
            $data = DB::queryFirstRow("SELECT crmid, nombre, empresa, correo, ciudad, telefono, mediocontacto, 
                                       estadoseguimiento, responsable, fechaproxcontacto, 
                                       prioridad, notas, fechacreacion, fechaedicion
                                       FROM ludus_crm WHERE crmid = %i AND estadoid = 1", $id);
            
            if (!$data) {
                $res['error'] = true;
                $res['mensaje'] = 'Contacto no encontrado o fue eliminado';
                $res['icono'] = 'warning';
            } else {
                $res['data'] = $data;
                $res['mensaje'] = 'Contacto obtenido correctamente';
            }

        } catch (MeekroDBException $e) {
            $res['error'] = true;
            $res['mensaje'] = 'Error al obtener el contacto: ' . $e->getMessage();
            $res['icono'] = 'error';
        }

        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        DB::disconnect();
        
        return $res;
    }
}
