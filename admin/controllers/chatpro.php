<?php
@session_start();
$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
		case 'POST':
			$partes = parse_url($_SERVER['HTTP_REFERER']);
			parse_str($partes['query'], $vars);
			$_POST['id_sala'] = $vars['id_sala'];
			include_once('../models/chatpro.php');
			$obj = new ChatPro();
            switch ($_POST['opcn']) {
				case 'getUsuarios':
					$reporte = $obj->getUsuarios($_POST);
					// $resul2 = $obj->enviar_email_cliente();
		   //          print_r($resul2);
					echo json_encode($reporte);
				break;
				case 'getUsuarioslike':
					$reporte = $obj->getUsuarioslike($_POST);
					echo json_encode($reporte);
				break;
				case 'nuevomsj':
					if( isset( $_FILES['photo_new'] ) ){
                            
                            //$obj_global = new Funciones();

                            $ruta       =   '../../assets/file_chatpro/'; // carpeta donde se va a copiar el archivo
                            $temporal   =   $_FILES['photo_new']['tmp_name']; // Archivo temporal del archivo
                            $nombre     =   $_FILES['photo_new']['name']; // nombre temppral del archivo
                            $iniciales  =   'archivo'; // Iniciales que se le quiere poner al archivo, esto es para renombrarlo
                            $archivo_anterior = '';
							$extencion      =   strtolower(substr( $nombre, -5 ) ); // Capruramos los 6 ultimos caracteres del nombre dle archivo y lo convertimos a minuscula
							                           // print_r($extencion);
                            $array_ext      =   explode('.', $extencion); // partimos el nombre del archivo por el punto y armamos un array
                           // print_r($array_ext);
                            
                   			// esta condicion se realizo por este caso ..jpg, las imagenes tenian dos puntos y se guardaban sin extencion 
                   			//modificado el martes 22 Dic 2020 freddy mendoza
                            if ($array_ext[1]) {
                            	$extencion      =   '.'.$array_ext[1];
                            } else if ($array_ext[2]) {
                            		$extencion      =   '.'.$array_ext[2];
                            }else if ($array_ext[3]) {
                            		$extencion      =   '.'.$array_ext[3];
                            }


                   		   $hoy   =   getdate(); /*Funcion que captura fecha y hora en un array*/

                   	       $fecha =   $hoy['year'].$hoy['mon'].$hoy['mday'].$hoy['hours'].$hoy['minutes'].$hoy['seconds'];
                           $fecha	.= 	rand(0, 100);
                           $nombre_final  =   $iniciales.'_'.$fecha.$extencion;

                          if ( copy ( $temporal, $ruta.$nombre_final ) ) {

                            $accion = $nombre_final;

                            if ( file_exists( $ruta.$archivo_anterior ) and $archivo_anterior != '' ) {

                                $respuesta['existe'] = "existe";
                                if( unlink( $ruta.$archivo_anterior ) ){
                                    $respuesta['borrado'] = "borrado";
                                }else{
                                    echo "no borrado";
                                }

                            }else{
                                //echo "no existe";
                            }

                           }else{

                             echo "no copiado";
                             $accion = false;
                            }
                       
                         

                             if( !$accion ){
                                    echo $json['msj'] = 'Error al subir imagen';
                                }else{
                                    $_POST['Imagen_url']  = $accion;
                                    $reporte = $obj::nuevomsj($_POST);
									echo json_encode($reporte);
                                }

                        }else{
                        	$_POST['Imagen_url'] = '';
                            $reporte = $obj::nuevomsj($_POST);
							echo json_encode($reporte);
                        }
					
				break;
				case 'consult_form_id':
						$result = $obj::consult_form_id($_POST['id_cliente']);
					    echo json_encode($result);
					break;
				case 'finalizar':
						$_POST['Imagen_url'] = '';
					    $result = $obj::finalizar($_POST['form_id'],$_POST['user_id']);
					    echo json_encode($result);

					break;
				case 'consultar_formulario':
				        $result = $obj::consultar_formulario($_POST);
					    echo json_encode($result);
					break;
				case 'insertar_formulario':
						$result = $obj::formulario($_POST);
						echo json_encode($result);
					break;
				case 'getMensajes':
					$reporte = $obj->getMensajes($_POST);
					echo json_encode($reporte);
				break;
				case 'getMensajesNuevos':
					$reporte = $obj->getMensajes($_POST);
					echo json_encode($reporte);
				break;
				case 'notificarMensaje':
					$reporte = $obj->notificarMensaje($_POST);
					echo json_encode($reporte);
				break;
				
            }// fin switch $_POST['opcn']        
        break;
		case 'GET':  
			include_once('models/chatpro.php');
			$obj = new ChatPro();

			if ( isset($_GET['id_sala']) ) {
				if( $_GET['id_sala'] == 1 ){
					$res = $obj->getPermiso(1);
				}elseif ($_GET['id_sala'] == 2) {
					$res = $obj->getPermiso(2);
				}else{
					echo 'Sala no existe';
					die();
				}
				
			}else{
				// echo 'Sala no existe';
				// 	die();
			}
			
			if( isset($res) and $res == false){
				echo 'No tienes permiso para ingresar al chat de soporte';
				die();
			}
	  }