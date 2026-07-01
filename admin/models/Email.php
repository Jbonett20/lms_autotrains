<?php
if (file_exists('../vendor/autoload.php')) {
    require '../vendor/autoload.php';
    require '../config/DatosEmail.php';
} else {
    require '../../vendor/autoload.php';
    require '../../config/DatosEmail.php';
}

/* require '../../vendor/autoload.php';
require '../../config/DatosEmail.php';  */


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Email
{
    public static function enviar($address, $asunto, $variables, $template, $archivo = [], $emailsCs = [])
    {
        try {
            $mail = new PHPMailer(true);
            $mail->CharSet = 'UTF-8';
            $mail->IsSMTP();
            $mail->SMTPDebug  = DatosEmail::$info["SMTPDebug"];
            $mail->Host       = DatosEmail::$info["Host"];
            $mail->Port       = DatosEmail::$info["Port"];
            $mail->SMTPSecure = DatosEmail::$info["SMTPSecure"];
            $mail->SMTPAuth   = true;
            // $mail->SMTPAutoTLS = false;
            // $mail->Timeout = 10;
            $mail->Username   = DatosEmail::$info["Username"];
            $mail->Password   = DatosEmail::$info["Password"];
            $mail->SetFrom(DatosEmail::$info["setFrom"], DatosEmail::$info["setFromName"]);
            $mail->AddAddress($address, 'El Destinatario');
            $mail->addBCC('contactenos@autotrain.com');
            if (!empty($emailsCs)) {
                $ccList = implode(",", $emailsCs);
                $mail->addCC($ccList);
            }
            if (!empty($archivo)) {
                $mail->AddAttachment($archivo[0], $archivo[1]);
            }

            $html = file_get_contents($template);
            foreach ($variables as $item) {
                $html = str_replace($item["nombre"], $item["valor"], $html);
            }
            $mail->isHTML(true);
            $mail->Subject = $asunto;
            $mail->Body    = $html;
            if (!$mail->Send()) {
                throw new Exception($mail->ErrorInfo);
            }
            return true;
        } catch (Exception $e) {
            error_log("EMAIL ERROR: " . $e->getMessage());
            return false;
        }
    }
}


// catch (Exception $e) {
//             echo "ERROR MAIL: " . $e->getMessage();
//             return false;
//         }