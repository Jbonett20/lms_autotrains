<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST');

$method = $_SERVER['REQUEST_METHOD'];
require_once(__DIR__ . '/../models/reporte_encuesta.php');
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
if (isset($_POST['opcn']) && $_POST['opcn'] === 'descargar') {

            require_once(__DIR__ . '/../models/reporte_encuesta.php');
            $obj = new ReporteEncuestas();
            $encuesta_id=$_POST['encuesta_id'];
            $paisId=$_POST['Selpais'];
            $cursoId=$_POST['courseSel'];
            $reporte = $obj->getReporteExcel($encuesta_id, $paisId,$cursoId);
            if (!empty($reporte)) {
                header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
                header('Content-Disposition: attachment; filename=Reporte_de_Encuesta.xls');

                $tabla = "<table border='1'>
                    <thead>
                        <tr>
                            <th>Identificacion</th>
                            <th>Nombre</th>
                            <th>Pais</th>
                            <th>Sede</th>
                            <th>Empresa</th>
                            <th>Trayectoria</th>
                            <th>Curso</th>
                            <th>Encuesta</th>
                            <th>Pregunta de la encuesta</th>
                            <th>Respuesta</th>
                            <th>Fecha de respuesta</th>
                        </tr>
                    </thead>
                    <tbody>";
                foreach ($reporte as $value) {
                    $tabla .= "<tr>
                        <td>" . $value['identification'] . "</td>
                        <td>" . $value['first_name'] . ' ' . $value['last_name'] . "</td>
                        <td>" . $value['region'] . "</td>
                        <td>" . $value['headquarter'] . "</td>
                        <td>" . $value['dealer'] . "</td>
                        <td>" . $value['user_charges'] . "</td>
                        <td>" . $value['course'] . "</td>
                        <td>" . $value['encuesta'] . "</td>
                        <td>" . $value['encuesta_pregunta'] . "</td>
                        <td>" . $value['puntaje'] . "</td>
                        <td>" . $value['creacion'] . "</td>
                    </tr>";
                }
                $tabla .= "</tbody></table>";
                echo $tabla;
                exit;
            }else {
        // Si no hay datos, redirige sin mostrar nada
        header("Location: reporte_encuesta.php");
        exit;
    }
        
    }

    if (!isset($data['opcn'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta parámetro "opcn"']);
        exit;
    }

    $obj = new ReporteEncuestas();

    switch ($data['opcn']) {
        case 'getReporte':
            $reporte = $obj->getReporte($data);
            echo json_encode($reporte);
            break;

        case 'getCursos':
             $reporte = $obj->getCursos($data['encustaid']);
             echo json_encode($reporte);
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Opción "opcn" no válida']);
            break;
    }

} elseif ($method === 'GET') {
           $obj = new ReporteEncuestas();
            $encuesta = $obj->getEncuestas();  

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
}
