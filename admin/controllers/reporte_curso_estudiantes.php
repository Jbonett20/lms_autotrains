<?php

class ReporteCurso
{
  public static function ctrDescargarReporte()
  {
    include('../models/reporte_curso_estudiantes.php');
    if (isset($_GET["curso"])) {
      if (isset($_GET["fecha"])) {
        $reporteExcel = Reporte::mdlResultado($_GET["curso"], $_GET["fecha"]);
      }
      /*=============================================
            CREAMOS EL ARCHIVO DE EXCEL
      =============================================*/
      $Name = 'Reporte ' . date("Y-M-d") . '.xls';
      header('Expires: 0');
      header('Cache-control: private');
      header("Content-type: application/vnd.ms-exce charset=utf-8l"); // ARCHIVO DE EXCEL
      header("Cache-Control: cache, must-revalidate");
      header('Content-Description: File Transfer');
      header('Last-Modified: ' . date('D, d M Y H:i:s'));
      header("Pragma: public");
      header('Content-Disposition:; filename="' . $Name . '"');
      header("Content-Transfer-Encoding: binary");
      echo ("<table border='0'> 
                    <tr> 
                      <td rowspan='2' style='font-weight:bold; border:1px solid #000000; background-color: #8c1022; color: #ffffff; font-size: 12px; height: 40px; vertical-align: middle; text-align: center;'>#</td> 
                      <td rowspan='2' style='font-weight:bold; border:1px solid #000000; background-color: #8c1022; color: #ffffff; font-size: 12px; vertical-align: middle; text-align: center;'>ESTUDIANTE</td> 
                      <td rowspan='2' style='font-weight:bold; border:1px solid #000000; background-color: #8c1022; color: #ffffff; font-size: 12px; vertical-align: middle; text-align: center;'>IDENTIFICACIÓN</td>");

      foreach (@$reporteExcel["header_modulos"] as $key => $value) {
        echo ("<td style='font-weight:bold; border:1px solid #000000; background-color: #8c1022; color: #ffffff; font-size: 12px; vertical-align: middle; text-align: center;'>" . $value["modulo"] . "</td>");
      }
      echo ("<td rowspan='2' style='font-weight:bold; border:1px solid #000000; background-color: #8c1022; color: #ffffff; font-size: 12px; vertical-align: middle; text-align: center;'>PROMEDIO</td>");

      echo ("<tr>");
      foreach (@$reporteExcel["header_modulos"] as $key => $value) {
        echo ("<td style='font-weight:bold; border:1px solid #000000; background-color: #8c1022; color: #ffffff; font-size: 12px; vertical-align: middle; text-align: center;'>" . $value["tipo"] . "</td>");
      }
      echo ("</tr>
                    </tr>");
      foreach (@$reporteExcel["reporte"] as $row => $item) {
        echo ("<tr>
                  <td  style='border:1px solid #000000; vertical-align: top; text-align: center; font-size: 12px; height: 20px;'>" . ($row + 1) . "</td> 
                  <td  style='border:1px solid #000000; vertical-align: top; text-align: center; font-size: 12px;'>" . $item['nombre_completo'] . "</td> 
                  <td  style='border:1px solid #000000; vertical-align: top; text-align: center; font-size: 12px;'>" . $item['identification'] . "</td>");
        $count = 0;
        $suma  = 0;
        foreach ($item["modulos"] as $key => $value) {
          $nota = (!empty($value["nota"])) ? $value["nota"] : 0;
          $count++;
          $suma += $nota;
          echo ("<td style='border:1px solid #000000; text-align: center; font-size: 12px;'>" . $nota . "</td>");
        }
        echo ("<td style='border:1px solid #000000; text-align: center; font-size: 12px;'>" . round($suma / $count) . "</td>");

        echo ("</tr>");
      }
      echo "</table>";
    }
  }
}

$metodo = $_SERVER["REQUEST_METHOD"];
switch ($metodo) {
  case 'GET':
    switch ($_GET["opc"]) {
      case 'ctrReporte':
        ReporteCurso::ctrDescargarReporte();
        break;
    }
    break;
  case 'POST':
    include('../models/reporte_curso_estudiantes.php');
    switch ($_POST["opc"]) {
      case 'ctrCursos':
        $request = Reporte::mdlCursos();
        echo json_encode($request);
        break;
      case 'ctrFechas':
        $request = Reporte::mdlProgramacionesCurso($_POST["curso"]);
        echo json_encode($request);
        break;
    }
    break;
}