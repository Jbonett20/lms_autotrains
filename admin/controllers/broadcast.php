<?php

if(isset($_GET['conference_id']) and $_GET['conference_id'] == 3){
    header('Location: aulavirtual.php?schedule=20&token='.md5(time()));
}else if(isset($_GET['conference_id']) and $_GET['conference_id'] ==4){
    header('Location: aulavirtual.php?schedule=21&token='.md5(time()));
}

// @session_start();
// echo '<pre>';
// print_r($_SERVER);
// print_r($_SESSION);
// echo '</pre>';
$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/broadcast.php');
            $obj = new Broadcast();
            $partes = parse_url($_SERVER['HTTP_REFERER']);
            parse_str($partes['query'], $vars);
            $conference_id = $vars['conference_id'];

            switch ($_POST['opcn']) {
                case 'cambiardiapositiva':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $conference_file_id = $_POST['conference_file_id'];
                    $res = $obj->cambiardiapositiva($conference_file_id, $conference_id);
                    echo json_encode($res);
                break;
                case 'nuevomsj':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $msj = $_POST['msj'];
                    $idmsj = $_POST['idmsj'];
                    $res = $obj->nuevomsj($conference_id, $msj, $idmsj );
                    echo json_encode($res);
                break;
                case 'msjNuevos':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $msj_id = $_POST['msj_id'];
                    $res = $obj->msjNuevos($conference_id, $msj_id );
                    echo json_encode($res);
                break;
                case 'diapositivaActual':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $res = $obj->diapositivaActual($conference_id);
                    echo json_encode($res);
                break;
                case 'conectados':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $res = $obj->Getconectados($conference_id, '../');
                    echo json_encode($res);
                break;
                // case inscripcion, se trae del controlador vct_details, tal cual como está allá
                case 'inscripcion':
                    $database_class = new Broadcast();
                    @session_start();
                    $yaRegistrado = $database_class->yaInscrito( $_SESSION['idUsuario'], $_POST['schedule'], "../" );
                    $DetallesProgramacion = $database_class->DetProgramacion($_POST['schedule'], '../');
                    
                    //permite el acceso al instructor
                    //o super administradores
                    if( isset( $_SESSION['idUsuario']) && $_SESSION['idUsuario'] == $DetallesProgramacion['teacher_id'] ){
                        $validacion = array( "resultado" => "si", "mensaje" => "Ingreso del instructor" );
                    }else{
                        // si no esta registrado -> $yaRegistrado = 0
                        if( ( isset( $yaRegistrado ) && $yaRegistrado == 0 ) ){
                            // si no han pasado 10 min de la capacitacion
                            //if( $_POST['tiempo'] < 900000 ){
                                $registro = $database_class->inscribirseCurso( $DetallesProgramacion['module_id'], $_POST['id'], $_POST['schedule'], "../" );
                                //valida si se pudo realizar la inscripcion
                                if( isset( $registro ) && $registro > 0 ){
                                    $validacion = array( "resultado" => "si", "mensaje" => "registro OK" );
                                }else{
                                    $validacion = array( "resultado" => "no", "mensaje" => "No se pudo realizar la inscripcion" );
                                }
                            // }else{ // si ya pasaron 10 min
                            // 	$validacion = array( "resultado" => "no", "mensaje" => "Ya han transcurrido 10 minutos de la capacitación, permitidos para la inscripcion" );
                            // }
                        }elseif( isset( $yaRegistrado ) && $yaRegistrado == 1 ){ // si el registro es = 1 es decir ya registrado
                            $validacion = array( "resultado" => "si", "mensaje" => "ya registro OK" );
                            //agregar un filtro para no ingresar si ya se termino el curso
                        }else{
                            $validacion = array( "resultado" => "No", "mensaje" => "Multiples registros" );
                        }
                    }
                    echo( json_encode( $validacion ) );
                break;
                case 'finalizar_curso':
                break;
            }// fin switch $_POST['opcn']        
        break;
        case 'GET':
            include_once('models/broadcast.php');
            $cursos_Class = new Broadcast();
            $conference_id = $_GET['conference_id'];

            $inscrito = $cursos_Class->inscribirUsuario( $conference_id );

            $broadcast = $cursos_Class->getBroadcast( $conference_id );
            $comentarios = $cursos_Class->consultaComentarios( $conference_id );
            $diapositivas = $cursos_Class->get_diapositivas( $conference_id );
            $conectados = $cursos_Class->getConectados( $conference_id );
            
        
            // print_r($broadcast);
        break;
      }
