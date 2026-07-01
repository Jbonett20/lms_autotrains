<?php
include('src/seguridad.php');

// Verificar permisos de administrador
if (!isset($_SESSION['max_rol']) || $_SESSION['max_rol'] < 6) {
    header("location: dashboard.php");
    exit();
}

$location = 'reporting';
$locData = true;
$Asist = true;
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!-->
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">
<!-- <![endif]-->

<head>
    <?php include('src/tittle.php'); ?>
    <?php include('src/header.php'); ?>
    
    <!-- DataTables CSS (compatibles con el template) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap.min.css">
    
    <style>
        /* Estilos adicionales para evitar conflictos */
        .dataTables_wrapper {
            margin-top: 20px;
        }
        .dt-buttons {
            margin-bottom: 15px;
        }
        .observacion-cell {
            word-wrap: break-word;
            max-width: 200px;
        }
        /* Ocultar elementos problemáticos del template */
        .jqplot-target, .jvectormap-container {
            display: none !important;
        }
    </style>
    <style>
        #contenedor {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Fondo semitransparente */
            display: grid;
            place-items: center;
            /* Centra todos los elementos en el contenedor */
            color: #FFF;
            z-index: 9999;
            /* Asegura que quede encima de otros elementos */
            text-align: center;
        }

        /* Estilo de texto "Cargando..." */
        .cargando {
            margin-top: 4%;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* Estilo para la rueda de carga */
        .rueda {
            margin-top: 15%;
            border: 10px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-left-color: transparent;
            width: 80px;
            height: 80px;
            animation: giro 1s linear infinite;
        }

        @keyframes giro {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="document-body ">
    <!-- Main Container Fluid -->
    <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
        <!-- Sidebar menu & content wrapper -->
        <div id="wrapper">
            <?php include('src/menu.php'); ?>
            <!-- Contenido proyectos -->
            <div id="content">
                <?php include('src/top_nav_bar.php'); ?>
                <ul class="breadcrumb">
                    <li>Usted está en: </li>
                    <li><a href="../admin/" class="glyphicons address_book"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/reporte_observaciones_usuarios.php">Reporte de observaciones</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">
                    <!-- heading -->
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Reporte de Observaciones</h2>
                        <!--<div class="btn-group pull-right">
							<a href="dashboard_analytics.html?lang=en" class="btn btn-default"><i class="fa fa-fw fa-bar-chart-o"></i> Analytics</a>
							<a href="dashboard_users.html?lang=en" class="btn btn-default"><i class="fa fa-fw fa-user"></i> Users</a>
							<a href="dashboard_overview.html?lang=en" class="btn btn-primary"><i class="fa fa-fw fa-dashboard"></i> Overview</a>
						</div>-->
                        <div class="clearfix"></div>
                    </div>
                    <!-- // END heading -->
                    <!-- contenido interno -->
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 style="text-align: justify; ">Aquí encuentra las opciones para filtrar de forma estructurada la información de observaciones.</h5></br>
                                </div>
                            </div>
                            <div id="contenedor" style="display:none;">
                                <div class="rueda"></div>
                                <div class="cargando">Cargando...</div>
                            </div>
                            <div class="separator bottom"></div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="panel panel-default">
                                        <div class="panel-header" style="background-color: #bd272c; color: white; padding: 10px;">
                                            <h4 class="panel-title">
                                                <i class="fa fa-table"></i> Reporte de Observaciones de Usuarios
                                            </h4>
                                        </div>
                                        <div class="panel-body">
                                            <div class="row" style="margin-bottom: 15px;">
                                                <div class="col-md-6">
                                                    <div class="stats-container">
                                                        <div class="stat-box" style="display: inline-block; margin-right: 20px; padding: 10px; background-color: #f8f9fa; border-radius: 5px;">
                                                            <strong>Total Observaciones:</strong> <span id="total-observaciones">0</span>
                                                        </div>
                                                        <div class="stat-box" style="display: inline-block; margin-right: 20px; padding: 10px; background-color: #f8f9fa; border-radius: 5px;">
                                                            <strong>Usuarios con Observaciones:</strong> <span id="usuarios-con-observaciones">0</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 text-right">
                                                    <form id="form-excel" method="post" action="controllers/reporte_observaciones_usuarios.php" style="display: inline-block;">
                                                        <input type="hidden" name="opcn" value="descargar">
                                                        <button type="submit" class="btn btn-success" style="border-radius: 3px; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;">
                                                            <i class="fa fa-download"></i> Descargar Excel
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <div class="box-body no-padding">
                <div class="row">
                    <div class="col-md-12">
                        <div style="height: auto;">
                            <div class="form-inline separator bottom small lang">
                                <p id="totalRegistro"></p>
                            </div>


                                            <table id="tablaObservaciones"
                                                class="display table table-striped table-bordered table-condensed"
                                                style="width:100%; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;">
                                                <thead style="background-color: #bd272c; color: white;">
                                                    <tr>
                                                        <th>Identificación</th>
                                                        <th>Nombres</th>
                                                        <th>Apellidos</th>
                                                        <th>Empresa</th>
                                                        <th>Sede</th>
                                                        <th>País</th>
                                                        <th>Estado</th>
                                                        <th>Fecha Observación</th>
                                                        <th>Creado Por</th>
                                                        <th>Observación</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Los datos se cargarán dinámicamente -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- // END Nuevo ROW-->
            <div class="separator bottom"></div>
            <div class="separator bottom"></div>
            <!-- // END contenido interno -->
        </div>
        <!-- // END inner -->
    </div>
    <!-- // END Contenido proyectos -->
    </div>
    <div class="clearfix"></div>
    <!-- // Sidebar menu & content wrapper END -->
    <?php include('src/footer.php'); ?>
    </div>
    <!-- // Main Container Fluid END -->
    <?php include('src/global.php'); ?>

    <script src="js/reporte_observaciones_usuarios.js?v=<?php echo md5(time()); ?>"></script>

</body>

</html>