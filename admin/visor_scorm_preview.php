<?php
/**
 * Visor SCORM para Previsualización
 * Solo visualiza contenido SCORM sin guardar progreso ni calificaciones
 */

// Obtener la URL del contenido SCORM desde el parámetro
$url_scorm = isset($_GET['url']) ? $_GET['url'] : '';
$titulo = isset($_GET['titulo']) ? $_GET['titulo'] : 'Previsualización SCORM';

if (empty($url_scorm)) {
    die("Error: No se ha especificado la URL del contenido SCORM");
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
        
        .preview-header {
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
        
        .preview-title {
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .preview-badge {
            background: #ffffffc7;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            color: #000000;
        }
        
        .btn-close-preview {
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
        
        .btn-close-preview:hover {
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
    </style>
</head>
<body>
    <div class="preview-header">
        <div class="preview-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <span><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="preview-badge">MODO PREVISUALIZACIÓN</span>
        </div>
        <a href="javascript:window.close();" class="btn-close-preview">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
            Cerrar
        </a>
    </div>
    
    <div class="scorm-container">
        <iframe src="<?php echo $url_scorm; ?>" id="scorm_preview_frame" allowfullscreen></iframe>
    </div>
    
    <!-- API SCORM para previsualización (sin guardar datos) -->
    <script src="js/api_scorm_preview.js"></script>
</body>
</html>
