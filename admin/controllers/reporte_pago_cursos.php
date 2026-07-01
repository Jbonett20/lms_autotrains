<?php

$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/reporte_pago_cursos.php');
            $obj = new Reporte_pagos();
            switch ($_POST['opcn']) {
				case 'getCoursesTeacher':
					$res = $obj->getCoursesTeacher($_POST);
                    echo json_encode($res);
				break;
                case 'getAcitivitieUser':
                    $res = $obj->getAcitivitieUser($_POST);
                    echo json_encode($res);
				break;
				case 'calificar':
					$res = $obj->calificar($_POST['notas']);
                    echo json_encode($res);
				break;
            }// fin switch $_POST['opcn']        
        break;
        case 'GET':  
        //   include_once('models/calificaciones_actividades.php');
        //   $obj = new CalificacionesActividades();
        //   $cursos = $obj->getCoursesTeacher($_POST);
        break;
      }
 ?>