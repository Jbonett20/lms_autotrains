<?php

$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
		case 'POST':
			include_once('models/reporte_preg_vct.php');
			$obj = new ReportePreguntas();
			$encuestas = $obj->getSesiones();
            switch ($_POST['opcn']) {
				case 'getReporte':
					$reporte = $obj->getReporte($_POST);
				break;
				case 'descargar':
					$reporte = $obj->getReporte($_POST);
					header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
            		header('Content-Disposition: attachment; filename=Reporte de preguntas VCT.xls');
					$tabla = "<table border='1'>
							<thead>
								<tr>
									<th>Identificación</th>
									<th>Nombre</th>
									<th>Pregunta</th>
									<th>Respuesta</th>
								</tr>
							</thead>
							<tbody>";
								foreach ($reporte as $key => $value) {
									$tabla .="<tr>
												<td>".$value['identification']."</td>
												<td>".$value['first_name'] . ' ' . $value['last_name']."</td>
												<td>".$value['pregunta']."</td>
												<td>".$value['answer']."</td>
											</tr>";
								}
							$tabla .="</tbody>
						</table>";
						echo $tabla;
						die();
				break;
            }// fin switch $_POST['opcn']        
        break;
		case 'GET':  
			include_once('models/reporte_preg_vct.php');
			$obj = new ReportePreguntas();
			$encuestas = $obj->getSesiones();
        break;
	  }