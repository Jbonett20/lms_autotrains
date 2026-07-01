<?php include('src/seguridad.php'); ?>
<?php
$location = 'crm';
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
    <link rel="stylesheet" href="css/crm.css">
</head>

<body class="document-body ">
    <!-- Main Container Fluid -->
    <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
        <!-- Sidebar menu & content wrapper -->
        <div id="wrapper">
            <?php include('src/menu.php'); ?>
            <!-- Contenido General -->
            <div id="content">
                <?php include('src/top_nav_bar.php'); ?>
                <ul class="breadcrumb">
                    <li>Estás aquí: </li>
                    <li><a href="../admin/" class="glyphicons globe"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/crm.php">Gestión de CRM</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">
                    <!-- heading -->
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Gestión de CRM</h2>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <h5><a href="../admin/index.php" class="glyphicons no-js unshare"><i></i>Regresar</a></h5>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <!-- // END heading -->
                    
                    <!-- contenido interno -->
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5 style="text-align: justify;">
                                        A continuación encontrará el módulo de gestión de contactos CRM. Puede crear, editar y eliminar contactos, 
                                        así como realizar seguimiento de cada uno de ellos. Use los filtros y la búsqueda para encontrar contactos específicos.
                                    </h5>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-2">
                                    <h5>
                                        <a href="#" id="btnNuevoContacto" class="glyphicons no-js circle_plus">
                                            <i></i><span>Nuevo Contacto</span>
                                        </a>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="widget widget-heading-simple widget-body-white">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading glyphicons list"><i></i>Listado de Contactos CRM</h4>
                        </div>
                        <!-- // Widget heading END -->
                        
                        <div class="widget-body" style="overflow-x: auto;">
                            <!-- Table elements-->
                            <div class="table-responsive table container">
                                <table id="tablaCRM" class="display table table-striped table-condensed table-primary table-vertical-center js-table-sortable">
                                    <!-- Table heading -->
                                    <thead>
                                        <tr>
                                            <th class="center">ID</th>
                                            <th class="center">NOMBRE</th>
                                            <th class="center">EMPRESA</th>
                                            <th class="center">CORREO</th>
                                            <th class="center">CIUDAD</th>
                                            <th class="center">TELÉFONO</th>
                                            <th class="center">MEDIO CONTACTO</th>
                                            <th class="center">ESTADO</th>
                                            <th class="center">RESPONSABLE</th>
                                            <th class="center">PRÓX. CONTACTO</th>
                                            <th class="center">PRIORIDAD</th>
                                            <th class="center">FECHA CREACIÓN</th>
                                            <th class="center">ACCIONES</th>
                                        </tr>
                                    </thead>
                                    <!-- // Table heading END -->
                                    
                                    <!-- Table body -->
                                    <tbody>
                                        <!-- DataTables llenará esto automáticamente -->
                                    </tbody>
                                    <!-- // Table body END -->
                                </table>
                            </div>
                            <!-- // Table elements END -->
                        </div>
                    </div>
                    
                    <div class="separator bottom"></div>
                    <div class="separator bottom"></div>
                    <!-- // END contenido interno -->
                </div>
                <!-- // END inner -->
            </div>
            <!-- // END Contenido General -->
        </div>

        <!-- Modal para Crear/Editar Contacto -->
        <div class="modal fade" id="modalCRM" tabindex="-1" role="dialog" aria-labelledby="modalCRMLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form id="formCRM">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h4 class="modal-title" id="modalCRMLabel">
                                <span id="tituloModal">Nuevo Contacto</span>
                            </h4>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="crmid" name="crmid" value="0">
                            
                            <div class="widget widget-heading-simple widget-body-gray">
                                <div class="widget-body">
                                    <!-- Row 1 -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="control-label">Nombre <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="control-label">Empresa</label>
                                            <input type="text" class="form-control" id="empresa" name="empresa">
                                        </div>
                                    </div>
                                    <div class="clearfix"><br></div>
                                    
                                    <!-- Row 2 -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="control-label">Correo Electrónico <span style="color: red;">*</span></label>
                                            <input type="email" class="form-control" id="correo" name="correo" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="control-label">Teléfono</label>
                                            <input type="tel" class="form-control" id="telefono" name="telefono">
                                        </div>
                                    </div>
                                    <div class="clearfix"><br></div>
                                    
                                    <!-- Row 3 -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="control-label">Ciudad</label>
                                            <input type="text" class="form-control" id="ciudad" name="ciudad">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="control-label">Medio de Contacto</label>
                                            <select class="form-control" id="mediocontacto" name="mediocontacto">
                                                <option value="">Seleccione...</option>
                                                <option value="Email">Email</option>
                                                <option value="Teléfono">Teléfono</option>
                                                <option value="WhatsApp">WhatsApp</option>
                                                <option value="Redes Sociales">Redes Sociales</option>
                                                <option value="Presencial">Presencial</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="clearfix"><br></div>
                                    
                                    <!-- Row 4 -->
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="control-label">Estado de Seguimiento</label>
                                            <select class="form-control" id="estadoseguimiento" name="estadoseguimiento">
                                                <option value="Nuevo">Nuevo</option>
                                                <option value="Contactado">Contactado</option>
                                                <option value="En Seguimiento">En Seguimiento</option>
                                                <option value="Calificado">Calificado</option>
                                                <option value="Cerrado">Cerrado</option>
                                                <option value="Perdido">Perdido</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="control-label">Prioridad</label>
                                            <select class="form-control" id="prioridad" name="prioridad">
                                                <option value="Baja">Baja</option>
                                                <option value="Media" selected>Media</option>
                                                <option value="Alta">Alta</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="control-label">Próximo Contacto</label>
                                            <input type="date" class="form-control" id="fechaproxcontacto" name="fechaproxcontacto">
                                        </div>
                                    </div>
                                    <div class="clearfix"><br></div>
                                    
                                    <!-- Row 5 -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="control-label">Responsable</label>
                                            <input type="text" class="form-control" id="responsable" name="responsable">
                                        </div>
                                    </div>
                                    <div class="clearfix"><br></div>
                                    
                                    <!-- Row 6 -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="control-label">Notas</label>
                                            <textarea class="form-control" id="notas" name="notas" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">
                                <i class="fa fa-times-circle"></i> Cancelar
                            </button>
                            <button type="button" class="btn btn-primary" id="btnGuardar">
                                <i class="fa fa-check-circle"></i> Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /.modal -->

        <div class="clearfix"></div>
        <!-- // Sidebar menu & content wrapper END -->
        <?php include('src/footer.php'); ?>
    </div>
    <!-- // Main Container Fluid END -->
    <?php include('src/global.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/crm.js"></script>
</body>

</html>
