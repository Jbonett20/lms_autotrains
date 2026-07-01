<?php
require_once(__DIR__ . '/Email.php');


class EmailOTP {

    public static function enviarOTP($destinatario, $otp){
        $asunto = "Código OTP - AUTOTRAIN LMS";
    
        // ⚡ Coincidir con {{OTP}} de tu template
        $variables_email = [
            ["nombre" => "{{OTP}}", "valor" => $otp]
        ];
    
        $template = __DIR__ . '/../templates_email/otp.html';
    
        $enviado = Email::enviar($destinatario, $asunto, $variables_email, $template);
    
        if(!$enviado){
            error_log("Error enviando OTP a: $destinatario");
        }
    
        return $enviado;
    }
}


