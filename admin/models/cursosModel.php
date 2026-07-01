<?php
require("../../config/init_db.php");
require("sedesModel.php");
DB::$error_handler = false;
DB::$throw_exception_on_error = true;

class Curso
{
  private $SESSION;
  function __construct()
  {
    @session_start();
    $this->setSESSION($_SESSION["LMS_AUTOTRAIN_ACADEMY"]);
  }

  // LISTAR TODOS LOS CURSOS
  public static function mdlListar($id = null, $p = null)
  {
    try {
      if ($id) {
        $data = DB::queryFirstRow("SELECT
                                      c.curso_id,
                                      c.curso,
                                      c.descripcion,
                                      c.prerrequisito,
                                      c.imagen,
                                      c.nuevo_codigo,
                                      c.objetivo,
                                      c.fecha_creacion,
                                      c.estado_id,
                                      c.especialidad_id,
                                      c.tipo_curso_id,
                                      tc.tipo,
                                      e.estado,
                                      es.especialidad,
                                      n.nivel
                                  FROM
                                      ludus_cursos c
                                  INNER JOIN ludus_tipo_cursos tc ON
                                      tc.tipo_curso_id = c.tipo_curso_id
                                  INNER JOIN ludus_especialidad es ON
                                      es.especialidad_id = c.especialidad_id
                                  INNER JOIN ludus_estados e ON
                                      e.estado_id = c.estado_id
                                  INNER JOIN ludus_niveles n ON
                                    n.nivel_id = c.nivel_id
                                  WHERE
                                      c.curso_id = $id");
        // Trayectorias --- "cargos"                        
        $data["cargo"] = DB::queryFirstColumn("SELECT cargo_id FROM ludus_cargos_cursos WHERE curso_id = $id");
        
      } else {
        $datos = DB::query("SELECT
                                UPPER(c.curso_id) curso_id,
                                UPPER(c.curso) curso,
                                UPPER(c.descripcion) descripcion,
                                UPPER(c.prerrequisito) prerrequisitos,
                                c.imagen,
                                UPPER(c.nuevo_codigo) nuevo_codigo,
                                UPPER(c.objetivo) objetivo,
                                UPPER(c.fecha_creacion) fecha_creacion,
                                UPPER(e.especialidad) especialidad,
                                UPPER(tc.tipo) tipo,
                                UPPER(et.estado) estado,
                                UPPER(n.nivel) nivel,
                                c.estado_id,
                                c.especialidad_id,
                                c.tipo_curso_id,
                                SUM(CASE WHEN m.curso_id THEN 1 ELSE 0 END) totalModulos
                            FROM
                                ludus_cursos c
                            INNER JOIN ludus_especialidad e ON
                                e.especialidad_id = c.especialidad_id
                            INNER JOIN ludus_tipo_cursos tc ON
                                tc.tipo_curso_id = c.tipo_curso_id
                            INNER JOIN ludus_estados et ON
                                et.estado_id = c.estado_id
                            INNER JOIN ludus_niveles n ON
                                n.nivel_id = c.nivel_id
                            LEFT JOIN ludus_modulos m ON 
	                              m.curso_id = c.curso_id
                            WHERE 1 {$p['datosB']}
                            GROUP BY c.curso_id 
                            {$p['ordenar']}  
                            LIMIT {$p['start']}, {$p['length']}");

        $total = DB::queryFirstRow("SELECT
                                      count(*) cant
                                    FROM
                                        ludus_cursos
                                    WHERE 1 {$p['datosB']}");

        $data['data']              = $datos; //informacion
        $data['recordsTotal']      = count($datos); //total de registros encontrados 
        $data['recordsFiltered']   = $total["cant"]; //Total de gistros en la Tabla 
      }
    } catch (MeekroDBException $e) {
      echo "Error: " . $e->getMessage() . "<br>\n";
      echo "SQL Query: " . $e->getQuery() . "<br>\n";
    }

    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;
    DB::disconnect();
    return $data;
  }
// LISTAR OPCIONES SELECT
public static function mdlOpcionesSelect($id)
{
  try {
    $data = DB::query("SELECT
                              curso_id,
                              curso
                          FROM
                              ludus_cursos
                          WHERE
                              curso_id IN(SELECT curso_id FROM ludus_cargos_cursos WHERE cargo_id IN({$id}))");
  } catch (MeekroDBException $e) {
    echo "Error: " . $e->getMessage() . "<br>\n";
    echo "SQL Query: " . $e->getQuery() . "<br>\n";
  }

  DB::$error_handler = 'meekrodb_error_handler';
  DB::$throw_exception_on_error = false;
  DB::disconnect();
  return $data;
}

  // LISTAR
  public static function mdlGetId()
  {
    try {
      $data = DB::query("SELECT nombres, apellidos FROM ra_usuarios ORDER BY usuario_id ASC");
    } catch (MeekroDBException $e) {
      echo "Error: " . $e->getMessage() . "<br>\n";
      echo "SQL Query: " . $e->getQuery() . "<br>\n";
    }

    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;
    DB::disconnect();
    return $data;
  }

  // CREAR
  public function mdlAgregar($d)
  {
    try {
      $logueado = $this->getSESSION();
      DB::query("INSERT INTO ludus_cursos(
                    curso,
                    descripcion,
                    prerrequisitos,
                    imagen,
                    nuevo_codigo,
                    objetivo,
                    creador_id,
                    estado_id,
                    especialidad_id,
                    nivel_id,
                    tipo_curso_id
                )
                VALUES(
                  '{$d["curso"]}',
                  '{$d["descripcion"]}',
                  '{$d["prerrequisitos"]}',
                  'curso_default.jpg',
                  '{$d["codigo"]}',
                  '{$d["objetivo"]}',
                  '{$logueado["usuario_id"]}',
                  '{$d["estado"]}',
                  '{$d["especialidad"]}',
                  '{$d["nivel"]}',
                  '{$d["tipo_curso"]}'
                )");
                
      $curso_id = DB::insertId();
      if (!empty($d["cargo"])) {
        foreach (@$d["cargo"] as $key => $value) {
          DB::query("INSERT INTO ludus_cargos_cursos(
                        creador_id,
                        curso_id,
                        cargo_id,
                        estado_id
                    )
                    VALUES(
                      '{$logueado["usuario_id"]}',
                      $curso_id,
                      '{$d["cargo"][$key]}',
                      1
                    )");
        }
      }
      $data["error"] = false;
      $data["mensaje"] = "Información agregada correctamente.";
    } catch (MeekroDBException $e) {
      echo "Error: " . $e->getMessage() . "<br>\n";
      echo "SQL Query: " . $e->getQuery() . "<br>\n";
      $data["error"] = true;
      $data["mensaje"] = "Error al agregar la información.";
    }

    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;
    DB::disconnect();
    return $data;
  }

  // EDITAR
  public function mdlEditar($d)
  {
    try {
      $logueado = $this->getSESSION();
      DB::query("UPDATE
                    ludus_cursos
                SET
                    curso           = '{$d["curso"]}',
                    descripcion     = '{$d["descripcion"]}',
                    prerrequisitos  = '{$d["prerrequisitos"]}',
                    nuevo_codigo    = '{$d["codigo"]}',
                    objetivo        = '{$d["objetivo"]}',
                    fecha_edicion   =  NOW(),
                    editor_id       = {$logueado["usuario_id"]},
                    estado_id       = {$d["estado"]},
                    especialidad_id = {$d["especialidad"]},
                    tipo_curso_id   = {$d["tipo_curso"]}
                WHERE
                    curso_id = {$d["id"]}");
                    
      // ELIMINAMOS LAS TRAYECTORIAS 
      DB::query("DELETE FROM `ludus_cargos_cursos` WHERE curso_id = {$d["id"]} ");
      // AGREGAMOS LAS TRAYECTORIAS AL CURSO
      foreach (@$d["cargo"] as $key => $value) {
        DB::query("INSERT INTO ludus_cargos_cursos(
                        creador_id,
                        curso_id,
                        cargo_id,
                        estado_id
                    )
                    VALUES(
                      '{$logueado["usuario_id"]}',
                      {$d["id"]},
                      '{$d["cargo"][$key]}',
                      1
                    )");
      }
                    
      $data["error"] = false;
      $data["mensaje"] = "Información editada correctamente.";
    } catch (MeekroDBException $e) {
      echo "Error: " . $e->getMessage() . "<br>\n";
      echo "SQL Query: " . $e->getQuery() . "<br>\n";
      $data["error"] = true;
      $data["mensaje"] = "Error al editar la información.";
    }

    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;
    DB::disconnect();
    return $data;
  }

  // ELIMINAR
  public static function mdlDelete()
  {
    try {
      $data = DB::query("");
    } catch (MeekroDBException $e) {
      echo "Error: " . $e->getMessage() . "<br>\n";
      echo "SQL Query: " . $e->getQuery() . "<br>\n";
    }

    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;
    DB::disconnect();
    return $data;
  }

  // EMPRESAS POR USUARIOS QUE TIENE ASOCIADO EL CURSO AL CARGO -- PARA LA PROGRAMACIÓN
  public static function mdlEmpresasCurso($curso_id)
  {
    try {
      $data = DB::query("SELECT
                              e.empresa_id,
                              e.empresa,
                              GROUP_CONCAT(DISTINCT s.sede_id) sedes
                          FROM
                              ludus_cargos_cursos cc
                          INNER JOIN ludus_cargos c ON
                              c.cargo_id = cc.cargo_id
                          INNER JOIN ludus_cargos_usuarios cu ON
                              cu.cargo_id = c.cargo_id
                          INNER JOIN ludus_usuarios u ON
                              u.usuario_id = cu.usuario_id
                          INNER JOIN ludus_sedes s ON
                              s.sede_id = u.sede_id
                          INNER JOIN ludus_empresas e ON
                              e.empresa_id = s.empresa_id
                          WHERE
                              cc.curso_id = $curso_id
                          GROUP BY
                              s.sede_id");
        // SEDES DE LA EMPRESA
        foreach (@$data as $key => $value) {
          $data[$key]["sedes"] = Sede::mdlSedes($value["sedes"]);
        }
    } catch (MeekroDBException $e) {
      echo "Error: " . $e->getMessage() . "<br>\n";
      echo "SQL Query: " . $e->getQuery() . "<br>\n";
    }

    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;
    DB::disconnect();
    return $data;
  }

  /**
   * Get the value of SESSION
   */
  public function getSESSION()
  {
    return $this->SESSION;
  }

  /**
   * Set the value of SESSION
   *
   * @return  self
   */
  public function setSESSION($SESSION)
  {
    $this->SESSION = $SESSION;

    return $this;
  }
}