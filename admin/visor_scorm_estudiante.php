<?php
/**
 * Visor SCORM para Estudiantes
 * Guarda progreso y calificaciones en la base de datos
 */
session_start();

if (!isset($_SESSION['idUsuario'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['idUsuario'];
$activity_schedule_id = isset($_GET['activity_schedule_id']) ? intval($_GET['activity_schedule_id']) : 0;
$url_scorm = isset($_GET['url']) ? $_GET['url'] : '';
$titulo = isset($_GET['titulo']) ? $_GET['titulo'] : 'Actividad SCORM';

if (empty($url_scorm) || $activity_schedule_id == 0) {
    die("Error: Faltan parámetros requeridos");
}

// Limpiar la URL para evitar inyecciones
$url_scorm = htmlspecialchars($url_scorm, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body, html {
            height: 100%;
            overflow: hidden;
            background: #000;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        
        .scorm-header {
            background: #BD272C;
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1000;
        }
        
        .header-title {
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .progress-indicator {
            background: #ffffffc7;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            color: #000000;
        }
        
        .btn-close-scorm {
            background: #ffffffc7;
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 8px 20px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #000000;

        }
        
        .btn-close-scorm:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-1px);
        }
        
        .scorm-container {
            width: 100%;
            height: calc(100vh - 48px);
            position: relative;
        }
        
        iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }
        
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }
        
        .loading-content {
            text-align: center;
            color: white;
        }
        
        .spinner {
            border: 4px solid rgba(255,255,255,0.3);
            border-top: 4px solid #fff;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="scorm-header">
        <div class="header-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                <path d="M2 17l10 5 10-5"></path>
                <path d="M2 12l10 5 10-5"></path>
            </svg>
            <span><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="progress-indicator" id="progress-status">Cargando...</span>
        </div>
        <a href="javascript:cerrarActividad();" class="btn-close-scorm">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
            Salir
        </a>
    </div>
    
    <div class="scorm-container">
        <div class="loading-overlay" id="loading-overlay">
            <div class="loading-content">
                <div class="spinner"></div>
                <p>Cargando actividad...</p>
            </div>
        </div>
        <iframe src="<?php echo $url_scorm; ?>" id="scorm_frame" allowfullscreen></iframe>
    </div>
    
    <!-- Pasar datos al JavaScript -->
    <script>
        const SCORM_CONFIG = {
            userId: <?php echo $user_id; ?>,
            activityScheduleId: <?php echo $activity_schedule_id; ?>,
            titulo: <?php echo json_encode($titulo); ?>
        };
        
        function cerrarActividad() {
            if (confirm('¿Estás seguro de que deseas salir? Tu progreso ha sido guardado.')) {
                window.close();
                // Si no se puede cerrar la ventana, redirigir
                setTimeout(function() {
                    if (!window.closed) {
                        window.location.href = 'index.php';
                    }
                }, 100);
            }
        }
        
        // Ocultar loading cuando el iframe cargue
        document.getElementById('scorm_frame').addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('loading-overlay').style.display = 'none';
                document.getElementById('progress-status').textContent = 'En progreso';
            }, 500);
        });
    </script>
    
    <!-- API SCORM para estudiantes (guarda datos reales) -->
    <script src="js/api_scorm_estudiante.js"></script>
</body>
</html>
