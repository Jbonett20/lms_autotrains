<?php
session_start();
include_once('models/usuarios.php');

$token = $_GET['token'] ?? '';

$icono   = 'error';
$titulo  = 'Enlace inválido';
$mensaje = 'El enlace de verificación no es válido. Contacta con soporte.';
$btnText = 'Ir al inicio';

if (empty($token)) {
    $icono   = 'error';
    $titulo  = 'Enlace inválido';
    $mensaje = 'No se recibió ningún token de verificación.';
} else {
    $usuario_Class = new Usuarios();
    $result = $usuario_Class->verifyEmailByToken($token);

    if ($result['success']) {
        $icono   = 'success';
        $titulo  = '¡Cuenta verificada!';
        $mensaje = 'Tu correo electrónico fue verificado correctamente. Ya puedes iniciar sesión.';
        $btnText = 'Iniciar sesión';
    } elseif (isset($result['error']) && $result['error'] === 'token_expirado') {
        $icono   = 'warning';
        $titulo  = 'Enlace expirado';
        $mensaje = 'El enlace de verificación ha expirado (vigencia 15 días). Intenta iniciar sesión para recibir uno nuevo.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verificación de Email - AutoTrain</title>
  <link rel="icon" type="image/png" href="../template/login/images/faviconAutotrain.png" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background-color: #1F2838;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: Arial, Helvetica, sans-serif;
    }

    .card {
      background: #2a3447;
      border-radius: 14px;
      padding: 48px 40px 40px;
      max-width: 440px;
      width: 90%;
      text-align: center;
      box-shadow: 0 8px 32px rgba(0,0,0,0.5);
    }

    .card img.logo {
      max-width: 180px;
      border-radius: 10px;
      margin-bottom: 32px;
    }

    .icon-circle {
      width: 70px; height: 70px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px;
      font-size: 30px;
      font-weight: bold;
    }
    .icon-circle.success { background: rgba(40,167,69,0.2);  color: #5cb85c; border: 2px solid #5cb85c; }
    .icon-circle.error   { background: rgba(220,53,69,0.2);  color: #e55; border: 2px solid #e55; }
    .icon-circle.warning { background: rgba(255,193,7,0.2);  color: #ffc107; border: 2px solid #ffc107; }

    .card h2 {
      font-size: 20px;
      font-weight: bold;
      color: #ffffff;
      margin-bottom: 12px;
    }

    .card p {
      font-size: 14px;
      color: #9aa8bf;
      line-height: 1.75;
      margin-bottom: 30px;
    }

    .btn-verify {
      display: inline-block;
      background-color: #6B0E1E;
      color: #ffffff;
      text-decoration: none;
      padding: 13px 44px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: bold;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      transition: background 0.2s;
    }
    .btn-verify:hover {
      background-color: #8a1226;
      color: #ffffff;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="card">
    <img class="logo" src="https://autotrainacademy.com/template/login/images/Logo.png" alt="AutoTrain">

    <?php if ($icono === 'success'): ?>
      <div class="icon-circle success">&#10003;</div>
    <?php elseif ($icono === 'warning'): ?>
      <div class="icon-circle warning">&#9888;</div>
    <?php else: ?>
      <div class="icon-circle error">&#10007;</div>
    <?php endif; ?>

    <h2><?php echo htmlspecialchars($titulo); ?></h2>
    <p><?php echo htmlspecialchars($mensaje); ?></p>

    <a href="login.php" class="btn-verify"><?php echo htmlspecialchars($btnText); ?></a>
  </div>
</body>
</html>
