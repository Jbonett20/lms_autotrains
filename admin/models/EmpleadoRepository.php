<?php
/**
 * EmpleadoRepository
 * Manejo de datos extendidos de empleados con MeekroDB
 * Implementa transacciones, upserts y prevención de inyección SQL
 */

include_once('../../config/init_db.php');

class EmpleadoRepository {
    
    /**
     * Guarda o actualiza el perfil completo del empleado
     * @param int $userId ID del usuario
     * @param array $data Datos estructurados: {personal, salud, familia, preferencias}
     * @return array ['success' => bool, 'message' => string, 'error' => string]
     */
    public static function saveProfile($userId, $data) {
        try {
            // Validar que el userId sea un entero válido
            $userId = filter_var($userId, FILTER_VALIDATE_INT);
            if (!$userId || $userId <= 0) {
                throw new Exception("ID de usuario inválido");
            }
            
            // Iniciar transacción
            DB::startTransaction();
            
            // 1. Guardar/Actualizar datos personales y laborales
            $resultPersonal = self::upsertDatosPersonales($userId, $data['personal']);
            if (!$resultPersonal['success']) {
                throw new Exception($resultPersonal['error']);
            }
            
            // 2. Guardar/Actualizar preferencias
            $resultPreferencias = self::upsertPreferencias($userId, $data['preferencias']);
            if (!$resultPreferencias['success']) {
                throw new Exception($resultPreferencias['error']);
            }
            
            // 3. Reemplazar familiares (borrar e insertar)
            $resultFamilia = self::replaceFamiliares($userId, $data['familia']);
            if (!$resultFamilia['success']) {
                throw new Exception($resultFamilia['error']);
            }
            
            // 4. Guardar incapacidades
            if (isset($data['incapacidades'])) {
                $resultIncapacidades = self::replaceIncapacidades($userId, $data['incapacidades']);
                if (!$resultIncapacidades['success']) {
                    throw new Exception($resultIncapacidades['error']);
                }
            }
            
            // 5. Guardar contratos
            if (isset($data['contratos'])) {
                $resultContratos = self::replaceContratos($userId, $data['contratos']);
                if (!$resultContratos['success']) {
                    throw new Exception($resultContratos['error']);
                }
            }
            
            // 6. Guardar categorías de licencia
            if (isset($data['categorias_licencia'])) {
                // Si rutafotolicencia está vacío, forzar eliminación de categorías (no pueden quedar huérfanas)
                $fotoVacia = empty($data['personal']['rutafotolicencia']);
                $resultCategorias = self::replaceCategoriasLicencia($userId, $data['categorias_licencia'], $fotoVacia);
                if (!$resultCategorias['success']) {
                    throw new Exception($resultCategorias['error']);
                }
            }
            
            // Confirmar transacción
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Perfil actualizado correctamente',
                'error' => null
            ];
            
        } catch (Exception $e) {
            // Revertir cambios en caso de error
            DB::rollback();
            
            return [
                'success' => false,
                'message' => 'Error al guardar el perfil',
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Insertar o actualizar datos personales/laborales/salud
     * @param int $userId
     * @param array $personal
     * @return array
     */
    private static function upsertDatosPersonales($userId, $personal) {
        try {
            // Sanitizar datos de entrada
            $datos = [
                'usuarioid' => $userId,
                'telefono' => self::sanitizeString($personal['telefono'] ?? null, 20),
                'direccion' => self::sanitizeString($personal['direccion'] ?? null),
                'barrio' => self::sanitizeString($personal['barrio'] ?? null, 100),
                'ciudad' => self::sanitizeString($personal['ciudad'] ?? null, 100),
                'departamento' => self::sanitizeString($personal['departamento'] ?? null, 100),
                'cargo' => self::sanitizeString($personal['cargo'] ?? null, 100),
                'tipocontrato' => self::sanitizeString($personal['tipocontrato'] ?? null, 50),
                'fechaingreso' => self::sanitizeDate($personal['fechaingreso'] ?? null),
                'saldovacaciones' => filter_var($personal['saldovacaciones'] ?? 0, FILTER_VALIDATE_INT),
                'eps' => self::sanitizeString($personal['eps'] ?? null, 100),
                'fondopension' => self::sanitizeString($personal['fondopension'] ?? null, 100),
                'cajacompensacion' => self::sanitizeString($personal['cajacompensacion'] ?? null, 100),
                'tiposangre' => self::sanitizeString($personal['tiposangre'] ?? null, 5),
                'condicionesmedicas' => self::sanitizeString($personal['condicionesmedicas'] ?? null),
                'restriccionesmovilidad' => self::sanitizeString($personal['restriccionesmovilidad'] ?? null),
                'millaslatam' => self::sanitizeString($personal['millaslatam'] ?? null, 50),
                'lifemiles' => self::sanitizeString($personal['lifemiles'] ?? null, 50),
                'rutafotocedula' => self::sanitizeString($personal['rutafotocedula'] ?? null, 255),
                'rutafotopasaporte' => self::sanitizeString($personal['rutafotopasaporte'] ?? null, 255),
                'tratamiento_datos' => self::sanitizeString($personal['tratamiento_datos'] ?? null, 255),
                'reglamento_trabajo' => self::sanitizeString($personal['reglamento_trabajo'] ?? null, 255),
                'rutafotolicencia' => self::sanitizeString($personal['rutafotolicencia'] ?? null, 255)
            ];
            
            // Verificar si ya existe un registro
            $existente = DB::queryFirstRow(
                "SELECT usuarioid FROM ludus_empleados_datos WHERE usuarioid = %i", 
                $userId
            );
            
            if ($existente) {
                // UPDATE
                DB::update('ludus_empleados_datos', $datos, "usuarioid=%i", $userId);
            } else {
                // INSERT
                DB::insert('ludus_empleados_datos', $datos);
            }
            
            return ['success' => true, 'error' => null];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Error en datos personales: ' . $e->getMessage()];
        }
    }
    
    /**
     * Insertar o actualizar preferencias
     * @param int $userId
     * @param array $preferencias
     * @return array
     */
    private static function upsertPreferencias($userId, $preferencias) {
        try {
            // Validar valores ENUM
            $horariosValidos = ['Día', 'Tarde', 'Noche'];
            $asientosValidos = ['Ventana', 'Centro', 'Pasillo'];
            
            $horario = in_array($preferencias['horariovuelopreferido'] ?? '', $horariosValidos) 
                ? $preferencias['horariovuelopreferido'] 
                : null;
                
            $asiento = in_array($preferencias['asientopreferido'] ?? '', $asientosValidos) 
                ? $preferencias['asientopreferido'] 
                : null;
            
            $datos = [
                'usuarioid' => $userId,
                'horariovuelopreferido' => $horario,
                'asientopreferido' => $asiento,
                'restriccionesalimentarias' => self::sanitizeString($preferencias['restriccionesalimentarias'] ?? null)
            ];
            
            // Verificar si ya existe
            $existente = DB::queryFirstRow(
                "SELECT usuarioid FROM ludus_empleados_preferencias WHERE usuarioid = %i", 
                $userId
            );
            
            if ($existente) {
                // UPDATE
                DB::update('ludus_empleados_preferencias', $datos, "usuarioid=%i", $userId);
            } else {
                // INSERT
                DB::insert('ludus_empleados_preferencias', $datos);
            }
            
            return ['success' => true, 'error' => null];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Error en preferencias: ' . $e->getMessage()];
        }
    }
    
    /**
     * Reemplazar familiares: elimina todos los existentes e inserta los nuevos
     * @param int $userId
     * @param array $familia Array de objetos con datos familiares
     * @return array
     */
    private static function replaceFamiliares($userId, $familia) {
        try {
            // Eliminar registros previos del usuario
            DB::delete('ludus_empleados_familiares', "usuarioid=%i", $userId);
            
            // Insertar nuevos registros
            if (!empty($familia) && is_array($familia)) {
                $generosValidos = ['Masculino', 'Femenino', 'Otro'];
                
                foreach ($familia as $familiar) {
                    // Validar género si se proporciona
                    $genero = null;
                    if (!empty($familiar['genero']) && in_array($familiar['genero'], $generosValidos)) {
                        $genero = $familiar['genero'];
                    }
                    
                    $datosFamiliar = [
                        'usuarioid' => $userId,
                        'nombrecompleto' => self::sanitizeString($familiar['nombrecompleto'] ?? '', 150, true),
                        'parentesco' => $familiar['parentesco'],
                        'fechanacimiento' => self::sanitizeDate($familiar['fechanacimiento'] ?? null),
                        'genero' => $genero,
                        'telefono' => self::sanitizeString($familiar['telefono'] ?? null, 20)
                    ];
                    
                    DB::insert('ludus_empleados_familiares', $datosFamiliar);
                }
            }
            
            return ['success' => true, 'error' => null];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Error en familiares: ' . $e->getMessage()];
        }
    }
    
    /**
     * Obtener perfil completo de un empleado
     * @param int $userId
     * @return array|null
     */
    public static function getProfile($userId) {
        try {
            $userId = filter_var($userId, FILTER_VALIDATE_INT);
            if (!$userId || $userId <= 0) {
                return null;
            }
            
            // Obtener datos personales
            $personal = DB::queryFirstRow(
                "SELECT * FROM ludus_empleados_datos WHERE usuarioid = %i", 
                $userId
            );
            
            // Obtener preferencias
            $preferencias = DB::queryFirstRow(
                "SELECT * FROM ludus_empleados_preferencias WHERE usuarioid = %i", 
                $userId
            );
            
            // Obtener familiares
            $familia = DB::query(
                "SELECT * FROM ludus_empleados_familiares WHERE usuarioid = %i ORDER BY id", 
                $userId
            );
            
            // Obtener incapacidades
            $incapacidades = DB::query(
                "SELECT * FROM ludus_empleados_incapacidades WHERE usuario_id = %i ORDER BY fecha_desde DESC", 
                $userId
            );
            
            // Obtener contratos
            $contratos = DB::query(
                "SELECT * FROM ludus_empleados_contratos WHERE usuario_id = %i ORDER BY creacion DESC", 
                $userId
            );
            
            // Obtener categorías de licencia
            $categorias_licencia = DB::query(
                "SELECT * FROM ludus_empleados_categorias_licencia WHERE usuarioid = %i", 
                $userId
            );
            
            return [
                'personal' => $personal ?: [],
                'preferencias' => $preferencias ?: [],
                'familia' => $familia ?: [],
                'incapacidades' => $incapacidades ?: [],
                'contratos' => $contratos ?: [],
                'categorias_licencia' => $categorias_licencia ?: []
            ];
            
        } catch (Exception $e) {
            error_log("Error al obtener perfil: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Sanitizar string para prevenir inyección
     * @param mixed $value
     * @param int $maxLength
     * @param bool $required
     * @return string|null
     */
    private static function sanitizeString($value, $maxLength = null, $required = false) {
        if ($value === null || $value === '') {
            if ($required) {
                throw new Exception("Campo requerido está vacío");
            }
            return null;
        }
        
        // Limpiar HTML y caracteres especiales
        $clean = htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
        
        // Limitar longitud
        if ($maxLength && strlen($clean) > $maxLength) {
            $clean = substr($clean, 0, $maxLength);
        }
        
        return $clean;
    }
    
    /**
     * Sanitizar y validar fecha
     * @param mixed $value
     * @return string|null
     */
    private static function sanitizeDate($value) {
        if (empty($value)) {
            return null;
        }
        
        // Validar formato de fecha
        $date = DateTime::createFromFormat('Y-m-d', $value);
        if ($date && $date->format('Y-m-d') === $value) {
            return $value;
        }
        
        return null;
    }
    
    /**
     * Obtiene la lista de departamentos (zonas) desde la base de datos
     * @return array Lista de departamentos con id y nombre
     */
    public static function getDepartamentos() {
        try {
            $departamentos = DB::query(
                "SELECT zone_id as id, zone as nombre 
                 FROM ludus_zone 
                 WHERE status_id = 1 
                 ORDER BY zone ASC"
            );
            
            return $departamentos;
            
        } catch (Exception $e) {
            error_log("Error al obtener departamentos: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene las ciudades/áreas de un departamento específico
     * @param int $zoneId ID del departamento (zone_id)
     * @return array Lista de ciudades con id y nombre
     */
    public static function getCiudades($zoneId) {
        try {
            // Validar que el zoneId sea un entero válido
            $zoneId = filter_var($zoneId, FILTER_VALIDATE_INT);
            if (!$zoneId || $zoneId <= 0) {
                return [];
            }
            
            $ciudades = DB::query(
                "SELECT area_id as id, area as nombre 
                 FROM ludus_areas 
                 WHERE zone_id = %i 
                 ORDER BY area ASC",
                $zoneId
            );
            
            return $ciudades;
            
        } catch (Exception $e) {
            error_log("Error al obtener ciudades: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Reemplazar incapacidades: elimina todas las existentes e inserta las nuevas
     * @param int $userId
     * @param array $incapacidades Array de objetos con fecha_desde, fecha_hasta, url_archivo
     * @return array
     */
    private static function replaceIncapacidades($userId, $incapacidades) {
        try {
            // Si no hay incapacidades en el array, no hacer nada (mantener las existentes)
            if (!is_array($incapacidades)) {
                return ['success' => true, 'error' => null];
            }
            
            // Si el array está vacío, tampoco borrar (el usuario no tocó esta sección)
            if (empty($incapacidades)) {
                return ['success' => true, 'error' => null];
            }
            
            // Si llegamos aquí, hay datos para procesar:
            // Eliminar registros previos del usuario
            DB::delete('ludus_empleados_incapacidades', "usuario_id=%i", $userId);
            
            // Insertar nuevos registros (solo si tienen archivo adjunto)
            foreach ($incapacidades as $incapacidad) {
                // Verificar que tenga url_archivo válido
                $urlArchivo = isset($incapacidad['url_archivo']) && !empty($incapacidad['url_archivo']) 
                    ? self::sanitizeString($incapacidad['url_archivo'], 255) 
                    : '';
                
                // Solo insertar si hay fechas válidas Y archivo adjunto
                if (!empty($urlArchivo)) {
                    $datosIncapacidad = [
                        'usuario_id' => $userId,
                        'fecha_desde' => self::sanitizeDate($incapacidad['fecha_desde'] ?? null),
                        'fecha_hasta' => self::sanitizeDate($incapacidad['fecha_hasta'] ?? null),
                        'url_archivo' => $urlArchivo
                    ];
                    
                    if ($datosIncapacidad['fecha_desde'] && $datosIncapacidad['fecha_hasta']) {
                        DB::insert('ludus_empleados_incapacidades', $datosIncapacidad);
                    }
                }
            }
            
            return ['success' => true, 'error' => null];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Error en incapacidades: ' . $e->getMessage()];
        }
    }
    
    /**
     * Reemplazar contratos: elimina todos los existentes e inserta los nuevos
     * @param int $userId
     * @param array $contratos Array de rutas de archivos PDF
     * @return array
     */
    private static function replaceContratos($userId, $contratos) {
        try {
            // Si no hay contratos en el array, no hacer nada (mantener los existentes)
            if (!is_array($contratos)) {
                return ['success' => true, 'error' => null];
            }
            
            // Si el array está vacío, tampoco borrar (el usuario no tocó esta sección)
            if (empty($contratos)) {
                return ['success' => true, 'error' => null];
            }
            
            // Si llegamos aquí, hay datos para procesar:
            // Eliminar registros previos del usuario
            DB::delete('ludus_empleados_contratos', "usuario_id=%i", $userId);
            
            // Insertar nuevos registros
            foreach ($contratos as $rutaContrato) {
                if (!empty($rutaContrato)) {
                    $datosContrato = [
                        'usuario_id' => $userId,
                        'url_archivo' => self::sanitizeString($rutaContrato, 255)
                    ];
                    
                    DB::insert('ludus_empleados_contratos', $datosContrato);
                }
            }
            
            return ['success' => true, 'error' => null];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Error en contratos: ' . $e->getMessage()];
        }
    }

    /**
     * Reemplazar categorías de licencia: elimina todas las existentes e inserta las nuevas.
     * Si $forzarEliminacion es true, elimina aunque el array esté vacío (foto eliminada).
     * @param int $userId
     * @param array $categorias Array de objetos con categoria, tiposervicio, fechavigencia
     * @param bool $forzarEliminacion Si true, elimina aunque el array esté vacío
     * @return array
     */
    private static function replaceCategoriasLicencia($userId, $categorias, $forzarEliminacion = false) {
        try {
            // Si no hay categorías en el array y no se fuerza eliminación, no tocar BD
            if (!is_array($categorias)) {
                return ['success' => true, 'error' => null];
            }

            // Siempre eliminar registros previos (para reemplazar o limpiar)
            DB::delete('ludus_empleados_categorias_licencia', "usuarioid=%i", $userId);

            // Si está vacío pero no se fuerza, terminamos (ya se eliminaron)
            if (empty($categorias) && !$forzarEliminacion) {
                return ['success' => true, 'error' => null];
            }

            // Insertar nuevas categorías
            foreach ($categorias as $cat) {
                if (!empty($cat['categoria']) && !empty($cat['tiposervicio']) && !empty($cat['fechavigencia'])) {
                    $datosCategoria = [
                        'usuarioid' => $userId,
                        'categoria' => self::sanitizeString($cat['categoria'], 10),
                        'tiposervicio' => self::sanitizeString($cat['tiposervicio'], 20),
                        'fechavigencia' => self::sanitizeDate($cat['fechavigencia'])
                    ];

                    DB::insert('ludus_empleados_categorias_licencia', $datosCategoria);
                }
            }

            return ['success' => true, 'error' => null];

        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Error en categorías de licencia: ' . $e->getMessage()];
        }
    }
}
