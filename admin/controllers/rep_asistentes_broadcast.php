<?php

require_once("../../config/database.php");


$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/rep_asistentes_B.php');
            
            switch ($_POST['opcn']) {                  

                case 'consultar_Broad':
                    $respuesta = Asistentesbroad::consultar_Broad();
                    echo json_encode($respuesta);
                    break;
                 case 'consultar_asistantes':
                    $conference_id = $_POST['conference_id'];
                    $respuesta = Asistentesbroad::consultar_asistentes($conference_id);
                    echo json_encode($respuesta);
                    break;
                case 'mensaje_chat':
                    $respuesta = Asistentesbroad::mensaje_chat($_POST['conference_id']);
                     echo json_encode($respuesta);
                    break;
        break;
            }// fin switch $_POST['opcn']


      }
 ?>