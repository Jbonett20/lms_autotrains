<?php
include_once('../../config/config.php');

class ReporteObservacionesUsuarios {

    /**
     * Obtener observaciones con filtros, paginación y ordenamiento
     */
    public function obtenerObservacionesConFiltros($start = 0, $length = 10, $search = '', $orderBy = 'o.fecha_creacion', $orderDir = 'desc') {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            // Query base con todos los JOINs necesarios
            $baseQuery = "FROM ludus_obser_user o 
                         INNER JOIN ludus_users u ON o.usuarioid = u.user_id
                         LEFT JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id
                         LEFT JOIN ludus_dealers d ON h.dealer_id = d.dealer_id
                         LEFT JOIN ludus_region r ON u.pais = r.region_id
                         LEFT JOIN ludus_users creador ON o.creador_id = creador.user_id
                         WHERE o.status_id = 1"; // Solo observaciones activas
            
            // Construir condición de búsqueda
            $searchCondition = '';
            if (!empty($search)) {
                $searchCondition = " AND (
                    u.identification LIKE '%$search%' OR
                    u.first_name LIKE '%$search%' OR
                    u.last_name LIKE '%$search%' OR
                    d.dealer LIKE '%$search%' OR
                    h.headquarter LIKE '%$search%' OR
                    r.region LIKE '%$search%' OR
                    o.observaciones LIKE '%$search%' OR
                    creador.first_name LIKE '%$search%' OR
                    creador.last_name LIKE '%$search%'
                )";
            }
            
            // Validar dirección de ordenamiento
            $orderDir = strtoupper($orderDir) === 'DESC' ? 'DESC' : 'ASC';
            
            // Query para contar total de registros (sin filtros)
            $totalQuery = "SELECT COUNT(*) as total " . $baseQuery;
            $totalResult = $DataBase_Class->SQL_SelectRows($totalQuery);
            $totalRecords = $totalResult['total'] ?? 0;
            
            // Query para contar registros filtrados
            $filteredQuery = "SELECT COUNT(*) as total " . $baseQuery . $searchCondition;
            $filteredResult = $DataBase_Class->SQL_SelectRows($filteredQuery);
            $filteredRecords = $filteredResult['total'] ?? 0;
            
            // Query principal para obtener datos
            $dataQuery = "SELECT 
                o.id_obser,
                o.observaciones,
                DATE_FORMAT(o.fecha_creacion, '%d/%m/%Y %H:%i') as fecha_creacion,
                u.user_id,
                u.identification,
                u.first_name,
                u.last_name,
                u.status_id as status_usuario,
                d.dealer,
                h.headquarter,
                r.region,
                creador.first_name as creador_nombre,
                creador.last_name as creador_apellido
                " . $baseQuery . $searchCondition . "
                ORDER BY $orderBy $orderDir
                LIMIT $start, $length";
            
            $data = $DataBase_Class->SQL_SelectMultipleRows($dataQuery);
            
            unset($DataBase_Class);
            
            return [
                'data' => $data ?: [],
                'total' => intval($totalRecords),
                'filtered' => intval($filteredRecords)
            ];
            
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al obtener observaciones: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener todos los datos para exportar a Excel
     */
    public function obtenerTodosLosDatos() {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query = "SELECT 
                o.id_obser,
                o.observaciones,
                DATE_FORMAT(o.fecha_creacion, '%d/%m/%Y %H:%i') as fecha_creacion,
                u.user_id,
                u.identification,
                u.first_name,
                u.last_name,
                u.status_id as status_usuario,
                d.dealer,
                h.headquarter,
                r.region,
                creador.first_name as creador_nombre,
                creador.last_name as creador_apellido
                FROM ludus_obser_user o 
                INNER JOIN ludus_users u ON o.usuarioid = u.user_id
                LEFT JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id
                LEFT JOIN ludus_dealers d ON h.dealer_id = d.dealer_id
                LEFT JOIN ludus_region r ON u.pais = r.region_id
                LEFT JOIN ludus_users creador ON o.creador_id = creador.user_id
                WHERE o.status_id = 1
                ORDER BY o.fecha_creacion DESC";
            
            $data = $DataBase_Class->SQL_SelectMultipleRows($query);
            
            unset($DataBase_Class);
            return $data ?: [];
            
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al obtener todos los datos: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener estadísticas generales
     */
    public function obtenerEstadisticas() {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            // Total de observaciones activas
            $totalQuery = "SELECT COUNT(*) as total FROM ludus_obser_user WHERE status_id = 1";
            $totalResult = $DataBase_Class->SQL_SelectRows($totalQuery);
            
            // Usuarios con observaciones
            $usuariosQuery = "SELECT COUNT(DISTINCT usuarioid) as usuarios 
                            FROM ludus_obser_user WHERE status_id = 1";
            $usuariosResult = $DataBase_Class->SQL_SelectRows($usuariosQuery);
            
            // Observaciones por mes actual
            $mesActualQuery = "SELECT COUNT(*) as mes_actual 
                             FROM ludus_obser_user 
                             WHERE status_id = 1 
                             AND MONTH(fecha_creacion) = MONTH(CURRENT_DATE()) 
                             AND YEAR(fecha_creacion) = YEAR(CURRENT_DATE())";
            $mesActualResult = $DataBase_Class->SQL_SelectRows($mesActualQuery);
            
            unset($DataBase_Class);
            
            return [
                'total_observaciones' => intval($totalResult['total'] ?? 0),
                'usuarios_con_observaciones' => intval($usuariosResult['usuarios'] ?? 0),
                'observaciones_mes_actual' => intval($mesActualResult['mes_actual'] ?? 0)
            ];
            
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al obtener estadísticas: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener top usuarios con más observaciones
     */
    public function obtenerTopUsuarios($limit = 5) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query = "SELECT 
                u.identification,
                u.first_name,
                u.last_name,
                COUNT(o.id_obser) as total_observaciones
                FROM ludus_obser_user o 
                INNER JOIN ludus_users u ON o.usuarioid = u.user_id
                WHERE o.status_id = 1
                GROUP BY o.usuarioid
                ORDER BY total_observaciones DESC
                LIMIT $limit";
            
            $data = $DataBase_Class->SQL_SelectMultipleRows($query);
            
            unset($DataBase_Class);
            return $data ?: [];
            
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al obtener top usuarios: " . $e->getMessage());
        }
    }
}
?>