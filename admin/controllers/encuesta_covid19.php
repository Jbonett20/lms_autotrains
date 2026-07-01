<?php  

if (isset($_POST['opcn'])) {
	include_once('../models/encuesta_covid19.php');
	$encuesta_class = new encuesta();

	if ($_POST['opcn']=='Insertar') {
		$respuesta = $encuesta_class::insertar($_POST);
		echo json_encode($respuesta);
	}
	else if ($_POST['opcn']=='consultar_encuesta') {
		
		$respuesta = $encuesta_class::consultar_Encuesta();
		echo json_encode($respuesta);
	}
	else if ($_POST['opcn']=='consult_Graficos') {
		
		$respuesta = $encuesta_class::graficos();
		echo json_encode($respuesta);
	}
}