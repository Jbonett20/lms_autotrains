<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Content-type: application/json; charset=utf-8");
$metodo = $_SERVER["REQUEST_METHOD"];
$request = json_decode(file_get_contents("php://input"), true);
require("../models/cursosModel.php");
switch ($metodo) {

  case "GET":
    switch (@$_GET["opc"]) {

      case "ctrOpcionesSelect":
        $respose = Curso::mdlOpcionesSelect(@$_GET["id"]);
        echo json_encode($respose);
        break;

      case "ctrListar":
        $numeroColumna  = ($_GET['order'][0]['column'] == 0) ? 2 : $_GET['order'][0]['column'];
        $tipoOrden      = ($_GET['order'][0]['column'] == 0) ? 'desc' : $_GET['order'][0]['dir'];
        $campoOrden     = $_GET['columns'][$numeroColumna]['data'];
        $p['ordenar']   = " ORDER BY $campoOrden $tipoOrden";
        $p['start']     = $_GET['start'];
        $p['length']    = $_GET['length'];
        $p['datosB']    = $_GET['search']['value'];
        $respose = Curso::mdlListar('', $p);
        echo json_encode($respose);
        break;

      case "ctrBuscar":
        $respose = Curso::mdlListar($_GET["id"], '');
        echo json_encode($respose);
        break;
      
      case "CtrEmpresasCurso":
        $respose = Curso::mdlEmpresasCurso($_GET["id"], '');
        echo json_encode($respose);
        break;
    }
    break;

  case "POST":
    switch (@$request["opc"]) {
      case "ctrAgregar":
        $Curso = new Curso();
        $respose = $Curso->mdlAgregar($request);
        echo json_encode($respose);
        break;
    }
    break;

  case "PUT":
    switch (@$request["opc"]) {
      case "ctrEditar":
        $Curso = new Curso();
        $respose = $Curso->mdlEditar($request);
        echo json_encode($respose);
        break;
    }
    break;

  case "DELETE":
    switch (@$request["opc"]) {
      case "ctrDelete":
        $respose = Curso::mdlDelete($request["id"]);
        echo json_encode($respose);
        break;
    }
    break;
}