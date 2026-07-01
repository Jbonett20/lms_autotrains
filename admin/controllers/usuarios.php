<?php
if (isset($_POST['opcn'])) {
    session_start();

    include('../models/usuarios.php');
    $usuario_Class = new Usuarios();

    if ($_POST['opcn'] == "login") {

        $usuario = stripslashes(str_replace([' AND ', ' OR ', '='], '', $_POST['username']));
        $contrasena = stripslashes(str_replace([' AND ', ' OR ', '='], '', $_POST['password']));
        $zonaHoaria = isset($_POST['zoneid']) ? $_POST['zoneid'] : '';

        // 🔥 LOGIN
        $cant_user = $usuario_Class->login($usuario, $contrasena, $zonaHoaria);


        if (!empty($cant_user["data"])) {

            // 🔥 VALIDAR EMAIL ANTES DE TODO
            if (empty($cant_user["data"]["email"]) || !filter_var($cant_user["data"]["email"], FILTER_VALIDATE_EMAIL)) {
                echo 'EMAIL_INVALIDO';
                exit;
            }

            // 🔥 VERIFICAR QUE EL EMAIL ESTÉ VALIDADO
            $emailValidado      = $cant_user["data"]["emailvalidado"] ?? 0;
            $envioCorreoVali    = $cant_user["data"]["enviocorreovalidacion"] ?? 0;

            if (!$emailValidado) {
                // Solo enviamos el correo de verificación una vez
                if (!$envioCorreoVali) {
                    $usuario_Class->sendValidationEmail($cant_user["data"]["idUsuario"]);
                }
                echo 'EMAIL_NO_VERIFICADO';
                exit;
            }

            // 🔥 FECHAS
            $fechaActual = date('Y-m-d H:i:s');
            $fechaVencimiento = date('Y-m-d H:i:s', time() + 300);

            // 🔥 VERIFICAR SI YA HAY OTP ACTIVO
            $existingOTP = $usuario_Class->OTPActivo($cant_user["data"]["idUsuario"], $fechaActual);

            if (!empty($existingOTP)) {
                $otp = $existingOTP["otp"];
            }

            if (empty($existingOTP)) {
                $otp = rand(100000, 999999);
                $usuario_Class->guardarOTP(
                    $cant_user["data"]["idUsuario"],
                    $otp,
                    $fechaActual,
                    $fechaVencimiento
                );
            }

            require_once('../models/EmailOTP.php');
            $enviado = EmailOTP::enviarOTP($cant_user["data"]["email"], $otp);

            if (!$enviado) {
                echo 'ERROR_ENVIO';
                exit;
            }

            echo 'OTP_ENVIADO';
            exit;
        } else {
            echo 'Usuario o contraseña incorrectos';
            exit;
        }
    }

    // 🔥 VALIDAR OTP DESDE BD
    else if ($_POST['opcn'] == "validar_otp") {

        $otp_usuario = $_POST['otp'] ?? '';
        $usuario = $_SESSION['LOGIN_USER'] ?? '';
        $zonaHoaria = isset($_POST['zoneid']) ? $_POST['zoneid'] : '';

        if (empty($usuario)) {
            echo 'OTP_NO_ENVIADO';
            exit;
        }

        // 🔥 VALIDAMOS CONTRA BASE DE DATOS
        $resultado = $usuario_Class->validarOTP($usuario['identification'], $otp_usuario, $zonaHoaria);

        if ($resultado == "OK") {

            unset($_SESSION['LOGIN_USER']);

            // 🔥 CARGA NORMAL DEL SISTEMA
            $_SESSION["ultimoAcceso"] = date("Y-n-j H:i:s");

            $usuario_Class->ConsultaEncuestasSatIBTVCT();
            $usuario_Class->ConsultaEncuestasSatWBT();
            $usuario_Class->ConsultaEncuestasUsrPorCargo();
            $usuario_Class->ConsultaEvaluacionCargo();
            $usuario_Class->ConsultaEvaluacionCurso();
            $usuario_Class->ConsultaEncuestaObl_Ger();

            // 🔥 VALIDAMOS SI DEBE CAMBIAR PASSWORD
            if (isset($_SESSION['forzar_cambio_password']) && $_SESSION['forzar_cambio_password']) {
                echo 'FORZAR_CAMBIO';
            } else {
                echo 'OTP_VALIDO';
            }
        } else {
            echo $resultado; // "OTP inválido o vencido"
        }
    } else if ($_POST['opcn'] == "contrasena") {
        $idUsuario = $_POST['idUsuario'];
        $contrasena = $_POST['contrasena'];
        $op_user = $usuario_Class->cambiaContrasena($idUsuario, $contrasena);
        echo ($op_user > 0) ? '{"resultado":"SI"}' : '{"resultado":"NO"}';
    } else if ($_POST['opcn'] == "remember") {
        $email = stripslashes(str_replace([' AND ', ' OR ', '='], '', $_POST['email']));
        $op_user = $usuario_Class->consultaDatosUsuario_By('email', $email);

        if ($op_user > 0) {
            $usuario_Class->cambiaContrasena($op_user['user_id'], $op_user['identification']);
            $_SESSION['successRecord'] = "ProcesoEjecutado";
            header("location: ../recordar_pss");
        } else {
            $_SESSION['errorRecord'] = "ErrorPresentado";
            header("location: ../recordar_pss");
        }
    } else if ($_POST['opcn'] == "registrarme") {
        $res = $usuario_Class->registrarme($_POST);
        echo json_encode($res);
    }

    unset($usuario_Class);
} else {
    session_start();
    $_SESSION['errorLogin'] = "ErrorPresentado";
    header("location: ../login.php");
}
