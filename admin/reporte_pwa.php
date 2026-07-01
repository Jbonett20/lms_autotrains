<style>
    .table thead {
        background-color: #bd272c; 
        color: white; 
    }
</style>
<?php include('src/seguridad.php'); ?>
<?php include('controllers/reporte_pwa.php');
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
<!--  -->
<head>
	<?php include('src/tittle.php'); ?>
	<?php include('src/header.php'); ?>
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
					<li><a href="../admin/reporte_pwa.php">Reporte PMW</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Reporte PMW</h2>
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
									<h5 style="text-align: justify; ">Aquí encuentra las opciones para filtrar de forma estructurada la información de la PMW.</h5></br>
								</div>
							</div>
							<div class="separator bottom"></div>
							<div class="row">
								<form id="consultaForm" action="reporte_pwa.php" method="post" onsubmit="return validar();">
								    <input type="hidden" name="opcn" id="opcn" value="consultar">
								    <div class="col-md-5">
										<!-- Group -->
										<div class="form-group">
											<label class="col-md-2 control-label" for="start_date1" style="padding-top:8px; white-space: nowrap;"">Fecha Inicial:</label>
											<div class="col-md-10 input-group date">
												<input class="form-control" type="text" id="start_date1" name="start_date1" placeholder="Inicia el" <?php if (isset($_POST['start_date1'])) { ?>value="<?php echo $_POST['start_date1']; ?>" <?php } ?> autocomplete="off" required />
												<span class="input-group-addon">
													<i class="fa fa-th"></i>
												</span>
											</div>
										</div>
										<!-- // Group END -->
									</div>
									<div class="col-md-5">
										<!-- Group -->
										<div class="form-group">
											<label class="col-md-2 control-label" for="end_date1" style="padding-top:8px; white-space: nowrap;"">Fecha Final:</label>
											<div class="col-md-10 input-group date">
												<input class="form-control" type="text" id="end_date1" name="end_date1" placeholder="Finaliza el" <?php if (isset($_POST['end_date1'])) { ?>value="<?php echo $_POST['end_date1']; ?>" <?php } ?> autocomplete="off" required/>
												<span class="input-group-addon">
													<i class="fa fa-th"></i>
												</span>
											</div>
										</div>
										<!-- // Group END -->
									</div>
                                     <div class="col-md-5">
										 <!-- Group --> 
										<div class="form-group">
											<label class="col-md-2 control-label" for="search_query" style="padding-top:8px;">Buscar:</label>
											<div class="col-md-10 input-group">
												<input class="form-control" type="text" id="search_query" name="search_query" placeholder="Nombre o C.C." <?php if (isset($_POST['search_query'])) { ?>value="<?php echo $_POST['search_query']; ?>" <?php } ?> autocomplete="off" />
											</div>
										</div>
										<!-- Group END -->
									 </div>
									 <div class="col-md-1">
                                            
                                        </div>
                                        <div class="col-md-1">
                                            <button id="consultar_btn" type="submit" class="btn btn-success" name="opcn" value="getEncuestas"><i class="fa fa-search"></i> Consultar</button>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="submit" class="btn btn-danger" name="opcn" value="descargar"><i class="fa fa-download"></i> Descargar</button>
                                        </div> 
									<div class="col-md-2"></div>
                                    </div>

                                    <div class="row">
                                        
								</form>
							</div>
						</div>
					</div>
					<?php if (isset($reporte)) { ?>
						<div class="box-body no-padding">
							<div class="row">
								<div class="col-md-12">
									<div style="height: auto;">
										<!-- Asegúrate de tener incluida la biblioteca DataTables -->
										<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.css">
										<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.js"></script>
										<!-- ... tu código HTML ... -->
										<table id="miTabla1" class="table table-striped table-hover">
											<!-- ... tu código HTML ... -->
											<thead>
												<tr>
													<th class="text-center">USUARIO</th>
													<th class="text-center">FECHA</th>
													<th class="text-center">IP DE LA CONEXIÓN</th>
													<th class="text-center">ORIGEN DE CONEXIÓN</th>
													<th class="text-center">DISPOSITIVO DE CONEXIÓN</th>
													<th class="text-center">MENSAJE</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($reporte as $key => $value) { ?>
													<tr>
														<td class="text-center"><?php echo $value['nombre_completo'] . '<br> C.C. ' . $value['identification'] ?></td>
														<td class="text-center"><?php echo $value['fecha_creacion'] ?></td>
														<td class="text-center"><?php echo $value['ip_address'] ?></td>
														<td class="text-center"><?php echo $value['origen'] ?></td>
														<td class="text-center"><?php echo $value['device_type'] ?></td>
														<td class="text-center"><?php echo $value['message'] ?></td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
								<!-- /.col -->
							</div>
							<!-- /.row -->
						</div>
					<?php } ?>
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
	<script src="js/reporte_pwa.js?v=<?php echo md5(time()); ?>"></script>
</body>

</html>