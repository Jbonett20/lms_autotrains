<?php include('src/seguridad_mfr.php'); ?>
<?php
if (!isset($_GET['id'])) {
	if (isset($_SESSION['idUsuario'])) {
		$_GET['id'] = $_SESSION['idUsuario'];
	} else {
		header("location: login");
	}
}
$location = 'biblioteca';
$script_select2v4 = 'select2v4';
$qtip = 'qtip';
$qTip_UI = 'true';
$PuedeCrearB = Fcn_TieneRolValue(14);

include_once('controllers/encuestas_mfr.php');
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!-->
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"><!-- <![endif]-->

<head>
	<?php include('src/tittle.php'); ?>
	<?php include('src/header.php'); ?>
	<link rel="stylesheet" href="css/biblioteca.css?v=<?php echo md5(time()) ?>" media="screen" title="biblioteca">
</head>

<style type="text/css">
    /* .innerLR {
        background-image: url('imgCardPais/fondo_encu.jpg');
        
        background-size: cover;
        
        background-repeat: no-repeat;
       
        background-attachment: fixed;
       
        background-position: center;
        
    } */

    .encuesta-container {
        max-width: 800px;
        /* Ajusta el ancho máximo si es necesario */
        margin: 0 auto;
        /* Centramos el contenido */
        padding: 20px;
        border: 2px solid #ddd;
        /* Borde gris */
        border-radius: 10px;
        /* Bordes redondeados */
        background-color: #f9f9f9;
        /* Fondo ligeramente gris */
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        /* Sombra suave */
    }

    /* Título de la encuesta */
    .encuesta-container h2 {
        color: #d32f2f;
        /* Color rojo para el título */
        text-align: center;
        font-weight: bold;
    }

    /* Descripción debajo del título */
    .encuesta-container p {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    /* Secciones de las preguntas */
    .survey-section {
        margin-bottom: 20px;
    }

    /* Etiquetas para las preguntas */
    .survey-section label {
        display: block;
        font-weight: bold;
        color: #d32f2f;
        margin-bottom: 5px;
    }

    /* Input de texto para preguntas abiertas */
    .survey-section input[type="text"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    /* Grupo de opciones de radio */
    .radio-group {
        display: flex;
        justify-content: space-around;
        margin-top: 10px;
    }

    /* Opciones de radio para la escala */
    .radio-group label {
        display: inline-block;
        font-size: 14px;
    }

    /* Botón de envío */
    .encuesta-container button {
        display: block;
        margin: 20px auto;
        padding: 10px 20px;
        background-color: #666;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .encuesta-container button:hover {
        background-color: #444;
    }

    /* Contenedor de los cuadros numerados */
    .radio-container {
        display: flex;
        justify-content: space-around;
        margin-top: 10px;
    }

    /* Cuadro numerado individual */
    .number-box {
        width: 40px;
        /* Ajusta el tamaño del cuadro según lo necesites */
        height: 40px;
        background-color: #f0f0f0;
        /* Color de fondo */
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
        font-weight: bold;
        color: #333;
        user-select: none;
        transition: background-color 0.3s, color 0.3s;
    }

    /* Efecto al pasar el cursor */
    .number-box:hover {
        background-color: #138897;
        color: #fff;
    }

    /* Cuadro numerado seleccionado */
    .number-box.selected {
        background-color: #138897;
        color: #fff;
    }
</style>

<body class="document-body ">
	<!-- Main Container Fluid -->
	<div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
		<!-- Sidebar menu & content wrapper -->
		<div id="wrapper">
			<?php /* include('src/menu.php'); */ ?>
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
					<!-- // END heading -->
					<div style="text-align: center">
						<h2 class="text-uppercase" style="color: #d65050;letter-spacing: 3px;font-weight: bold;"><?php echo $encuesta['encuesta']; ?></h2>
					</div>
					<div style="text-align: center">
						<h3 class="text-uppercase" style="color: #d65050;letter-spacing: 3px;font-weight: bold;"><?php echo $encuesta['course']; ?></h3>
					</div>
					<!-- <hr style="border: 1px solid #efefef;"> -->
					<!--CONTENIDO BIBLIOTECA DETALLE-->
					<!-- <pre>
					</pre> -->
					<input id="cant_preg" style="display: none;" type="text" value="<?php echo count($encuesta['preguntas']); ?>">
					<input id="encuesta_id" style="display: none;" type="text" value="<?php echo $encuesta['encuesta_id']; ?>">
					<input id="course_id" style="display: none;" type="text" value="<?php echo $encuesta['course_id']; ?>">
					<div class="row">
						<div class="col-md-3"></div>
						<div class="col-md-6" style="border: 1px solid #efefef; border-radius: 5px; padding:2%;">
							<p>Estamos realizando una encuesta acerca de la percepción y calidad de los cursos impartidos por la Academia AutoTrain, por lo tanto, agradecemos su apoyo realizando la siguiente encuesta, es importante que tenga en cuenta que su respuesta es anónima.
								<br><br>
								Utilizando una escala de 10 puntos, donde 1 significa totalmente en desacuerdo y 10 Totalmente de acuerdo, por favor califique los siguientes aspectos:
							</p>
							<form id="encuestaForm">
								<input type="hidden" id="schedule_curso"  name="schedule_curso" value="<?php if(isset($_GET)) echo $_GET['schedule'] ?>">
								<?php foreach ($encuesta['preguntas'] as $key => $value) { ?>
									<div class="form-group" data-encuesta="<?php echo ($key + 1) . ') ' . $value['encuesta_pregunta'] ?>" data-encuesta_pregunta_id="<?php echo $value['encuesta_pregunta_id'] ?>" data-pos="<?php echo $key ?>">
										<label class="pregunta"><?php echo ($key + 1) . ') ' . $value['encuesta_pregunta'] ?></label><br>
										<?php if (isset($value['tipo_respuetsa']) && $value['tipo_respuetsa'] == 2) { ?>
											<input type="text" class="form-control respuesta" name="respuesta<?php echo $key ?>" />
										<?php } else { ?>
											<div class="radio-container">
                                                    <?php for ($i = 1; $i <= 10; $i++) { ?>
                                                        <div class="number-box" data-value="<?php echo $i; ?>">
                                                            <?php echo $i; ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
										<?php } ?>
									</div>
									<br>
								<?php } ?>
								<button id="enviar" type="submit" class="btn btn-primary">Enviar</button>
							</form>

						</div>
						<div class="col-md-3"></div>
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
	<script src="js/encuesta_pendiente_mfr.js?v=<?php echo md5(time()) ?>"></script>
</body>

</html>