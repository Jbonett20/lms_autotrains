<?php

$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        switch ($_POST['opcn']) {
            case 'getAsistencia':
                include_once('../models/reporte_asistencia.php');
                $obj = new ReporteAsistencia();
                $reporte = $obj->getReporte($_POST);
                echo json_encode($reporte);
                break;
            case 'getCursos':
                include_once('../models/reporte_asistencia.php');
                $obj = new ReporteAsistencia();
                $cursos = $obj->getCursos($_POST['pais_id']);
                echo json_encode($cursos);
                break;
            case 'getYears':
                include_once('../models/reporte_asistencia.php');
                $obj = new ReporteAsistencia();
                $years = $obj->getYears($_POST['paisId'],$_POST['course_id']);
                echo json_encode($years);
                break;

            case 'descargar':
                include_once('models/reporte_asistencia.php');
                $obj = new ReporteAsistencia();
                $reporte = $obj->getReporteExcel($_POST);
                header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
                header('Content-Disposition: attachment; filename=Reporte de Asistencia.xls');
                $tabla = "<table border='1'>
							<thead>
							<h1 style=text-align:center style=color:#bd362f>Reporte  de asistencia</h1>
								<tr>
									<th>Sesion</th>
									<th>Curso</th>
									<th>Tipo</th>
									<th>Codigo</th>
									<th>Sede</th>
									<th>Trayectoria</th>
									<th>Pais</th>
									<th>Ciudad</th>
									<th>Zona</th>
									<th>Concesionario</th>
									<th>Alumno</th>
									<th>Identificacion</th>
									<th>Fecha inicial</th>
									<th>Fecha final</th>
									<th>Lugar</th>
									<th>Porfesor</th>
									<th>Asistencia</th>
									<th>Nota</th>
									<th>Inscritos</th>
									<th>Diagnostico</th>
									<th>Evaluacion</th>
									<th>Observacion</th>
								</tr>
							</thead>
							<tbody>";
                foreach ($reporte as $key => $value) {
                    if ($value['status_id'] == 1) {
                        $inscriptions = 'Invitado';
                    } elseif ($value['status_id'] == 2) {
                        $inscriptions = 'Asistio';
                    } elseif ($value['status_id'] == 3) {
                        $inscriptions = 'No asistio';
                    }
                    $tabla .= "<tr>
												<td>" . $value['schedule_id'] . "</td>
												<td>" . $value['course'] . "</td>
												<td>" . $value['type'] . "</td>
												<td>" . $value['newcode'] . "</td>
												<td>" . $value['headquarter'] . "</td>
												<td>" . $value['charge'] . "</td>
												<td>" . $value['pais'] . "</td>
												<td>" . $value['area'] . "</td>
												<td>" . $value['zone'] . "</td>
												<td>" . $value['dealer'] . "</td>
												<td>" . $value['first_name'] . ' ' . $value['last_name'] . "</td>
												<td>" . $value['identification'] . "</td>
												<td>" . $value['start_date'] . "</td>
												<td>" . $value['end_date'] . "</td>
												<td>" . $value['living'] . "</td>
												<td>" . $value['nom_instructor'] . ' ' . $value['ape_instructor'] . "</td>
												<td>" . $inscriptions . "</td>
												<td>" . $value['score'] . "</td>
												<td>" . $value['inscriptions'] . "</td>
												<td>" . $value['evaluacionDiagnostico'] . "</td>
												<td>" . $value['evaluacionFinal'] . "</td>
												<td>" . $value['observacion'] . "</td>
											</tr>";
                }
                $tabla .= "</tbody>
						</table>";
                echo $tabla;
                die();
                break;
        } // fin switch $_POST['opcn']        
        break;
    case 'GET':
        include_once('models/reporte_asistencia.php');
        $obj = new ReporteAsistencia();
        $paises = $obj->getPaises();

        break;
}
