<?php include('src/seguridad.php'); ?>
<?php
if (!isset($_GET['id'])) {
    if (isset($_SESSION['idUsuario'])) {
        $_GET['id'] = $_SESSION['idUsuario'];
    } else {
        header("location: login");
    }
}

// Función para generar color basado en el nombre
function generarColorPorNombre($nombre)
{
    if (empty($nombre)) {
        return ['bg' => '#2a2a2a', 'text' => '#ffffff'];
    }

    $colores = [
        ['bg' => '#2a2a2a', 'text' => '#ffffff'], // Gris oscuro
        // ['bg' => '#797979', 'text' => '#ffffff']  // Gris medio
    ];

    $hash = 0;
    for ($i = 0; $i < strlen($nombre); $i++) {
        $charCode = ord($nombre[$i]);
        $hash = ($hash * 31 + $charCode) % 2147483647;
    }
    $index = abs((int)$hash) % count($colores);

    return $colores[$index];
}

// Función para obtener iniciales del nombre
function obtenerIniciales($nombre)
{
    if (empty($nombre)) {
        return 'LB';
    }

    $palabras = explode(' ', trim($nombre));
    $iniciales = '';

    if (count($palabras) >= 2) {
        $iniciales = strtoupper(substr($palabras[0], 0, 1) . substr($palabras[1], 0, 1));
    } else {
        $iniciales = strtoupper(substr($nombre, 0, 2));
    }

    return $iniciales;
}

include('controllers/biblioteca.php');
$location = 'biblioteca';
$script_select2v4 = 'select2v4';
$qtip = 'qtip';
$qTip_UI = 'true';
$PuedeCrearB = Fcn_TieneRolValue(14);
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!-->
<html
    class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">
<!-- <![endif]-->

<head>
    <?php include('src/tittle.php'); ?>
    <?php include('src/header.php'); ?>
    <link rel="stylesheet" href="css/biblioteca.css?v=<?php echo md5(time()) ?>" media="screen" title="biblioteca">

    <style>
        /* Estilos globales mejorados */
        .innerLR {
            padding: 20px;
        }

        #contenido2 {
            margin-top: 30px;
        }

        /* Widget mejorado */
        .widget-body {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            padding: 25px;
        }

        /* Animación de entrada */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #contenido ul li {
            animation: fadeInUp 0.5s ease;
            animation-fill-mode: both;
        }

        #contenido ul li:nth-child(1) {
            animation-delay: 0.05s;
        }

        #contenido ul li:nth-child(2) {
            animation-delay: 0.1s;
        }

        #contenido ul li:nth-child(3) {
            animation-delay: 0.15s;
        }

        #contenido ul li:nth-child(4) {
            animation-delay: 0.2s;
        }

        #contenido ul li:nth-child(5) {
            animation-delay: 0.25s;
        }

        #contenido ul li:nth-child(6) {
            animation-delay: 0.3s;
        }

        @media (max-width: 768px) {
            .innerLR {
                padding: 15px;
            }

            #botones_menu {
                justify-content: center !important;
            }

            #botones_menu a {
                font-size: 13px !important;
                padding: 8px 15px !important;
            }
        }

        @media (max-width: 575px) {
            #searchBiblioteca {
                width: 100% !important;
                margin-top: 10px;
            }
        }
    </style>
</head>

<!-- <style type="text/css">
		
	</style> -->

