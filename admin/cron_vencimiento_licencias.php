<?php
/**
 * Cron: Vencimiento de Licencias de Conducción
 * 
 * Verifica diariamente las categorías de licencia próximas a vencer
 * y envía notificaciones por email.
 * 
 * Ejecución recomendada: 6:00 AM Colombia (UTC-5)
 * Crontab: 0 6 * * * /usr/bin/php /var/www/html/autotrain_lms/admin/cron_vencimiento_licencias.php
 */

// Configurar zona horaria Colombia
date_default_timezone_set('America/Bogota');

// Cargar autoload de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Incluir configuración de base de datos y email
require_once __DIR__ . '/../config/init_db.php';
require_once __DIR__ . '/../config/DatosEmail.php';

// Usar PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Configuración
$dias_anticipacion = 30;
$notify_email = 'contactenos@autotrain.com';
$log_file = __DIR__ . '/../logs/cron_vencimiento_licencias.log';

// Crear directorio de logs si no existe
$logDir = dirname($log_file);
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

// Fecha actual y fecha límite
$hoy = date('Y-m-d');
$fecha_limite = date('Y-m-d', strtotime("+{$dias_anticipacion} days"));

try {
    // Consultar categorías próximas a vencer
    $categorias = DB::query(
        "SELECT 
            cl.empleadocategorialicenciaid,
            cl.usuarioid,
            cl.categoria,
            cl.tiposervicio,
            cl.fechavigencia,
            DATEDIFF(cl.fechavigencia, %s) AS dias_restantes,
            ed.rutafotolicencia,
            u.first_name AS nombre_usuario,
            u.last_name AS apellido_usuario,
            u.email AS correo_usuario
        FROM ludus_empleados_categorias_licencia cl
        LEFT JOIN ludus_users u ON cl.usuarioid = u.user_id
        LEFT JOIN ludus_empleados_datos ed ON cl.usuarioid = ed.usuarioid
        WHERE cl.fechavigencia BETWEEN %s AND %s
        AND (cl.notificado IS NULL OR cl.notificado = 0)
        ORDER BY cl.fechavigencia ASC",
        $hoy,
        $hoy,
        $fecha_limite
    );

    if (empty($categorias)) {
        $mensaje_log = "[{$hoy}] Sin vencimientos en los próximos {$dias_anticipacion} días." . PHP_EOL;
        file_put_contents($log_file, $mensaje_log, FILE_APPEND);
        echo $mensaje_log;
        exit(0);
    }

    // Mapa de categorías con descripción completa
    $categorias_descripcion = [
        'A1' => 'A1 - Motocicletas hasta 125 c.c.',
        'A2' => 'A2 - Motocicletas, motociclos y mototriciclos más de 125 c.c.',
        'B1' => 'B1 - Automóviles, camperos, camionetas y microbuses de servicio particular',
        'B2' => 'B2 - Camiones rígidos, busetas y buses para el servicio particular',
        'B3' => 'B3 - Vehículos articulados de servicio particular',
        'C1' => 'C1 - Automóviles, camperos, camionetas y microbuses de servicio público',
        'C2' => 'C2 - Camiones rígidos, busetas y buses para el servicio público',
        'C3' => 'C3 - Vehículos articulados para el servicio público',
    ];

    // Construir tabla HTML para el email
    $filas = '';
    foreach ($categorias as $cat) {
        $nombre_completo = htmlspecialchars(
            ($cat['nombre_usuario'] ?? '') . ' ' . ($cat['apellido_usuario'] ?? '')
        );
        $codigo_cat = $cat['categoria'];
        $categoria_desc = htmlspecialchars($categorias_descripcion[$codigo_cat] ?? $codigo_cat);
        $servicio = htmlspecialchars($cat['tiposervicio']);
        $fecha = htmlspecialchars($cat['fechavigencia']);
        $dias = (int)$cat['dias_restantes'];

        $color = $dias <= 0 ? '#dc3545' : ($dias <= 7 ? '#ffc107' : '#28a745');

        $filas .= "<tr>
            <td style=\"padding:8px;border:1px solid #ddd;\">{$nombre_completo}</td>
            <td style=\"padding:8px;border:1px solid #ddd;\">{$categoria_desc}</td>
            <td style=\"padding:8px;border:1px solid #ddd;text-align:center;\">{$servicio}</td>
            <td style=\"padding:8px;border:1px solid #ddd;text-align:center;\">{$fecha}</td>
            <td style=\"padding:8px;border:1px solid #ddd;text-align:center;color:{$color};font-weight:bold;\">{$dias}</td>
        </tr>";
    }

    // Plantilla HTML del email
    $html = <<<HTML
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family:Arial,sans-serif;background:#f4f4f4;padding:20px;margin:0;">
  <div style="max-width:600px;margin:auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.1);">
    <div style="background:#bd272c;color:#fff;padding:20px;text-align:center;">
      <h2 style="margin:0;">🔔 Licencias por Vencer</h2>
      <p style="margin:5px 0 0;opacity:0.9;">AUTOTRAIN LMS</p>
    </div>
    <div style="padding:25px;">
      <p>Se detectaron las siguientes licencias de conducción próximas a vencer:</p>
      <table style="width:100%;border-collapse:collapse;margin:15px 0;font-size:14px;">
        <thead>
          <tr style="background:#f2f2f2;">
            <th style="padding:8px;border:1px solid #ddd;text-align:left;">Empleado</th>
            <th style="padding:8px;border:1px solid #ddd;text-align:left;">Categoría</th>
            <th style="padding:8px;border:1px solid #ddd;text-align:center;">Servicio</th>
            <th style="padding:8px;border:1px solid #ddd;text-align:center;">Vence</th>
            <th style="padding:8px;border:1px solid #ddd;text-align:center;">Días</th>
          </tr>
        </thead>
        <tbody>
          {$filas}
        </tbody>
      </table>
      <p style="color:#666;font-size:13px;">Este es un mensaje automático del sistema AUTOTRAIN LMS. Por favor, gestione la renovación de las licencias antes de su vencimiento.</p>
    </div>
    <div style="background:#f9f9f9;padding:15px;text-align:center;font-size:12px;color:#999;">
      AUTOTRAIN LMS - Learning Management System<br>
      {$hoy}
    </div>
  </div>
</body>
</html>
HTML;

    // Enviar email
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $mail->IsSMTP();
    $mail->SMTPDebug  = DatosEmail::$info["SMTPDebug"];
    $mail->Host       = DatosEmail::$info["Host"];
    $mail->Port       = DatosEmail::$info["Port"];
    $mail->SMTPSecure = DatosEmail::$info["SMTPSecure"];
    $mail->SMTPAuth   = true;
    $mail->Username   = DatosEmail::$info["Username"];
    $mail->Password   = DatosEmail::$info["Password"];
    $mail->SetFrom(DatosEmail::$info["setFrom"], DatosEmail::$info["setFromName"]);
    $mail->AddAddress($notify_email);
    $mail->Subject = "🔔 ALERTA: Licencias de conducción próximas a vencer - {$hoy}";
    $mail->MsgHTML($html);
    $mail->send();

    // Marcar categorías como notificadas para evitar reenvíos
    $ids = array_column($categorias, 'empleadocategorialicenciaid');
    if (!empty($ids)) {
        $ids_placeholder = implode(',', array_fill(0, count($ids), '%i'));
        DB::query(
            "UPDATE ludus_empleados_categorias_licencia SET notificado = 1 WHERE empleadocategorialicenciaid IN ({$ids_placeholder})",
            ...$ids
        );
    }

    // Log
    $total = count($categorias);
    $mensaje_log = "[{$hoy}] OK: {$total} categoría(s) próxima(s) a vencer. Email enviado a {$notify_email}." . PHP_EOL;
    file_put_contents($log_file, $mensaje_log, FILE_APPEND);
    echo $mensaje_log;

} catch (Exception $e) {
    $mensaje_error = "[{$hoy}] ERROR: " . $e->getMessage() . PHP_EOL;
    file_put_contents($log_file, $mensaje_error, FILE_APPEND);
    echo $mensaje_error;
    exit(1);
}
