<?php

/**
 * Archivo de Configuración Global del Sistema
 * 
 * Define constantes y configuraciones utilizadas en toda la aplicación
 */

namespace App\Config;

/**
 * Clase Configuracion
 * 
 * Gestiona las constantes y configuraciones del sistema de inventario
 */
class Configuracion
{
    /**
     * Versión del sistema
     */
    public const VERSION = '1.0.0';

    /**
     * Nombre del sistema
     */
    public const NOMBRE_SISTEMA = 'Sistema de Inventario Profesional';

    /**
     * Prefijo para todas las tablas de la base de datos
     */
    public const PREFIJO_TABLA = 'inv_';

    /**
     * Formato de fecha predeterminado
     */
    public const FORMATO_FECHA = 'Y-m-d';

    /**
     * Formato de fecha y hora predeterminado
     */
    public const FORMATO_FECHA_HORA = 'Y-m-d H:i:s';

    /**
     * Zona horaria predeterminada
     */
    public const ZONA_HORARIA = 'America/Mexico_City';

    /**
     * Registros por página (paginación)
     */
    public const REGISTROS_POR_PAGINA = 20;

    /**
     * Tamaño máximo de archivo de carga (en bytes)
     * 5MB por defecto
     */
    public const TAMANO_MAX_ARCHIVO = 5242880;

    /**
     * Tipos de archivo permitidos para carga
     */
    public const TIPOS_ARCHIVO_PERMITIDOS = [
        'pdf', 'jpg', 'jpeg', 'png', 'gif', 'doc', 'docx', 'xls', 'xlsx'
    ];

    /**
     * Estados de eliminación
     */
    public const ESTADO_ACTIVO = 1;
    public const ESTADO_INACTIVO = 0;

    /**
     * Tipos de movimiento de inventario
     */
    public const MOVIMIENTO_ENTRADA = 'ENTRADA';
    public const MOVIMIENTO_SALIDA = 'SALIDA';
    public const MOVIMIENTO_AJUSTE = 'AJUSTE';
    public const MOVIMIENTO_TRANSFERENCIA = 'TRANSFERENCIA';

    /**
     * Roles de usuario
     */
    public const ROL_ADMINISTRADOR = 'ADMINISTRADOR';
    public const ROL_SUPERVISOR = 'SUPERVISOR';
    public const ROL_OPERADOR = 'OPERADOR';
    public const ROL_CONSULTA = 'CONSULTA';

    /**
     * URL base del proyecto (sin trailing slash)
     * Ajustar según el entorno (desarrollo, producción, etc.)
     * Nota: El alias de Apache es: Alias /inventario "/var/www/html/inventario-autotrain/public"
     */
    public const URL_BASE = '/inventario-autotrain/public';

    /**
     * URL completa del proyecto (con protocolo y dominio)
     * null = detectar automáticamente
     */
    public const URL_COMPLETA = null;

    /**
     * Configuración de autenticación externa
     * URL de la plataforma externa para validar tokens
     * Dejar vacío para validación local simple
     */
    public const URL_PLATAFORMA_EXTERNA = '';

    /**
     * Clave secreta para validar tokens de autenticación externa
     * IMPORTANTE: Cambiar en producción por una clave segura
     */
    public const SECRET_KEY_EXTERNA = 'cambiar-en-produccion-por-clave-segura-123456789';

    /**
     * Códigos de respuesta HTTP personalizados
     */
    public const HTTP_OK = 200;
    public const HTTP_CREADO = 201;
    public const HTTP_NO_CONTENIDO = 204;
    public const HTTP_PETICION_INCORRECTA = 400;
    public const HTTP_NO_AUTORIZADO = 401;
    public const HTTP_PROHIBIDO = 403;
    public const HTTP_NO_ENCONTRADO = 404;
    public const HTTP_ERROR_SERVIDOR = 500;

    /**
     * Mensajes del sistema
     */
    public const MENSAJE_EXITO_GUARDAR = 'Registro guardado exitosamente';
    public const MENSAJE_EXITO_ACTUALIZAR = 'Registro actualizado exitosamente';
    public const MENSAJE_EXITO_ELIMINAR = 'Registro eliminado exitosamente';
    public const MENSAJE_ERROR_GUARDAR = 'Error al guardar el registro';
    public const MENSAJE_ERROR_ACTUALIZAR = 'Error al actualizar el registro';
    public const MENSAJE_ERROR_ELIMINAR = 'Error al eliminar el registro';
    public const MENSAJE_NO_ENCONTRADO = 'Registro no encontrado';
    public const MENSAJE_DATOS_INVALIDOS = 'Los datos proporcionados son inválidos';

    /**
     * Obtiene el nombre completo de una tabla con el prefijo
     * 
     * @param string $nombreTabla Nombre de la tabla sin prefijo
     * @return string Nombre completo con prefijo
     */
    public static function obtenerNombreTabla(string $nombreTabla): string
    {
        return self::PREFIJO_TABLA . $nombreTabla;
    }

    /**
     * Obtiene el nombre de la columna ID para una tabla
     * 
     * @param string $nombreTabla Nombre de la tabla sin prefijo
     * @return string Nombre de la columna ID (formato: tablaid)
     */
    public static function obtenerNombreColumnaId(string $nombreTabla): string
    {
        return $nombreTabla . 'id';
    }

    /**
     * Configura la zona horaria del sistema
     */
    public static function configurarZonaHoraria(): void
    {
        date_default_timezone_set(self::ZONA_HORARIA);
    }

    /**
     * Obtiene la fecha y hora actual en el formato del sistema
     * 
     * @return string Fecha y hora actual formateada
     */
    public static function obtenerFechaHoraActual(): string
    {
        return date(self::FORMATO_FECHA_HORA);
    }

    /**
     * Obtiene la fecha actual en el formato del sistema
     * 
     * @return string Fecha actual formateada
     */
    public static function obtenerFechaActual(): string
    {
        return date(self::FORMATO_FECHA);
    }

    /**
     * Valida si un tipo de movimiento es válido
     * 
     * @param string $tipoMovimiento Tipo de movimiento a validar
     * @return bool True si es válido
     */
    public static function esMovimientoValido(string $tipoMovimiento): bool
    {
        return in_array($tipoMovimiento, [
            self::MOVIMIENTO_ENTRADA,
            self::MOVIMIENTO_SALIDA,
            self::MOVIMIENTO_AJUSTE,
            self::MOVIMIENTO_TRANSFERENCIA
        ]);
    }

    /**
     * Valida si un rol es válido
     * 
     * @param string $rol Rol a validar
     * @return bool True si es válido
     */
    public static function esRolValido(string $rol): bool
    {
        return in_array($rol, [
            self::ROL_ADMINISTRADOR,
            self::ROL_SUPERVISOR,
            self::ROL_OPERADOR,
            self::ROL_CONSULTA
        ]);
    }
}

// Configurar zona horaria al cargar el archivo
Configuracion::configurarZonaHoraria();
