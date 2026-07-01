<?php include('src/seguridad.php'); ?>
<?php include('controllers/rep_general.php');

$location = 'reporte_curso_estudiantes';
$locData = true;
$Asist = true;
?>
<!DOCTYPE html>
<html
  class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">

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
      <!-- Contenido reporte -->
      <div id="content">
        <?php include('src/top_nav_bar.php'); ?>
        <ul class="breadcrumb">
          <li>Usted está en: </li>
          <li><a href="../admin/" class="glyphicons stats"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/rep_asistencia.php">Reporte Curso Estudiantes</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left">Reporte Curso Estudiantes </h2>
            <div class="clearfix"></div>
          </div>
          <!-- // END heading -->
          <!-- contenido interno -->
          <div class="widget widget-heading-simple widget-body-gray">
            <div class="widget-body">
              <div class="row">
                <div class="col-md-10">
                  <h5 style="text-align: justify; ">Este es el reporte de curso por estudiantes en donde se encuentra la
                    información detallada de las notas de un estudiantes durante la programación de un curso</h5></br>
                </div>
              </div>
              <div class="row">
                <form id="frmReporte">
                  <div class="col-md-5">
                    <!-- Group -->
                    <div class="form-group">
                      <label class="col-md-12 control-label" for="cursos" style="padding-top:8px;">Cursos:</label>
                      <div class="col-md-12 input-group">
                        <select style="width: 100%;" id="curso" name="curso">

                        </select>
                      </div>
                    </div>
                    <!-- // Group END -->
                  </div>
                  <div class="col-md-5">
                    <!-- Group -->
                    <div class="form-group">
                      <label class="col-md-12 control-label" for="start_date_day" style="padding-top:8px;">Fecha
                        Programación:</label>
                      <div class="col-md-12 input-group">
                        <select style="width: 100%;" id="fecha" name="fecha" disabled>

                        </select>
                      </div>
                    </div>
                    <!-- // Group END -->
                  </div>

                  <div class="col-md-2">
                    <div class="form-group">
                      <div class="col-md-12" style="margin-top: 29px;">
                        <button type="submit" class="btn btn-success"><i class="fa fa-check-circle"></i>
                          Descargar</button>
                      </div>

                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="row row-app">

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
  <script src="js/rep_curso_estudiantes.js"></script>
</body>

</html>