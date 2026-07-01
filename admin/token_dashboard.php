<?php
include("controllers/token_dashboard.php"); 
@session_start();

$id_usuario = $_SESSION['idUsuario'];

// Cifrar el id del usuario
$id_cifrado = urlencode(cifrar($id_usuario));

// Construir la URL de destino
$url = "https://autotrainacademy.com/dashboardlmsautotrains/?token=" . $id_cifrado;

// Redirigir
header("Location: $url");
exit; // Siempre usar exit después de un header Location
?>
