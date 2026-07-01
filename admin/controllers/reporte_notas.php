<?php

$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
		case 'POST':
			include_once('models/reporte_notas.php');
			$obj = new ReporteNotas();
			$cursos = $obj->getCursos();
            switch ($_POST['opcn']) {
				case 'getEncuestas':
					$reporte = $obj->getReporte($_POST);
				break;
				case 'descargar':
					$reporte = $obj->getReporte($_POST);
					header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
            		header('Content-Disposition: attachment; filename=Reporte de Encuesta.xls');
					$tabla = "<table border='1'>
							<thead>
								<tr>
									<th>Identificación</th>
									<th>Nombre</th>
									<th>Sede</th>
									<th>Empresa</th>
									<th>Encuesta</th>
									<th>Pregunta</th>
									<th>Respuesta</th>
									<th>Fecha de respuesta</th>
								</tr>
							</thead>
							<tbody>";
								foreach ($reporte as $key => $value) {
									$tabla .="<tr>
												<td>".$value['identification']."</td>
												<td>".$value['first_name'] . ' ' . $value['last_name']."</td>
												<td>".$value['headquarter']."</td>
												<td>".$value['dealer']."</td>
												<td>".$value['encuesta']."</td>
												<td>".$value['encuesta_pregunta']."</td>
												<td>".$value['puntaje']."</td>
												<td>".$value['creacion']."</td>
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
			include_once('models/reporte_notas.php');
			$obj = new ReporteNotas();
			$cursos = $obj->getCursos();
        break;
	  }