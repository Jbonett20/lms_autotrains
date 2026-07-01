<?php 
if (isset($_POST['opcn'])) {

	 include_once('../models/chatpro.php');
	 $obj =  new ChatPro();
	 if ($_POST['opcn']=='consultar_reporte') {
		
		$resul['data'] = $obj::reporte();
		echo json_encode($resul);
	}
	if ($_POST['opcn']=='consultar_asesor') {
		 $resul = $obj::consultar_asesor();
		  echo json_encode($resul);
	}
	if ($_POST['opcn']=='asignar_asesor') {
		 $resul = $obj::asignar_asesor($_POST);
		  echo json_encode($resul);
	}

}