<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
$method = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true);
require "../models/Departamento.php";

switch ($method) {
    case "POST":
        $result = Departamento::crear($data);
        break;
case "GET":
    switch ($_GET['tipo'] ?? '') {
        case 'tabla':
            $result = Departamento::listarDepartamentoXPais($_GET['id']);
        break;
        case 'tablaDep':
            $result = Departamento::listarSoloDepartamentosXPais($_GET['id']);
        break;
        case 'agrupado':
            $result = Departamento::listarDepartamentoXPaisAgrupado($_GET['id']);
        break;
        case 'select':
            $result = Departamento::listarSoloDepartamentosXPais($_GET['id']);
        break;  
        default:
            $result = ['error' => true, 'mensaje' => 'Tipo no válido'];
        break;
            
    }
    break;
    /* case "GET":
        $result = ($_GET['tipo']==='tabla') ? Departamento::listarDepartamentoXPais($_GET['id']) : Departamento::listarDepartamentoXPaisAgrupado($_GET['id']);
        break; */

    case "PUT":
    $result = Departamento::editar($data);
    break;


    case "DELETE":
        print_r($data);
        break;
}
echo json_encode($result);