<body class="document-body ">
    <!-- Main Container Fluid -->
    <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
        <!-- Sidebar menu & content wrapper -->
        <div id="wrapper">
            <?php include('src/menu.php'); ?>
            <!-- Content -->
            <div id="content">
                <?php include('src/top_nav_bar.php'); ?>
                <!-- Camino de Hormigas -->
                <ul class="breadcrumb">
                    <li>Estás aquí</li>
                    <li><a href="../admin/" class="glyphicons bank"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/biblioteca.php">Biblioteca</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">
                    <!-- heading -->
                    <div style="background: linear-gradient(135deg, #d65050 0%, #c94545 100%); padding: 30px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 4px 20px rgba(214, 80, 80, 0.2);">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                            <div>
                                <h2 style="color: white; letter-spacing: 2px; font-weight: bold; margin: 0; font-size: 28px; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                    <i class="fa fa-book" style="margin-right: 10px;"></i>BIBLIOTECA
                                </h2>
                                <p style="color: rgba(255,255,255,0.9); margin: 8px 0 0 0; font-size: 14px;">Explora nuestra colección de recursos educativos</p>
                            </div>
                            <div style="position: relative; width: 300px; max-width: 100%;">
                                <input type="text" id="searchBiblioteca" placeholder="Buscar recursos..."
                                    style="width: 100%; padding: 12px 40px 12px 15px; border: none; border-radius: 25px; 
                                    font-size: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); outline: none;">
                                <i class="fa fa-search" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                            </div>
                        </div>
                    </div>
                    <!-- // END heading -->
                    <audio id="audio">
                        <source type="audio/mp3" src="../assets/Biblioteca/sonidolike/sound.mp3">
                    </audio>
                    <!--CONTENIDO BIBLIOTECA DETALLE-->
                    <div class="widget widget-heading-simple widget-body-white border-none widget-employees">
                        <div class="widget-body padding-none border-none">
                            <div class="row">
                                <!-- <div class="col-md-1 detailsWrapper"></div> -->
                                <div class="col-md-12 detailsWrapper">
                                    <div class="innerAll">
                                        <div class="body">
                                            <div style="margin-bottom: 25px; background: #f8f9fa; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                                                <div style="display: flex; justify-content: flex-start; align-items: center; gap: 10px; flex-wrap: wrap;" id="botones_menu">
                                                    <!-- Botones generados dinámicamente -->
                                                </div>
                                            </div>
                                            <div class="row" id="menuPrincipal" style="display:none;">
                                                <div id="botones_menu_old">

                                                </div>
                                                <div class="col-md-2 text-center" style="border-bottom: 1px solid;">
                                                    <div class="input-group">
                                                        <div class="input-group-btn"><span><i
                                                                    class="fa fa-search"></i></span></div>
                                                        <form name="formulario" method="get" action="biblioteca.php">


                                                            <input id="txtSearch" class="form-control" type="text"
                                                                name="txtbuscar" value=""
                                                                placeholder="Escribe tu búsqueda" style="border: none;">
                                                            <input type="submit" style="display: none" />

                                                        </form>

                                                    </div>
                                                </div>
                                                <div class="col-sm-1 text-center">
                                                </div>
                                            </div>
                                            <div class="clearfix"><br></div>
                                            <!-- Inicio cuadro Lo más visto -->
                                            <div class="row">
                                                <!--Cuadro configurado-->
                                                <div class="col-md-12">
                                                    <div id="contenido">
                                                        <ul>
                                                            <?php foreach ($archivos as $key => $value) {
                                                                // Determinar el tipo de archivo
                                                                $file = $value['file'];
                                                                $extencion = '';
                                                                $badgeText = 'ARCHIVO';
                                                                $isS3Video = false;
                                                                $isYouTube = false;
                                                                $isVideo = false;

                                                                if ($file) {
                                                                    // Detectar YouTube
                                                                    if (strpos($file, 'youtube.com') !== false || strpos($file, 'youtu.be') !== false) {
                                                                        $badgeText = 'VIDEO';
                                                                        $isYouTube = true;
                                                                        $isVideo = true;
                                                                        $extencion = '.youtube';
                                                                    }
                                                                    // Detectar video S3
                                                                    else if (
                                                                        strpos($file, 'https://repositoriolms.s3.amazonaws.com') === 0 &&
                                                                        (strpos($file, '.mp4') !== false || strpos($file, '.MP4') !== false)
                                                                    ) {
                                                                        $badgeText = 'VIDEO';
                                                                        $isS3Video = true;
                                                                        $isVideo = true;
                                                                        $extencion = '.mp4';
                                                                    }
                                                                    // Detectar por extensión de archivo
                                                                    else {
                                                                        $name = strtolower($file);

                                                                        // Video local
                                                                        if (preg_match('/\.(mp4|avi|mov|wmv|flv|webm)$/i', $name)) {
                                                                            $badgeText = 'VIDEO';
                                                                            $isVideo = true;
                                                                            $extencion = '.mp4';
                                                                        }
                                                                        // PDF
                                                                        else if (preg_match('/\.pdf$/i', $name)) {
                                                                            $badgeText = 'PDF';
                                                                            $extencion = '.pdf';
                                                                        }
                                                                        // Imágenes
                                                                        else if (preg_match('/\.(jpg|jpeg|png|gif|bmp|webp)$/i', $name)) {
                                                                            $badgeText = 'IMAGEN';
                                                                            $extencion = '.jpg';
                                                                        }
                                                                        // Documentos
                                                                        else if (preg_match('/\.(doc|docx|xls|xlsx|ppt|pptx)$/i', $name)) {
                                                                            $badgeText = 'DOCUMENTO';
                                                                            $extencion = '.doc';
                                                                        }
                                                                        // Otros archivos
                                                                        else {
                                                                            $badgeText = 'ARCHIVO';
                                                                            $extencion = '';
                                                                        }
                                                                    }
                                                                }

                                                                // Generar color e iniciales para la portada
                                                                $colores = generarColorPorNombre($value['name']);
                                                                $iniciales = obtenerIniciales($value['name']);

                                                                // Verificar si tiene imagen personalizada
                                                                $customPoster = '../assets/Biblioteca/m/' . @$value['image'];
                                                                $tieneImagenPersonalizada = (!empty($value['image']) && $value['image'] !== 'logo-mini.png' && file_exists($customPoster));

                                                                // Determinar la URL correcta para abrir
                                                                $urlArchivo = '';
                                                                if ($isS3Video || $isYouTube) {
                                                                    $urlArchivo = $value['file'];
                                                                } else if ($extencion == '.mp4' || $extencion == '.pdf' || $extencion == '.jpg' || $extencion == '.jpeg' || $extencion == '.png') {
                                                                    $urlArchivo = '../assets/Biblioteca/' . $value['file'];
                                                                } else {
                                                                    $urlArchivo = $value['file'];
                                                                }
                                                            ?>

                                                                <li>
                                                                    <div class="contenedor" style="cursor:pointer;"
                                                                        onclick="view(<?php echo $value['library_id']; ?>); abrirModalVisualizacion('<?php echo htmlspecialchars($urlArchivo, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($value['name'], ENT_QUOTES); ?>')">

                                                                        <!-- Badge tipo de contenido -->
                                                                        <span class="badge-tipo"><?php echo $badgeText; ?></span>

                                                                        <?php if ($tieneImagenPersonalizada) { ?>
                                                                            <!-- Imagen personalizada con overlay -->
                                                                            <img src="<?php echo $customPoster; ?>" style="width: 100%; height: 280px; object-fit: cover; border-radius: 12px;">
                                                                            <?php if ($isS3Video) { ?>
                                                                                <div class="play-icon">
                                                                                    <i class="fa fa-play"></i>
                                                                                </div>
                                                                            <?php } ?>
                                                                        <?php } else { ?>
                                                                            <!-- Portada generada dinámicamente -->
                                                                            <div class="portada-libro" style="background: linear-gradient(135deg, <?php echo $colores['bg']; ?> 0%, <?php echo $colores['bg']; ?>dd 100%);">
                                                                                <div class="portada-iniciales" style="color: <?php echo $colores['text']; ?>;">
                                                                                    <?php echo $iniciales; ?>
                                                                                </div>

                                                                            </div>
                                                                            <?php if ($isS3Video) { ?>
                                                                                <div class="play-icon">
                                                                                    <i class="fa fa-play"></i>
                                                                                </div>
                                                                            <?php } ?>
                                                                        <?php } ?>
                                                                    </div>

                                                                    <!-- Información del libro -->
                                                                    <div class="info-libro">
                                                                        <div class="info-libro-titulo"><?php echo $value['name']; ?></div>
                                                                        <div class="info-libro-fecha">
                                                                            <?php
                                                                            if (isset($value['created_at']) && !empty($value['created_at'])) {
                                                                                echo date('d/m/Y', strtotime($value['created_at']));
                                                                            } else {
                                                                                echo date('d/m/Y');
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Footer con likes y views -->
                                                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; border-top: 1px solid #e5e7eb;">
                                                                        <span onclick="like(<?php echo $value['library_id']; ?>); event.stopPropagation();" class="like">
                                                                            <i class="fa fa-thumbs-up"></i>
                                                                            <span id="like_<?php echo $value['library_id']; ?>"><?php echo $value['likes']; ?></span>
                                                                        </span>
                                                                        <span class="views">
                                                                            <i class="fa fa-eye"></i>
                                                                            <span id="views_<?php echo $value['library_id']; ?>"><?php echo $value['views']; ?></span>
                                                                        </span>
                                                                    </div>
                                                                </li>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Fin cuadro lo mas visto -->
                                            <!-- Fin cuadro lo mas visto -->
                                            <div class="row">
                                                <!--Cuadro configurado-->
                                                <div class="col-md-12">
                                                    <div id="contenido2">

                                                        <!--viene por ajax-->

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Fin cuadro lo mas visto -->

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--CONTENIDO BIBLIOTECA DETALLE-->

                </div>
            </div>
        </div>
        <div class="clearfix"></div>
        <!-- // Sidebar menu & content wrapper END -->
        <?php include('src/footer.php'); ?>
    </div>

    <!-- // Main Container Fluid END -->
    <?php include('src/global.php'); ?>
    <?php include('./ac_module_visualizacion.php'); ?>
    <script src="js/biblioteca.js?v=<?php echo md5(time()) ?>"></script>
</body>

</html>