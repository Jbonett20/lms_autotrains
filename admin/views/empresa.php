<?php include("../security/seguridad.php"); ?>
<!DOCTYPE html>

<html lang="es" class="light">
<!-- LUDUS: Head -->
<?php include("./components/Head.php"); ?>
<!-- END: Head -->

<body class="py-5 md:py-0 bg-black/[0.15] dark:bg-transparent">
  <!-- PRELOADER -->
  <div id="page-loader"><span class="preloader-interior"></span></div>
  <!-- LUDUS: Menu Movil -->
  <?php include("./components/MobileMenu.php"); ?>
  <!-- END: Menu Movil -->
  <div class="flex overflow-hidden">
    <!-- LUDUS: Menu -->
    <?php include("./components/Menu.php"); ?>
    <!-- END: Menu -->
    <!-- LUDUS: Content -->
    <div class="content ">
      <!-- LUDUS: Top Bar -->
      <?php include("./components/TopBar.php"); ?>
      <!-- END: Top Bar -->
      <div class="intro-y box p-5 mt-5">
        <div class="flex flex-col sm:flex-row sm:items-end xl:items-start">
          <!-- Filtro Tabla -->
          <?php include("./components/filtros.php"); ?>
        </div>
        <div class="overflow-x-auto scrollbar-hidden">
          <div class="mt-5 table-report">
            <!-- Contenido Tabla -->
            <table class="table table-bordered table-hover" id="tblDatos" style="width: 100%;">
              <thead>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <!-- END: Content -->
  </div>
  <!-- Modales -->
  <?php include("./formularios/empresa/modAddUpdate.php"); ?>
  <!-- End Modales -->
  <!-- LUDUS: JS Assets -->
  <?php include("./components/Script.php"); ?>
  <!-- END: JS Assets-->
  <script src="../js/empresa.js?v=" <?php echo round(time()); ?>></script>
  <script src="../helpers/filtrosControl.js?v=" <?php echo round(time()); ?>></script>
</body>

</html>

</html>