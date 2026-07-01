<?php
include_once('../../config/config.php');

class Observaciones {

    /**
     * Crear una nueva observación
     */
    public function crear($usuarioId, $observacion, $creadorId) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query_sql = "INSERT INTO ludus_obser_user (usuarioid, observaciones, status_id, creador_id) 
                         VALUES ($usuarioId, '$observacion', 1, $creadorId)";
            
            $observacionId = $DataBase_Class->SQL_Insert($query_sql);
            
            if ($observacionId > 0) {
                // Obtener los datos completos de la observación creada
                $observacionCreada = $this->obtenerPorId($observacionId, $creadorId);
                unset($DataBase_Class);
                return $observacionCreada;
            } else {
                unset($DataBase_Class);
                return false;
            }
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al crear observación: " . $e->getMessage());
        }
    }

    /**
     * Obtener observación por ID con datos del creador
     */
    public function obtenerPorId($observacionId, $creadorId) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query_sql = "SELECT o.id_obser, o.usuarioid, o.observaciones, o.status_id, o.creador_id,
                         DATE_FORMAT(o.fecha_creacion, '%d/%m/%Y %H:%i') as fecha_creacion,
                         u.first_name, u.last_name
                         FROM ludus_obser_user o 
                         LEFT JOIN ludus_users u ON o.creador_id = u.user_id
                         WHERE o.id_obser = $observacionId AND o.status_id = 1";
            
            $observacion = $DataBase_Class->SQL_SelectRows($query_sql);
            
            unset($DataBase_Class);
            return $observacion;
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al obtener observación: " . $e->getMessage());
        }
    }

    /**
     * Listar todas las observaciones de un usuario
     */
    public function listarPorUsuario($usuarioId) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query_sql = "SELECT o.id_obser, o.usuarioid, o.observaciones, o.status_id, o.creador_id,
                         DATE_FORMAT(o.fecha_creacion, '%d/%m/%Y %H:%i') as fecha_creacion,
                         u.first_name, u.last_name
                         FROM ludus_obser_user o 
                         LEFT JOIN ludus_users u ON o.creador_id = u.user_id
                         WHERE o.usuarioid = $usuarioId AND o.status_id = 1
                         ORDER BY o.fecha_creacion DESC";
            
            $observaciones = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
            
            unset($DataBase_Class);
            return !empty($observaciones) ? $observaciones : [];
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al listar observaciones: " . $e->getMessage());
        }
    }

    /**
     * Eliminar observación (soft delete - cambiar estado a inactivo)
     */
    public function eliminar($observacionId, $editorId) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query_sql = "UPDATE ludus_obser_user SET status_id = 2, editor_id = $editorId WHERE id_obser = $observacionId AND status_id = 1";
            $resultado = $DataBase_Class->SQL_Update($query_sql);
            
            unset($DataBase_Class);
            return $resultado > 0;
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al eliminar observación: " . $e->getMessage());
        }
    }

    /**
     * Verificar si una observación existe y está activa
     */
    public function existe($observacionId) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query_sql = "SELECT id_obser FROM ludus_obser_user WHERE id_obser = $observacionId AND status_id = 1";
            $result = $DataBase_Class->SQL_SelectRows($query_sql);
            
            unset($DataBase_Class);
            return !empty($result);
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al verificar existencia: " . $e->getMessage());
        }
    }

    /**
     * Contar observaciones de un usuario
     */
    public function contarPorUsuario($usuarioId) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query_sql = "SELECT COUNT(*) as total FROM ludus_obser_user WHERE usuarioid = $usuarioId AND status_id = 1";
            $result = $DataBase_Class->SQL_SelectRows($query_sql);
            
            unset($DataBase_Class);
            return !empty($result) ? intval($result['total']) : 0;
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al contar observaciones: " . $e->getMessage());
        }
    }

    /**
     * Validar datos de observación
     */
    public static function validarDatos($observacion) {
        $errores = [];

        if (empty(trim($observacion))) {
            $errores[] = "La observación no puede estar vacía";
        }

        if (strlen(trim($observacion)) < 3) {
            $errores[] = "La observación debe tener al menos 3 caracteres";
        }

        if (strlen(trim($observacion)) > 1000) {
            $errores[] = "La observación no puede exceder los 1000 caracteres";
        }

        return $errores;
    }

    /**
     * Listar observaciones eliminadas con información del editor (para auditoría)
     */
    public function listarEliminadasPorUsuario($usuarioId) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $DataBase_Class = new Database();
        
        try {
            $query_sql = "SELECT o.id_obser, o.usuarioid, o.observaciones, o.status_id, o.creador_id, o.editor_id,
                         DATE_FORMAT(o.fecha_creacion, '%d/%m/%Y %H:%i') as fecha_creacion,
                         u_creador.first_name as creador_nombre, u_creador.last_name as creador_apellido,
                         u_editor.first_name as editor_nombre, u_editor.last_name as editor_apellido
                         FROM ludus_obser_user o 
                         LEFT JOIN ludus_users u_creador ON o.creador_id = u_creador.user_id
                         LEFT JOIN ludus_users u_editor ON o.editor_id = u_editor.user_id
                         WHERE o.usuarioid = $usuarioId AND o.status_id = 2
                         ORDER BY o.fecha_creacion DESC";
            
            $observaciones = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
            
            unset($DataBase_Class);
            return !empty($observaciones) ? $observaciones : [];
        } catch (Exception $e) {
            unset($DataBase_Class);
            throw new Exception("Error al listar observaciones eliminadas: " . $e->getMessage());
        }
    }
}
?>