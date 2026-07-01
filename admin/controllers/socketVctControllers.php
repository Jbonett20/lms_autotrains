<?php
header('Content-Type: application/json');
$REQUEST_METHOD = $_SERVER['REQUEST_METHOD'];
include("../models/SocketVct.php");
switch ($REQUEST_METHOD) {
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        switch (@$data["opc"]) {
            case 'ctrConectado':
                echo json_encode($data);
                break;
            case 'ctrDesconectado':

                break;
        }
        break;
    case 'GET':
        switch (@$_GET["opc"]) {
            case 'ctrConectados':
                $socketVct = SocketVct::mdlConectados($_GET['sheduleId']);
                echo json_encode($socketVct);
                break;
            case 'ctrDesconectado':

                break;
        }
        break;
}
