<!-- Sección: Perfil Extendido de Empleado -->
<style>
    /* Estilos personalizados para el Perfil Extendido */
    .perfil-extendido-section {
        background: #dbdbdb;
        padding: 20px;
        border-radius: 8px;
        margin: 40px 20px;
    }

    .section-card {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .section-header {
        background: #393939;
        color: #ffffff;
        padding: 12px 20px;
        border-radius: 6px 6px 0 0;
        margin: -25px -25px 20px -25px;
        font-size: 16px;
        font-weight: 600;
    }

    .section-header i {
        margin-right: 8px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-control,
    .select2-container .select2-selection--single {
        border-radius: 4px;
        border-color: #ced4da;
    }

    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.25);
    }

    .sub-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 6px;
        margin-bottom: 15px;
        border-left: 4px solid #6c757d;
    }

    .sub-section h5 {
        color: #495057;
        margin-top: 0;
        margin-bottom: 15px;
        font-size: 15px;
        font-weight: 600;
    }

    .hijo-item {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 10px;
    }

    .hijo-item .panel-heading {
        background: #e9ecef;
        padding: 10px 15px;
        margin: -15px -15px 15px -15px;
        border-radius: 6px 6px 0 0;
        border-bottom: 1px solid #dee2e6;
    }

    .btn-agregar {
        background: #28a745;
        color: #ffffff;
        border: none;
    }

    .btn-agregar:hover {
        background: #218838;
        color: #ffffff;
    }

    .btn-eliminar {
        background: #dc3545;
        color: #ffffff;
        border: none;
    }

    .btn-eliminar:hover {
        background: #c82333;
        color: #ffffff;
    }

    .btn-guardar {
        background: #6c757d;
        color: #ffffff;
        border: none;
        padding: 10px 30px;
        font-size: 16px;
    }

    .btn-guardar:hover {
        background: #5a6268;
        color: #ffffff;
    }

    .btn-toggle-perfil {
        background: transparent;
        border: none;
        color: #6c757d;
        font-size: 18px;
        cursor: pointer;
        padding: 5px 10px;
        transition: all 0.3s ease;
    }

    .btn-toggle-perfil:hover {
        color: #495057;
    }

    .btn-toggle-perfil i {
        transition: transform 0.3s ease;
    }

    .btn-toggle-perfil.collapsed i {
        transform: rotate(-90deg);
    }

    .archivo-preview {
        margin-top: 10px;
        padding: 10px;
        background: #e9ecef;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .archivo-preview .archivo-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .archivo-preview .archivo-nombre {
        color: #495057;
        font-size: 14px;
    }

    .archivo-preview .archivo-acciones {
        display: flex;
        gap: 5px;
    }

    .archivo-preview .btn-ver-archivo {
        background: #17a2b8;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }

    .archivo-preview .btn-ver-archivo:hover {
        background: #138496;
    }

    .archivo-preview .btn-eliminar-archivo {
        background: #dc3545;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }

    .archivo-preview .btn-eliminar-archivo:hover {
        background: #c82333;
    }

    .select2-container--default .select2-selection--single {
        height: 34px;
        border-color: #ced4da;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 32px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 32px;
    }

    .select2-container--default .select2-selection--multiple {
        border-color: #ced4da;
    }

    label.control-label {
        color: #495057;
        font-weight: 500;
    }
</style>

<div class="perfil-extendido-section" id="seccion-perfil-extendido">
    <div class="row">
        <div class="col-md-12" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h4 class="text-uppercase strong" style="color: #bd272c; margin: 30px 0px;">
                    <i class="fa fa-cogs text-regular fa-fw"></i>
                    Complete su información personal, laboral y familiar
                </h4>
            </div>
            <button type="button" class="btn-toggle-perfil collapsed" data-toggle="collapse" data-target="#collapsePerfilExtendido" aria-expanded="false" title="Contraer/Expandir sección">
                <i class="fa fa-chevron-down"></i>
            </button>
        </div>
    </div>

    <div class="collapse" id="collapsePerfilExtendido">
        <form id="formPerfilExtendido">

            <!-- Sección 1: Información de Residencia y Contacto -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-home"></i> Información de Residencia y Contacto
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label">Dirección Completa:</label>
                            <textarea class="form-control" name="direccion" rows="2" placeholder="Dirección completa de residencia"></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Barrio / Sector:</label>
                            <input type="text" class="form-control" name="barrio" placeholder="Nombre del barrio o sector">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Teléfono Celular: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="telefono" placeholder="Ej: 3001234567" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Departamento: <span class="text-danger">*</span></label>
                            <select class="select2-departamento" style="width: 100%;" name="departamento" id="selectDepartamento" required>
                                <option value="">Seleccione un departamento</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Ciudad / Municipio: <span class="text-danger">*</span></label>
                            <select class="select2-ciudad" style="width: 100%;" name="ciudad" id="selectCiudad" required>
                                <option value="">Primero seleccione un departamento</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Millas LATAM Pass:</label>
                            <input type="text" class="form-control" name="millaslatam" placeholder="Número de millas (opcional)">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">LifeMiles:</label>
                            <input type="text" class="form-control" name="lifemiles" placeholder="Número de millas (opcional)">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 2: Documentación Digital -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-file-image-o"></i> Documentación Digital
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Foto de la Cédula (Ambas caras):</label>
                            <input type="file" class="form-control" name="fotocedula" id="inputFotoCedula" accept="image/*,application/pdf">
                            <small class="text-muted">JPG, PNG o PDF - Máx. 5MB</small>
                            <div id="previewFotoCedula" class="archivo-preview" style="display: none;">
                                <div class="archivo-info">
                                    <i class="fa fa-file"></i>
                                    <span class="archivo-nombre"></span>
                                </div>
                                <div class="archivo-acciones">
                                    <button type="button" class="btn-ver-archivo" onclick="verArchivo('cedula')">
                                        <i class="fa fa-eye"></i> Ver
                                    </button>
                                    <button type="button" class="btn-eliminar-archivo" onclick="eliminarArchivo('cedula')">
                                        <i class="fa fa-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Foto del Pasaporte (Opcional):</label>
                            <input type="file" class="form-control" name="fotopasaporte" id="inputFotoPasaporte" accept="image/*,application/pdf">
                            <small class="text-muted">JPG, PNG o PDF - Máx. 5MB</small>
                            <div id="previewFotoPasaporte" class="archivo-preview" style="display: none;">
                                <div class="archivo-info">
                                    <i class="fa fa-file"></i>
                                    <span class="archivo-nombre"></span>
                                </div>
                                <div class="archivo-acciones">
                                    <button type="button" class="btn-ver-archivo" onclick="verArchivo('pasaporte')">
                                        <i class="fa fa-eye"></i> Ver
                                    </button>
                                    <button type="button" class="btn-eliminar-archivo" onclick="eliminarArchivo('pasaporte')">
                                        <i class="fa fa-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección: Licencia de Conducción -->
            <div class="section-card" id="seccionLicencia">
                <div class="section-header">
                    <i class="fa fa-id-card"></i> Licencia de Conducción
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Foto de la Licencia (Ambas caras):</label>
                            <input type="file" class="form-control" name="fotolicencia" id="inputFotoLicencia" accept="image/*,application/pdf">
                            <small class="text-muted">JPG, PNG o PDF - Máx. 5MB</small>
                            <div id="previewFotoLicencia" class="archivo-preview" style="display: none;">
                                <div class="archivo-info">
                                    <i class="fa fa-file"></i>
                                    <span class="archivo-nombre"></span>
                                </div>
                                <div class="archivo-acciones">
                                    <button type="button" class="btn-ver-archivo" onclick="verArchivo('licencia')">
                                        <i class="fa fa-eye"></i> Ver
                                    </button>
                                    <button type="button" class="btn-eliminar-archivo" onclick="eliminarArchivo('licencia')">
                                        <i class="fa fa-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Área de categorías (oculta hasta que haya foto) -->
                <div id="areaCategoriasLicencia" style="display: none;">
                    <hr>
                    <h5 style="color: #495057; font-weight: 600;">
                        <i class="fa fa-tags"></i> Categorías de la Licencia
                    </h5>
                    <div id="contenedorCategoriasLicencia">
                        <p class="text-muted" id="textoSinCategoriasLicencia">No hay categorías registradas.</p>
                    </div>
                    <button type="button" class="btn btn-agregar btn-sm" id="btnAgregarCategoriaLicencia">
                        <i class="fa fa-plus"></i> Agregar categoría
                    </button>
                </div>
            </div>

            <!-- Sección: Incapacidades -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-hospital-o"></i> Historial de Incapacidades
                </div>

                <div id="contenedorIncapacidades">
                    <p class="text-muted" id="textoSinIncapacidades">No hay incapacidades registradas.</p>
                </div>

                <button type="button" class="btn btn-agregar btn-sm" id="btnAgregarIncapacidad">
                    <i class="fa fa-plus"></i> Agregar Incapacidad
                </button>
            </div>

            <!-- Sección: Contratos -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-file-text-o"></i> Contratos Laborales
                </div>

                <div class="form-group">
                    <label class="control-label">Cargar Contratos (Solo PDF):</label>
                    <input type="file" class="form-control" name="contratos" id="inputContratos" accept="application/pdf" multiple>
                    <small class="text-muted">Puede seleccionar múltiples archivos PDF - Máx. 5MB por archivo</small>
                    <div id="previewContratos" style="margin-top: 15px;"></div>
                </div>
            </div>

            <!-- Sección: Tratamiento de Datos -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-shield"></i> Tratamiento de Datos Personales
                </div>

                <div class="form-group">
                    <label class="control-label">Documento Firmado de Tratamiento de Datos:</label>
                    <input type="file" class="form-control" name="tratamiento_datos" id="inputTratamientoDatos" accept="application/pdf,image/*">
                    <small class="text-muted">JPG, PNG o PDF - Máx. 5MB</small>
                    <div id="previewTratamientoDatos" class="archivo-preview" style="display: none;">
                        <div class="archivo-info">
                            <i class="fa fa-file"></i>
                            <span class="archivo-nombre"></span>
                        </div>
                        <div class="archivo-acciones">
                            <button type="button" class="btn-ver-archivo" onclick="verArchivo('tratamiento_datos')">
                                <i class="fa fa-eye"></i> Ver
                            </button>
                            <button type="button" class="btn-eliminar-archivo" onclick="eliminarArchivo('tratamiento_datos')">
                                <i class="fa fa-trash"></i> Eliminar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección: Reglamento de Trabajo -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-book"></i> Reglamento de Trabajo
                </div>

                <div class="form-group">
                    <label class="control-label">Documento Firmado del Reglamento de Trabajo:</label>
                    <input type="file" class="form-control" name="reglamento_trabajo" id="inputReglamentoTrabajo" accept="application/pdf,image/*">
                    <small class="text-muted">JPG, PNG o PDF - Máx. 5MB</small>
                    <div id="previewReglamentoTrabajo" class="archivo-preview" style="display: none;">
                        <div class="archivo-info">
                            <i class="fa fa-file"></i>
                            <span class="archivo-nombre"></span>
                        </div>
                        <div class="archivo-acciones">
                            <button type="button" class="btn-ver-archivo" onclick="verArchivo('reglamento_trabajo')">
                                <i class="fa fa-eye"></i> Ver
                            </button>
                            <button type="button" class="btn-eliminar-archivo" onclick="eliminarArchivo('reglamento_trabajo')">
                                <i class="fa fa-trash"></i> Eliminar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 3: Información Laboral -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-briefcase"></i> Información Laboral
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Cargo Actual:</label>
                            <input type="text" class="form-control" name="cargo" placeholder="Cargo o posición">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Tipo de Contrato:</label>
                            <select class="select2-tipocontrato" name="tipocontrato">
                                <option value="">Seleccione...</option>
                                <option value="Indefinido">Indefinido</option>
                                <option value="Término Fijo">Término Fijo</option>
                                <option value="Prestación de Servicios">Prestación de Servicios</option>
                                <option value="Obra o Labor">Obra o Labor</option>
                                <option value="Aprendizaje">Aprendizaje</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Fecha de Ingreso:</label>
                            <input type="date" class="form-control" name="fechaingreso">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Días de Vacaciones Disponibles:</label>
                            <input type="number" class="form-control" name="saldovacaciones" placeholder="0" min="0" max="365"
                                <?php
                                $todosLosRoles = array_column($_SESSION['id_rol'], 'rol_id');
                                if (!in_array(1, $todosLosRoles)) {
                                    echo "readonly";
                                }
                                ?>>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 4: Seguridad Social y Salud -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-medkit"></i> Seguridad Social y Salud
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">EPS:</label>
                            <select class="select2-eps" style="width: 100%;" name="eps">
                                <option value="">Seleccione...</option>
                                <option value="Compensar">Compensar</option>
                                <option value="Famisanar">Famisanar</option>
                                <option value="Sanitas">Sanitas</option>
                                <option value="Sura">Sura</option>
                                <option value="Salud Total">Salud Total</option>
                                <option value="Nueva EPS">Nueva EPS</option>
                                <option value="Aliansalud">Aliansalud</option>
                                <option value="Coomeva">Coomeva</option>
                                <option value="SOS">SOS</option>
                                <option value="Cruz Blanca">Cruz Blanca</option>
                                <option value="Medimás">Medimás</option>
                                <option value="Mutual Ser">Mutual Ser</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">Fondo de Pensión:</label>
                            <select class="select2-pension" style="width: 100%;" name="fondopension">
                                <option value="">Seleccione...</option>
                                <option value="Porvenir">Porvenir</option>
                                <option value="Protección">Protección</option>
                                <option value="Colfondos">Colfondos</option>
                                <option value="Old Mutual">Old Mutual</option>
                                <option value="Skandia">Skandia</option>
                                <option value="Colpensiones">Colpensiones</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">Tipo de Sangre:</label>
                            <input type="text" class="form-control" name="tiposangre" placeholder="Ej: A+, O-, AB+">
                            <small class="text-muted">Ingrese su tipo de sangre</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label">Caja de Compensación:</label>
                            <select class="select2-caja" style="width: 100%;" name="cajacompensacion">
                                <option value="">Seleccione...</option>
                                <option value="Cafam">Cafam</option>
                                <option value="Colsubsidio">Colsubsidio</option>
                                <option value="Combarranquilla">Combarranquilla</option>
                                <option value="Comfama">Comfama</option>
                                <option value="Comfandi">Comfandi</option>
                                <option value="Comfasucre">Comfasucre</option>
                                <option value="Comfenalco Antioquia">Comfenalco Antioquia</option>
                                <option value="Comfenalco Atlántico">Comfenalco Atlántico</option>
                                <option value="Comfenalco Bolívar">Comfenalco Bolívar</option>
                                <option value="Comfenalco Santander">Comfenalco Santander</option>
                                <option value="Comfenalco Valle">Comfenalco Valle</option>
                                <option value="Compensar">Compensar</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label">Condiciones de Salud o Enfermedades:</label>
                            <textarea class="form-control" name="condicionesmedicas" rows="3"
                                placeholder="Describa cualquier condición médica relevante (diabetes, hipertensión, alergias, etc.)"></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" id="chkRestricciones">
                                    <strong>Tengo restricciones de movilidad</strong>
                                </label>
                            </div>
                            <textarea class="form-control" name="restriccionesmovilidad" rows="2"
                                id="txtRestricciones" placeholder="Describa las restricciones de movilidad"
                                style="display:none; margin-top: 10px;"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 5: Núcleo Familiar y Emergencias -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-users"></i> Núcleo Familiar y Contacto de Emergencia
                </div>

                <!-- Información del Cónyuge -->
                <div class="sub-section">
                    <h5><i class="fa fa-heart"></i> Información del Cónyuge</h5>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="control-label">Nombre del Esposo(a):</label>
                                <input type="text" class="form-control" name="nombre_conyuge" placeholder="Nombre completo">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Teléfono:</label>
                                <input type="text" class="form-control" name="telefono_conyuge" placeholder="Teléfono">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hijos (Dinámico) -->
                <div class="sub-section">
                    <h5>
                        <i class="fa fa-child"></i> Hijos
                        <button type="button" class="btn btn-agregar btn-xs pull-right" id="btnAgregarHijo">
                            <i class="fa fa-plus"></i> Agregar Hijo
                        </button>
                        <div class="clearfix"></div>
                    </h5>
                    <div id="contenedorHijos">
                        <p class="text-muted" id="textoSinHijos">No se han agregado hijos. Haga clic en "Agregar Hijo" para comenzar.</p>
                    </div>
                </div>

                <!-- Contacto de Emergencia -->
                <div class="sub-section">
                    <h5><i class="fa fa-phone"></i> Contacto de Emergencia <small class="text-muted">(Diferente al cónyuge)</small></h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Nombre Completo:</label>
                                <input type="text" class="form-control" name="nombre_emergencia" placeholder="Nombre completo">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">Parentesco:</label>
                                <input type="text" class="form-control" name="parentesco_emergencia" placeholder="Ej: Hermano, Padre">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">Teléfono:</label>
                                <input type="text" class="form-control" name="telefono_emergencia" placeholder="Teléfono">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 6: Preferencias de Bienestar -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fa fa-plane"></i> Preferencias de Viaje y Alimentación
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Horario de Vuelo Preferido:</label>
                            <div>
                                <label class="radio-inline">
                                    <input type="radio" name="horariovuelopreferido" value="Día"> <i class="fa fa-sun-o"></i> Mañana / Día
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="horariovuelopreferido" value="Tarde"> <i class="fa fa-cloud"></i> Tarde
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="horariovuelopreferido" value="Noche"> <i class="fa fa-moon-o"></i> Noche
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Preferencia de Asiento:</label>
                            <div>
                                <label class="radio-inline">
                                    <input type="radio" name="asientopreferido" value="Ventana"> Ventana
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="asientopreferido" value="Pasillo"> Pasillo
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="asientopreferido" value="Centro"> Centro
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label">Restricciones Alimentarias:</label>
                            <select class="select2-restricciones" style="width: 100%;" name="restriccionesalimentarias[]" multiple="multiple">
                                <option value="Ninguna">Ninguna</option>
                                <option value="Vegetariano">Vegetariano</option>
                                <option value="Vegano">Vegano</option>
                                <option value="Sin Gluten">Sin Gluten (Celíaco)</option>
                                <option value="Sin Lactosa">Sin Lactosa (Intolerancia a la lactosa)</option>
                                <option value="Sin Azúcar">Sin Azúcar (Diabético)</option>
                                <option value="Bajo en Sodio">Bajo en Sodio</option>
                                <option value="Alergia a Maní">Alergia a Maní</option>
                                <option value="Alergia a Mariscos">Alergia a Mariscos</option>
                                <option value="Alergia a Huevo">Alergia a Huevo</option>
                                <option value="Kosher">Kosher</option>
                                <option value="Halal">Halal</option>
                            </select>
                            <small class="text-muted">Puede seleccionar múltiples opciones</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="row">
                <div class="col-md-12 text-center" style="margin-top: 10px;">
                    <button type="submit" class="btn btn-guardar btn-lg">
                        <i class="fa fa-save"></i> Guardar Información Personal
                    </button>
                    <button type="reset" class="btn btn-default btn-lg d-none" style="display: none;">
                        <i class="fa fa-refresh"></i> Limpiar Formulario
                    </button>
                </div>
            </div>

        </form>
    </div> <!-- Fin collapse -->
</div>

<script>
    // ============================================
    // JavaScript para Perfil Extendido (ES6)
    // ============================================

    (function() {
        'use strict';
        
        // Obtener el ID del usuario desde PHP (si se está viendo el perfil de otro usuario)
        const targetUserId = <?php echo isset($_GET['id']) ? intval($_GET['id']) : 'null'; ?>;

        const form = document.getElementById('formPerfilExtendido');
        const contenedorHijos = document.getElementById('contenedorHijos');
        const btnAgregarHijo = document.getElementById('btnAgregarHijo');
        const chkRestricciones = document.getElementById('chkRestricciones');
        const txtRestricciones = document.getElementById('txtRestricciones');
        const selectDepartamento = document.getElementById('selectDepartamento');
        const selectCiudad = document.getElementById('selectCiudad');
        const inputFotoCedula = document.getElementById('inputFotoCedula');
        const inputFotoPasaporte = document.getElementById('inputFotoPasaporte');
        const previewFotoCedula = document.getElementById('previewFotoCedula');
        const previewFotoPasaporte = document.getElementById('previewFotoPasaporte');

        // Elementos de Licencia de Conducción
        const inputFotoLicencia = document.getElementById('inputFotoLicencia');
        const previewFotoLicencia = document.getElementById('previewFotoLicencia');
        const areaCategoriasLicencia = document.getElementById('areaCategoriasLicencia');
        const contenedorCategoriasLicencia = document.getElementById('contenedorCategoriasLicencia');
        const textoSinCategoriasLicencia = document.getElementById('textoSinCategoriasLicencia');
        const btnAgregarCategoriaLicencia = document.getElementById('btnAgregarCategoriaLicencia');

        let contadorHijos = 0;
        let contadorCategoriasLicencia = 0;
        let archivosCargados = {
            cedula: null,
            pasaporte: null,
            licencia: null
        };

        // ============================================
        // Inicializar Select2 en todos los  selects
        // ============================================
        function inicializarSelect2() {
            // Departamentos
            $('.select2-departamento').select2({
                placeholder: 'Seleccione un departamento',
                allowClear: true,
                width: '100%'
            });

            // Ciudades
            $('.select2-ciudad').select2({
                placeholder: 'Primero seleccione un departamento',
                allowClear: true,
                width: '100%'
            });

            // Tipo de contrato
            $('.select2-tipocontrato').select2({
                placeholder: 'Seleccione tipo de contrato',
                allowClear: true,
                width: '100%'
            });

            // EPS - PERMITE ESCRIBIR VALORES PERSONALIZADOS
            $('.select2-eps').select2({
                placeholder: 'Seleccione o escriba su EPS',
                allowClear: true,
                width: '100%'
            });

            // Fondo de Pensión - PERMITE ESCRIBIR VALORES PERSONALIZADOS
            $('.select2-pension').select2({
                placeholder: 'Seleccione o escriba su fondo de pensión',
                allowClear: true,
                width: '100%'
            });

            // Caja de Compensación - PERMITE ESCRIBIR VALORES PERSONALIZADOS
            $('.select2-caja').select2({
                placeholder: 'Seleccione o escriba su caja de compensación',
                allowClear: true,
                width: '100%'
            });

            // Restricciones Alimentarias (múltiple)
            $('.select2-restricciones').select2({
                placeholder: 'Seleccione restricciones alimentarias',
                allowClear: true,
                width: '100%'
            });

            // Género (para hijos que ya existen en el HTML)
            $('.select2-genero').select2({
                placeholder: 'Seleccione género',
                allowClear: true,
                width: '100%'
            });

            // Categorías de licencia (se inicializan también al crear dinámicamente)
            $('.select2-categoria-licencia').select2({
                placeholder: 'Seleccione categoría',
                allowClear: true,
                width: '100%'
            });

            // Tipo de servicio licencia
            $('.select2-tipo-servicio').select2({
                placeholder: 'Seleccione tipo',
                allowClear: true,
                width: '100%'
            });
        }

        // ============================================
        // Cargar departamentos desde la base de datos
        // ============================================
        async function cargarDepartamentos() {
            try {
                const response = await fetch('controllers/EmpleadoController.php?opc=obtenerDepartamentos');
                const resultado = await response.json();

                if (resultado.success && resultado.data) {
                    resultado.data.forEach(dept => {
                        const option = document.createElement('option');
                        option.value = dept.id; // zone_id
                        option.textContent = dept.nombre; // zone
                        option.setAttribute('data-nombre', dept.nombre); // Guardamos el nombre también
                        selectDepartamento.appendChild(option);
                    });

                    // Reinicializar Select2 para departamentos
                    $('.select2-departamento').select2('destroy');
                    $('.select2-departamento').select2({
                        placeholder: 'Seleccione un departamento',
                        allowClear: true,
                        width: '100%'
                    });
                }
            } catch (error) {
                console.error('Error al cargar departamentos:', error);
                mostrarMensaje('error', 'No se pudieron cargar los departamentos');
            }
        }

        // ============================================
        // Cargar ciudades según departamento seleccionado
        // ============================================
        async function cargarCiudades(zoneId) {
            // Limpiar ciudades
            selectCiudad.innerHTML = '<option value="">Seleccione una ciudad</option>';

            if (!zoneId) {
                $('.select2-ciudad').select2('destroy');
                $('.select2-ciudad').select2({
                    placeholder: 'Primero seleccione un departamento',
                    allowClear: true,
                    width: '100%'
                });
                return;
            }

            try {
                const response = await fetch(`controllers/EmpleadoController.php?opc=obtenerCiudades&zone_id=${zoneId}`);
                const resultado = await response.json();

                if (resultado.success && resultado.data) {
                    resultado.data.forEach(ciudad => {
                        const option = document.createElement('option');
                        option.value = ciudad.id; // area_id
                        option.textContent = ciudad.nombre; // area
                        selectCiudad.appendChild(option);
                    });

                    // Reinicializar Select2 para ciudades
                    $('.select2-ciudad').select2('destroy');
                    $('.select2-ciudad').select2({
                        placeholder: 'Seleccione una ciudad',
                        allowClear: true,
                        width: '100%'
                    });
                }
            } catch (error) {
                console.error('Error al cargar ciudades:', error);
                mostrarMensaje('error', 'No se pudieron cargar las ciudades');
            }
        }

        // Escuchar cambio de departamento
        if (selectDepartamento) {
            $(selectDepartamento).on('change', function() {
                const zoneId = this.value;
                cargarCiudades(zoneId);
            });
        }

        // ============================================
        // Obtener y cargar perfil existente del usuario
        // ============================================
        async function obtenerYCargarPerfil() {
            try {
                // Construir URL con userId si existe
                let url = 'controllers/EmpleadoController.php?opc=obtenerPerfil';
                if (targetUserId !== null) {
                    url += '&userId=' + targetUserId;
                }
                
                const response = await fetch(url);
                const resultado = await response.json();

                console.log('Perfil obtenido:', resultado);

                if (resultado.success && resultado.data) {
                    poblarFormulario(resultado.data);
                } else {
                    console.log('No hay datos previos de perfil extendido');
                }
            } catch (error) {
                console.error('Error al obtener perfil:', error);
                mostrarMensaje('error', 'Error al cargar datos del perfil');
            }
        }

        // ============================================
        // Poblar formulario con datos existentes
        // ============================================
        function poblarFormulario(datos) {
            if (!datos) return;

            console.log(datos)
            
            // Función helper para setear valores de forma segura
            const setFieldValue = (name, value) => {
                const field = form.querySelector(`[name="${name}"]`);
                if (field && value) field.value = value;
            };

            // Sección 1: Información de Residencia
            if (datos.personal) {
                const p = datos.personal;
                
                setFieldValue('direccion', p.direccion);
                setFieldValue('barrio', p.barrio);
                setFieldValue('telefono', p.telefono);
                setFieldValue('millaslatam', p.millaslatam);
                setFieldValue('lifemiles', p.lifemiles);

                // Departamento y ciudad - cargar después de que se carguen las opciones
                if (p.departamento) {
                    setTimeout(() => {
                        const optDept = Array.from(selectDepartamento.options).find(opt =>
                            opt.textContent.toLowerCase() === p.departamento.toLowerCase()
                        );
                        if (optDept) {
                            selectDepartamento.value = optDept.value;
                            $(selectDepartamento).trigger('change');

                            // Cargar ciudad después de cargar departamento
                            if (p.ciudad) {
                                setTimeout(() => {
                                    const optCity = Array.from(selectCiudad.options).find(opt =>
                                        opt.textContent.toLowerCase() === p.ciudad.toLowerCase()
                                    );
                                    if (optCity) {
                                        selectCiudad.value = optCity.value;
                                        $(selectCiudad).trigger('change');
                                    }
                                }, 500);
                            }
                        }
                    }, 1000);
                }

                // Sección 3: Información Laboral
                setFieldValue('cargo', p.cargo);
                setFieldValue('fechaingreso', p.fechaingreso);
                setFieldValue('saldovacaciones', p.saldovacaciones);
                
                // Tipo de contrato (select2)
                if (p.tipocontrato) {
                    $('[name="tipocontrato"]').val(p.tipocontrato).trigger('change');
                }

                // Sección 4: Seguridad Social
                // Para Select2, usar jQuery .val() y .trigger('change')
                if (p.eps) {
                    $('[name="eps"]').val(p.eps).trigger('change');
                }
                if (p.fondopension) {
                    $('[name="fondopension"]').val(p.fondopension).trigger('change');
                }
                if (p.cajacompensacion) {
                    $('[name="cajacompensacion"]').val(p.cajacompensacion).trigger('change');
                }
                
                setFieldValue('tiposangre', p.tiposangre);
                setFieldValue('condicionesmedicas', p.condicionesmedicas);

                // Restricciones de movilidad
                if (p.restriccionesmovilidad && p.restriccionesmovilidad.trim() !== '') {
                    if (chkRestricciones) {
                        chkRestricciones.checked = true;
                        txtRestricciones.style.display = 'block';
                        txtRestricciones.value = p.restriccionesmovilidad;
                    }
                }

                // Archivos - mostrar si existen
                if (p.rutafotocedula) {
                    mostrarArchivoExistente('cedula', p.rutafotocedula);
                }
                if (p.rutafotopasaporte) {
                    mostrarArchivoExistente('pasaporte', p.rutafotopasaporte);
                }

                // Licencia de conducción
                if (p.rutafotolicencia) {
                    mostrarArchivoExistente('licencia', p.rutafotolicencia);
                    if (areaCategoriasLicencia) {
                        areaCategoriasLicencia.style.display = 'block';
                    }
                }
            }

            // Categorías de licencia
            if (datos.categorias_licencia && Array.isArray(datos.categorias_licencia) && datos.categorias_licencia.length > 0) {
                datos.categorias_licencia.forEach(cat => {
                    agregarCategoriaLicencia();
                    const ultimo = contenedorCategoriasLicencia.lastElementChild;
                    if (ultimo) {
                        const selectCategoria = ultimo.querySelector('[name="categoria_licencia[]"]');
                        const selectServicio = ultimo.querySelector('[name="tiposervicio_licencia[]"]');
                        const inputFecha = ultimo.querySelector('[name="fechavigencia_licencia[]"]');

                        if (selectCategoria && cat.categoria) {
                            $(selectCategoria).val(cat.categoria).trigger('change');
                        }
                        if (selectServicio && cat.tiposervicio) {
                            $(selectServicio).val(cat.tiposervicio).trigger('change');
                        }
                        if (inputFecha && cat.fechavigencia) {
                            inputFecha.value = cat.fechavigencia;
                        }
                    }
                });
            }

            // Sección 5: Preferencias
            if (datos.preferencias) {
                const pref = datos.preferencias;

                // Horario de vuelo preferido (radio button)
                if (pref.horariovuelopreferido) {
                    const radioHorario = form.querySelector(`[name="horariovuelopreferido"][value="${pref.horariovuelopreferido}"]`);
                    if (radioHorario) radioHorario.checked = true;
                }

                // Asiento preferido (radio button)
                if (pref.asientopreferido) {
                    const radioAsiento = form.querySelector(`[name="asientopreferido"][value="${pref.asientopreferido}"]`);
                    if (radioAsiento) radioAsiento.checked = true;
                }

                // Restricciones alimentarias (múltiple)
                if (pref.restriccionesalimentarias) {
                    const valores = pref.restriccionesalimentarias.split(', ').map(v => v.trim());
                    $('[name="restriccionesalimentarias[]"]').val(valores).trigger('change');
                }
            }

            // Sección 6: Familia
            if (datos.familia && Array.isArray(datos.familia)) {
                datos.familia.forEach(familiar => {
                    if (familiar.parentesco === 'Esposo/a') {
                        // Cónyuge
                        setFieldValue('nombre_conyuge', familiar.nombrecompleto);
                        setFieldValue('telefono_conyuge', familiar.telefono);
                    } else if (familiar.parentesco === 'Hijo') {
                        // Hijo - agregar dinámicamente
                        agregarHijo();
                        const ultimoHijo = contenedorHijos.lastElementChild;
                        if (ultimoHijo) {
                            const inputNombre = ultimoHijo.querySelector('[name="hijo_nombre[]"]');
                            const inputFecha = ultimoHijo.querySelector('[name="hijo_fecha[]"]');
                            const selectGenero = ultimoHijo.querySelector('[name="hijo_genero[]"]');
                            
                            if (inputNombre && familiar.nombrecompleto) inputNombre.value = familiar.nombrecompleto;
                            if (inputFecha && familiar.fechanacimiento) inputFecha.value = familiar.fechanacimiento;
                            if (selectGenero && familiar.genero) {
                                $(selectGenero).val(familiar.genero).trigger('change');
                            }
                        }
                    } else {
                        // Cualquier otro parentesco se asume como contacto de emergencia
                        setFieldValue('nombre_emergencia', familiar.nombrecompleto);
                        setFieldValue('telefono_emergencia', familiar.telefono);
                        if (familiar.parentesco && familiar.parentesco !== 'Contacto de Emergencia') {
                            setFieldValue('parentesco_emergencia', familiar.parentesco);
                        }
                    }
                });
            }

            // Archivos adicionales - tratamiento de datos y reglamento
            if (datos.personal) {
                if (datos.personal.tratamiento_datos) {
                    archivosCargados['tratamiento_datos'] = datos.personal.tratamiento_datos;
                    mostrarPreviewArchivo('tratamiento_datos', datos.personal.tratamiento_datos.split('/').pop());
                }
                if (datos.personal.reglamento_trabajo) {
                    archivosCargados['reglamento_trabajo'] = datos.personal.reglamento_trabajo;
                    mostrarPreviewArchivo('reglamento_trabajo', datos.personal.reglamento_trabajo.split('/').pop());
                }
            }

            // Sección 7: Incapacidades
            if (datos.incapacidades && Array.isArray(datos.incapacidades) && datos.incapacidades.length > 0) {
                datos.incapacidades.forEach(incapacidad => {
                    agregarIncapacidad();
                    const ultimaIncapacidad = contenedorIncapacidades.lastElementChild;
                    if (ultimaIncapacidad) {
                        const inputDesde = ultimaIncapacidad.querySelector('[name="incapacidad_desde[]"]');
                        const inputHasta = ultimaIncapacidad.querySelector('[name="incapacidad_hasta[]"]');
                        
                        if (inputDesde && incapacidad.fecha_desde) inputDesde.value = incapacidad.fecha_desde;
                        if (inputHasta && incapacidad.fecha_hasta) inputHasta.value = incapacidad.fecha_hasta;
                        
                        // Mostrar archivo existente si existe
                        if (incapacidad.url_archivo && incapacidad.url_archivo.trim() !== '') {
                            const previewDiv = ultimaIncapacidad.querySelector('.preview-incapacidad-archivo');
                            const spanNombre = ultimaIncapacidad.querySelector('.preview-incapacidad-archivo .archivo-nombre');
                            const btnVer = ultimaIncapacidad.querySelector('.btn-ver-archivo-incapacidad');
                            
                            if (previewDiv && spanNombre && btnVer) {
                                const nombreArchivo = incapacidad.url_archivo.split('/').pop();
                                spanNombre.textContent = nombreArchivo;
                                previewDiv.style.display = 'block';
                                
                                // Guardar la ruta en un atributo data
                                previewDiv.setAttribute('data-ruta-archivo', incapacidad.url_archivo);
                                
                                // Configurar el botón ver con la función helper
                                btnVer.onclick = function() {
                                    const urlCompleta = construirUrlArchivo(incapacidad.url_archivo);
                                    window.open(urlCompleta, '_blank');
                                };
                            }
                        }
                    }
                });
            }

            // Sección 8: Contratos
            if (datos.contratos && Array.isArray(datos.contratos) && datos.contratos.length > 0) {
                datos.contratos.forEach(contrato => {
                    if (contrato.url_archivo && contrato.url_archivo.trim() !== '') {
                        // Guardar la ruta del contrato existente
                        contratosExistentes.push(contrato.url_archivo);
                        
                        const nombreArchivo = contrato.url_archivo.split('/').pop();
                        const contratoHTML = `
                        <div class="archivo-preview" style="margin-bottom: 10px;" data-ruta-contrato="${contrato.url_archivo}">
                            <div class="archivo-info">
                                <i class="fa fa-file-pdf-o"></i>
                                <span class="archivo-nombre">${nombreArchivo}</span>
                            </div>
                            <div class="archivo-acciones">
                                <button type="button" class="btn-ver-archivo btn-ver-contrato" data-ruta="${contrato.url_archivo}">
                                    <i class="fa fa-eye"></i> Ver
                                </button>
                                <button type="button" class="btn-eliminar-archivo btn-eliminar-contrato-existente" data-ruta="${contrato.url_archivo}">
                                    <i class="fa fa-trash"></i> Eliminar
                                </button>
                            </div>
                        </div>
                    `;
                        if (previewContratos) {
                            previewContratos.insertAdjacentHTML('beforeend', contratoHTML);
                        }
                    }
                });
                
                // Agregar event listeners
                document.querySelectorAll('.btn-ver-contrato').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const ruta = this.getAttribute('data-ruta');
                        const urlCompleta = construirUrlArchivo(ruta);
                        window.open(urlCompleta, '_blank');
                    });
                });
                
                document.querySelectorAll('.btn-eliminar-contrato-existente').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const ruta = this.getAttribute('data-ruta');
                        // Eliminar del array de contratos existentes
                        contratosExistentes = contratosExistentes.filter(c => c !== ruta);
                        // Eliminar el elemento visual
                        this.closest('.archivo-preview').remove();
                    });
                });
            }

            console.log('Formulario poblado exitosamente');

            // Ya no es necesario re-trigger porque lo hacemos al setear valores
            // setTimeout(() => {
            //     $('.select2-eps').trigger('change');
            //     $('.select2-pension').trigger('change');
            //     $('.select2-caja').trigger('change');
            //     $('.select2-tipocontrato').trigger('change');
            // }, 500);
        }

        // ============================================
        // Mostrar archivo existente en preview
        // ============================================
        function mostrarArchivoExistente(tipo, ruta) {
            let preview;
            if (tipo === 'cedula') {
                preview = previewFotoCedula;
            } else if (tipo === 'pasaporte') {
                preview = previewFotoPasaporte;
            } else if (tipo === 'licencia') {
                preview = previewFotoLicencia;
            }
            const nombreArchivo = ruta.split('/').pop();

            if (preview) {
                const spanNombre = preview.querySelector('.archivo-nombre');
                if (spanNombre) {
                    spanNombre.textContent = nombreArchivo;
                    preview.style.display = 'flex';
                    archivosCargados[tipo] = ruta; // Guardar ruta completa
                }
            }
        }

        // ============================================
        // Ver/Abrir archivo
        // ============================================
        window.verArchivo = function(tipo) {
            const ruta = archivosCargados[tipo];

            if (!ruta) {
                mostrarMensaje('warning', 'No hay archivo para visualizar');
                return;
            }

            // Usar la función helper para construir la URL
            const urlCompleta = construirUrlArchivo(ruta);
            console.log('Abriendo archivo:', urlCompleta);
            window.open(urlCompleta, '_blank');
        };
        
        // Función helper para construir URLs de archivos correctamente
        window.construirUrlArchivo = function(ruta) {
            if (!ruta) return '';
            
            let urlCompleta = ruta;

            // Si la ruta empieza con 'assets/', es una ruta desde la raíz del proyecto
            // Necesitamos construir la URL completa considerando la ubicación actual
            if (ruta.startsWith('assets/')) {
                // Obtener la URL base (protocolo + host + path hasta la raíz del proyecto)
                const pathArray = window.location.pathname.split('/');
                // Encontrar 'admin' en la ruta y construir la base desde ahí
                const adminIndex = pathArray.indexOf('admin');

                if (adminIndex > 0) {
                    // Construir ruta base hasta antes de 'admin'
                    const basePath = pathArray.slice(0, adminIndex).join('/');
                    urlCompleta = basePath + '/' + ruta;
                } else {
                    // Fallback: usar ruta relativa
                    urlCompleta = '../../' + ruta;
                }
            }
            
            return urlCompleta;
        };

        // ============================================
        // Eliminar archivo
        // ============================================
        window.eliminarArchivo = async function(tipo) {
            // Confirmación especial para licencia (también elimina categorías)
            let mensajeConfirmacion = '¿Está seguro de eliminar este archivo?';
            if (tipo === 'licencia') {
                mensajeConfirmacion = '¿Está seguro? Al eliminar la foto de la licencia también se eliminarán todas las categorías asociadas.';
            }

            if (!confirm(mensajeConfirmacion)) {
                return;
            }

            let preview, input;
            if (tipo === 'cedula') {
                preview = previewFotoCedula;
                input = inputFotoCedula;
            } else if (tipo === 'pasaporte') {
                preview = previewFotoPasaporte;
                input = inputFotoPasaporte;
            } else if (tipo === 'licencia') {
                preview = previewFotoLicencia;
                input = inputFotoLicencia;

                // Eliminar todas las categorías visualmente y del contenedor
                const bloques = contenedorCategoriasLicencia.querySelectorAll('.hijo-item');
                bloques.forEach(bloque => bloque.remove());
                if (textoSinCategoriasLicencia) {
                    textoSinCategoriasLicencia.style.display = 'block';
                }
                if (areaCategoriasLicencia) {
                    areaCategoriasLicencia.style.display = 'none';
                }
            }

            // Si hay un archivo guardado en el servidor, eliminarlo
            if (archivosCargados[tipo] && typeof archivosCargados[tipo] === 'string' && archivosCargados[tipo].includes('assets/')) {
                try {
                    // Construir URL con userId si existe
                    let url = `controllers/FileUploadController.php?tipo=${tipo}`;
                    if (targetUserId !== null) {
                        url += `&userId=${targetUserId}`;
                    }
                    
                    const response = await fetch(url, {
                        method: 'DELETE'
                    });

                    const resultado = await response.json();

                    if (!resultado.success) {
                        console.warn(`Advertencia al eliminar archivo del servidor: ${resultado.message}`);
                    }
                } catch (error) {
                    console.error('Error al eliminar archivo del servidor:', error);
                }
            }

            // Limpiar preview
            if (preview) {
                preview.style.display = 'none';
                const spanNombre = preview.querySelector('.archivo-nombre');
                if (spanNombre) spanNombre.textContent = '';
            }

            // Limpiar input
            if (input) {
                input.value = '';
            }

            // Eliminar referencia
            archivosCargados[tipo] = null;

            mostrarMensaje('success', 'Archivo eliminado correctamente');
        };

        // ============================================
        // Mostrar/ocultar campo de restricciones de movilidad
        // ============================================
        if (chkRestricciones) {
            chkRestricciones.addEventListener('change', function() {
                txtRestricciones.style.display = this.checked ? 'block' : 'none';
                if (!this.checked) {
                    txtRestricciones.value = '';
                }
            });
        }

        // ============================================
        // Agregar hijo dinámicamente
        // ============================================
        if (btnAgregarHijo) {
            btnAgregarHijo.addEventListener('click', agregarHijo);
        }

        function agregarHijo() {
            contadorHijos++;

            // Ocultar texto de "sin hijos"
            const textoSinHijos = document.getElementById('textoSinHijos');
            if (textoSinHijos) {
                textoSinHijos.style.display = 'none';
            }

            const hijoHTML = `
            <div class="hijo-item" data-hijo="${contadorHijos}">
                <div class="panel-heading">
                    <strong>Hijo</strong>
                    <button type="button" class="btn btn-eliminar btn-xs pull-right btn-eliminar-hijo" 
                            data-hijo="${contadorHijos}">
                        <i class="fa fa-trash"></i> Eliminar
                    </button>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label>Nombre Completo:</label>
                                <input type="text" class="form-control" name="hijo_nombre[]" 
                                       placeholder="Nombre del hijo" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Fecha de Nacimiento:</label>
                                <input type="date" class="form-control" name="hijo_fecha[]">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Género:</label>
                                <select class="select2-genero" style="width: 100%;" name="hijo_genero[]">
                                    <option value="">Seleccione...</option>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

            contenedorHijos.insertAdjacentHTML('beforeend', hijoHTML);

            // Inicializar Select2 en el select de género recién agregado
            const nuevoSelectGenero = contenedorHijos.querySelector(`[data-hijo="${contadorHijos}"] .select2-genero`);
            if (nuevoSelectGenero) {
                $(nuevoSelectGenero).select2({
                    placeholder: 'Seleccione género',
                    allowClear: true,
                    width: '100%'
                });
            }

            // Agregar evento al botón eliminar
            const btnEliminar = contenedorHijos.querySelector(`[data-hijo="${contadorHijos}"] .btn-eliminar-hijo`);
            if (btnEliminar) {
                btnEliminar.addEventListener('click', eliminarHijo);
            }
        }

        function eliminarHijo(e) {
            const hijoId = e.currentTarget.getAttribute('data-hijo');
            const hijoElement = contenedorHijos.querySelector(`.hijo-item[data-hijo="${hijoId}"]`);
            if (hijoElement) {
                hijoElement.remove();
            }

            // Mostrar texto si no hay hijos
            if (contenedorHijos.querySelectorAll('.hijo-item').length === 0) {
                const textoSinHijos = document.getElementById('textoSinHijos');
                if (textoSinHijos) {
                    textoSinHijos.style.display = 'block';
                }
            }
        }

        // ============================================
        // Agregar categoría de licencia dinámicamente
        // ============================================
        if (btnAgregarCategoriaLicencia) {
            btnAgregarCategoriaLicencia.addEventListener('click', agregarCategoriaLicencia);
        }

        function agregarCategoriaLicencia() {
            contadorCategoriasLicencia++;

            // Ocultar texto "sin categorías"
            if (textoSinCategoriasLicencia) {
                textoSinCategoriasLicencia.style.display = 'none';
            }

            const categoriasHTML = `
            <div class="hijo-item" data-categoria-licencia="${contadorCategoriasLicencia}">
                <div class="panel-heading">
                    <strong>Categoría de Licencia</strong>
                    <button type="button" class="btn btn-eliminar btn-xs pull-right btn-eliminar-categoria-licencia"
                            data-categoria-licencia="${contadorCategoriasLicencia}">
                        <i class="fa fa-trash"></i> Eliminar
                    </button>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Categoría: <span class="text-danger">*</span></label>
                                <select class="select2-categoria-licencia" style="width: 100%;" name="categoria_licencia[]">
                                    <option value="">Seleccione...</option>
                                    <option value="A1">A1 - Motocicletas hasta 125 c.c.</option>
                                    <option value="A2">A2 - Motocicletas, motociclos y mototriciclos más de 125 c.c.</option>
                                    <option value="B1">B1 - Automóviles, camperos, camionetas y microbuses de servicio particular</option>
                                    <option value="B2">B2 - Camiones rígidos, busetas y buses para el servicio particular</option>
                                    <option value="B3">B3 - Vehículos articulados de servicio particular</option>
                                    <option value="C1">C1 - Automóviles, camperos, camionetas y microbuses de servicio público</option>
                                    <option value="C2">C2 - Camiones rígidos, busetas y buses para el servicio público</option>
                                    <option value="C3">C3 - Vehículos articulados para el servicio público</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tipo Servicio: <span class="text-danger">*</span></label>
                                <select class="select2-tipo-servicio" style="width: 100%;" name="tiposervicio_licencia[]">
                                    <option value="">Seleccione...</option>
                                    <option value="Particular">Particular</option>
                                    <option value="Público">Público</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fecha Vigencia: <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="fechavigencia_licencia[]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

            contenedorCategoriasLicencia.insertAdjacentHTML('beforeend', categoriasHTML);

            // Inicializar Select2 en el nuevo bloque
            const nuevoBloque = contenedorCategoriasLicencia.querySelector(`[data-categoria-licencia="${contadorCategoriasLicencia}"]`);
            if (nuevoBloque) {
                $(nuevoBloque.querySelector('.select2-categoria-licencia')).select2({
                    placeholder: 'Seleccione categoría',
                    allowClear: true,
                    width: '100%'
                });
                $(nuevoBloque.querySelector('.select2-tipo-servicio')).select2({
                    placeholder: 'Seleccione tipo',
                    allowClear: true,
                    width: '100%'
                });
            }

            // Evento eliminar
            const btnEliminar = contenedorCategoriasLicencia.querySelector(`.btn-eliminar-categoria-licencia[data-categoria-licencia="${contadorCategoriasLicencia}"]`);
            if (btnEliminar) {
                btnEliminar.addEventListener('click', eliminarCategoriaLicencia);
            }
        }

        function eliminarCategoriaLicencia(e) {
            const categoriaId = e.currentTarget.getAttribute('data-categoria-licencia');
            const categoriaElement = contenedorCategoriasLicencia.querySelector(`.hijo-item[data-categoria-licencia="${categoriaId}"]`);
            if (categoriaElement) {
                categoriaElement.remove();
            }

            // Mostrar texto si no hay categorías
            if (contenedorCategoriasLicencia.querySelectorAll('.hijo-item').length === 0) {
                if (textoSinCategoriasLicencia) {
                    textoSinCategoriasLicencia.style.display = 'block';
                }
            }
        }

        // ============================================
        // Agregar incapacidad dinámicamente
        // ============================================
        const contenedorIncapacidades = document.getElementById('contenedorIncapacidades');
        const btnAgregarIncapacidad = document.getElementById('btnAgregarIncapacidad');
        let contadorIncapacidades = 0;
        let incapacidadesArchivos = {};

        if (btnAgregarIncapacidad) {
            btnAgregarIncapacidad.addEventListener('click', agregarIncapacidad);
        }

        function agregarIncapacidad() {
            contadorIncapacidades++;

            const textoSinIncapacidades = document.getElementById('textoSinIncapacidades');
            if (textoSinIncapacidades) {
                textoSinIncapacidades.style.display = 'none';
            }

            const incapacidadHTML = `
            <div class="hijo-item" data-incapacidad="${contadorIncapacidades}">
                <div class="panel-heading">
                    <strong>Incapacidad</strong>
                    <button type="button" class="btn btn-eliminar btn-xs pull-right btn-eliminar-incapacidad" 
                            data-incapacidad="${contadorIncapacidades}">
                        <i class="fa fa-trash"></i> Eliminar
                    </button>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Fecha Desde:</label>
                                <input type="date" class="form-control" name="incapacidad_desde[]" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Fecha Hasta:</label>
                                <input type="date" class="form-control" name="incapacidad_hasta[]" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Archivo (PDF o Imagen): <span class="text-danger">*</span></label>
                                <input type="file" class="form-control incapacidad-archivo" 
                                       data-incapacidad="${contadorIncapacidades}"
                                       accept="image/*,application/pdf">
                                <small class="text-muted">Máx. 5MB - <strong>Obligatorio</strong></small>
                                <div class="preview-incapacidad-archivo" style="display: none; margin-top: 10px;" data-ruta-archivo="">
                                    <div class="archivo-preview">
                                        <div class="archivo-info">
                                            <i class="fa fa-file"></i>
                                            <span class="archivo-nombre"></span>
                                        </div>
                                        <div class="archivo-acciones">
                                            <button type="button" class="btn-ver-archivo-incapacidad">
                                                <i class="fa fa-eye"></i> Ver
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

            contenedorIncapacidades.insertAdjacentHTML('beforeend', incapacidadHTML);

            const btnEliminar = contenedorIncapacidades.querySelector(`[data-incapacidad="${contadorIncapacidades}"] .btn-eliminar-incapacidad`);
            if (btnEliminar) {
                btnEliminar.addEventListener('click', eliminarIncapacidad);
            }
        }

        function eliminarIncapacidad(e) {
            const incapacidadId = e.currentTarget.getAttribute('data-incapacidad');
            const incapacidadElement = contenedorIncapacidades.querySelector(`.hijo-item[data-incapacidad="${incapacidadId}"]`);
            if (incapacidadElement) {
                incapacidadElement.remove();
            }

            delete incapacidadesArchivos[incapacidadId];

            if (contenedorIncapacidades.querySelectorAll('.hijo-item').length === 0) {
                const textoSinIncapacidades = document.getElementById('textoSinIncapacidades');
                if (textoSinIncapacidades) {
                    textoSinIncapacidades.style.display = 'block';
                }
            }
        }

        // ============================================
        // Manejo de archivos - Tratamiento de Datos y Reglamento
        // ============================================
        const inputTratamientoDatos = document.getElementById('inputTratamientoDatos');
        const inputReglamentoTrabajo = document.getElementById('inputReglamentoTrabajo');
        const previewTratamientoDatos = document.getElementById('previewTratamientoDatos');
        const previewReglamentoTrabajo = document.getElementById('previewReglamentoTrabajo');

        if (inputTratamientoDatos) {
            inputTratamientoDatos.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const archivo = this.files[0];
                    archivosCargados['tratamiento_datos'] = archivo;
                    mostrarPreviewArchivo('tratamiento_datos', archivo.name);
                }
            });
        }

        if (inputReglamentoTrabajo) {
            inputReglamentoTrabajo.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const archivo = this.files[0];
                    archivosCargados['reglamento_trabajo'] = archivo;
                    mostrarPreviewArchivo('reglamento_trabajo', archivo.name);
                }
            });
        }

        function mostrarPreviewArchivo(tipo, nombreArchivo) {
            let preview;
            if (tipo === 'tratamiento_datos') {
                preview = previewTratamientoDatos;
            } else if (tipo === 'reglamento_trabajo') {
                preview = previewReglamentoTrabajo;
            }

            if (preview) {
                const spanNombre = preview.querySelector('.archivo-nombre');
                if (spanNombre) {
                    spanNombre.textContent = nombreArchivo;
                    preview.style.display = 'flex';
                }
            }
        }

        // ============================================
        // Manejo de archivos - Contratos (múltiples)
        // ============================================
        const inputContratos = document.getElementById('inputContratos');
        const previewContratos = document.getElementById('previewContratos');
        let contratosArchivos = [];
        let contratosExistentes = []; // Array para almacenar rutas de contratos ya guardados

        if (inputContratos) {
            inputContratos.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    for (let i = 0; i < this.files.length; i++) {
                        const archivo = this.files[i];
                        if (archivo.type === 'application/pdf') {
                            contratosArchivos.push(archivo);
                            agregarContratoPreview(archivo);
                        } else {
                            mostrarMensaje('warning', `El archivo ${archivo.name} no es PDF y será ignorado`);
                        }
                    }
                    this.value = '';
                }
            });
        }

        function agregarContratoPreview(archivo) {
            const contratoId = Date.now() + Math.random();
            const contratoHTML = `
            <div class="archivo-preview" data-contrato="${contratoId}">
                <div class="archivo-info">
                    <i class="fa fa-file-pdf-o"></i>
                    <span class="archivo-nombre">${archivo.name}</span>
                </div>
                <div class="archivo-acciones">
                    <button type="button" class="btn-eliminar-archivo" onclick="eliminarContratoPreview(${contratoId})">
                        <i class="fa fa-trash"></i> Eliminar
                    </button>
                </div>
            </div>
        `;
            previewContratos.insertAdjacentHTML('beforeend', contratoHTML);
        }

        window.eliminarContratoPreview = function(contratoId) {
            const contratoElement = previewContratos.querySelector(`[data-contrato="${contratoId}"]`);
            if (contratoElement) {
                contratoElement.remove();
            }
        };

        // ============================================
        // Enviar formulario
        // ============================================
        if (form) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                try {
                    // Recopilar datos del formulario
                    const formData = new FormData(form);
                    const data = recopilarDatos(formData);

                    // Validar datos
                    if (!validarDatos(data)) {
                        return;
                    }

                    // Mostrar loading
                    mostrarLoading(true);

                    // PASO 1: Subir archivos si hay (solo si el usuario seleccionó archivos nuevos)
                    const archivoCedula = inputFotoCedula?.files[0];
                    const archivoPasaporte = inputFotoPasaporte?.files[0];

                    // Mantener rutas existentes si no hay archivos nuevos
                    if (!archivoCedula && archivosCargados.cedula) {
                        data.personal.rutafotocedula = archivosCargados.cedula;
                    }

                    if (!archivoPasaporte && archivosCargados.pasaporte) {
                        data.personal.rutafotopasaporte = archivosCargados.pasaporte;
                    }

                    // Subir archivo de cédula si hay uno nuevo
                    if (archivoCedula) {
                        mostrarLoading(true, 'Subiendo foto de cédula...');
                        const rutaCedula = await subirArchivo(archivoCedula, 'cedula');
                        if (rutaCedula) {
                            data.personal.rutafotocedula = rutaCedula;
                            archivosCargados.cedula = rutaCedula;
                        }
                    }

                    // Subir archivo de pasaporte si hay uno nuevo
                    if (archivoPasaporte) {
                        mostrarLoading(true, 'Subiendo foto de pasaporte...');
                        const rutaPasaporte = await subirArchivo(archivoPasaporte, 'pasaporte');
                        if (rutaPasaporte) {
                            data.personal.rutafotopasaporte = rutaPasaporte;
                            archivosCargados.pasaporte = rutaPasaporte;
                        }
                    }

                    // ====== LICENCIA DE CONDUCCIÓN ======
                    const archivoLicencia = inputFotoLicencia?.files[0];

                    // Validación: si hay foto de licencia pero no hay categorías
                    const tieneCategorias = contenedorCategoriasLicencia.querySelectorAll('.hijo-item').length > 0;
                    const tieneFotoLicencia = archivoLicencia || (archivosCargados.licencia && typeof archivosCargados.licencia === 'string');

                    if (tieneFotoLicencia && !tieneCategorias) {
                        mostrarLoading(false);
                        mostrarMensaje('warning', 'Debe agregar al menos una categoría de licencia');
                        return;
                    }

                    // Mantener ruta existente si no hay archivo nuevo
                    if (!archivoLicencia && archivosCargados.licencia && typeof archivosCargados.licencia === 'string') {
                        data.personal.rutafotolicencia = archivosCargados.licencia;
                    }

                    // Subir archivo de licencia si hay uno nuevo
                    if (archivoLicencia) {
                        mostrarLoading(true, 'Subiendo foto de licencia...');
                        const rutaLicencia = await subirArchivo(archivoLicencia, 'licencia');
                        if (rutaLicencia) {
                            data.personal.rutafotolicencia = rutaLicencia;
                            archivosCargados.licencia = rutaLicencia;
                        }
                    }

                    // Recopilar categorías de licencia
                    data.categorias_licencia = [];
                    const categoriasElements = contenedorCategoriasLicencia.querySelectorAll('.hijo-item');
                    categoriasElements.forEach(element => {
                        const categoria = element.querySelector('[name="categoria_licencia[]"]')?.value;
                        const tipoServicio = element.querySelector('[name="tiposervicio_licencia[]"]')?.value;
                        const fechaVigencia = element.querySelector('[name="fechavigencia_licencia[]"]')?.value;
                        if (categoria && tipoServicio && fechaVigencia) {
                            data.categorias_licencia.push({
                                categoria: categoria,
                                tiposervicio: tipoServicio,
                                fechavigencia: fechaVigencia
                            });
                        }
                    });

                    // Subir tratamiento de datos si hay archivo nuevo
                    const archivoTratamientoDatos = inputTratamientoDatos?.files[0];
                    if (archivoTratamientoDatos) {
                        mostrarLoading(true, 'Subiendo tratamiento de datos...');
                        const rutaTratamiento = await subirArchivo(archivoTratamientoDatos, 'tratamiento_datos');
                        if (rutaTratamiento) {
                            data.personal.tratamiento_datos = rutaTratamiento;
                        }
                    } else if (archivosCargados.tratamiento_datos && typeof archivosCargados.tratamiento_datos === 'string') {
                        data.personal.tratamiento_datos = archivosCargados.tratamiento_datos;
                    }

                    // Subir reglamento de trabajo si hay archivo nuevo
                    const archivoReglamento = inputReglamentoTrabajo?.files[0];
                    if (archivoReglamento) {
                        mostrarLoading(true, 'Subiendo reglamento de trabajo...');
                        const rutaReglamento = await subirArchivo(archivoReglamento, 'reglamento_trabajo');
                        if (rutaReglamento) {
                            data.personal.reglamento_trabajo = rutaReglamento;
                        }
                    } else if (archivosCargados.reglamento_trabajo && typeof archivosCargados.reglamento_trabajo === 'string') {
                        data.personal.reglamento_trabajo = archivosCargados.reglamento_trabajo;
                    }

                    // Subir archivos de incapacidades (solo se guardan si tienen archivo)
                    data.incapacidades = [];
                    const incapacidadesElements = contenedorIncapacidades.querySelectorAll('.hijo-item');
                    for (let i = 0; i < incapacidadesElements.length; i++) {
                        const element = incapacidadesElements[i];
                        const desde = element.querySelector('[name="incapacidad_desde[]"]')?.value;
                        const hasta = element.querySelector('[name="incapacidad_hasta[]"]')?.value;
                        const archivoInput = element.querySelector('.incapacidad-archivo');
                        const archivo = archivoInput?.files[0];
                        
                        // Verificar si hay un archivo existente (cargado desde BD)
                        const previewDiv = element.querySelector('.preview-incapacidad-archivo');
                        const rutaArchivoExistente = previewDiv?.getAttribute('data-ruta-archivo');
                        
                        if (desde && hasta) {
                            let rutaArchivo = null;
                            
                            // Si hay un archivo nuevo, subirlo
                            if (archivo) {
                                mostrarLoading(true, `Subiendo incapacidad ${i + 1}...`);
                                rutaArchivo = await subirArchivo(archivo, `incapacidad_${Date.now()}_${i}`);
                            } 
                            // Si no hay archivo nuevo pero existe uno previo, usar la ruta guardada
                            else if (rutaArchivoExistente && rutaArchivoExistente.trim() !== '') {
                                rutaArchivo = rutaArchivoExistente;
                            }
                            
                            // Solo agregar si tiene archivo (nuevo o existente)
                            if (rutaArchivo) {
                                data.incapacidades.push({
                                    fecha_desde: desde,
                                    fecha_hasta: hasta,
                                    url_archivo: rutaArchivo
                                });
                            }
                        }
                    }

                    // Subir contratos (múltiples PDFs)
                    data.contratos = [];
                    
                    // Primero, agregar los contratos existentes que no fueron eliminados
                    if (contratosExistentes && contratosExistentes.length > 0) {
                        data.contratos = [...contratosExistentes];
                    }
                    
                    // Luego, subir y agregar los nuevos contratos
                    if (contratosArchivos && contratosArchivos.length > 0) {
                        for (let i = 0; i < contratosArchivos.length; i++) {
                            const contrato = contratosArchivos[i];
                            mostrarLoading(true, `Subiendo contrato ${i + 1} de ${contratosArchivos.length}...`);
                            const rutaContrato = await subirArchivo(contrato, `contrato_${Date.now()}_${i}`);
                            if (rutaContrato) {
                                data.contratos.push(rutaContrato);
                            }
                        }
                    }

                    // PASO 2: Guardar perfil con las rutas de archivos
                    mostrarLoading(true, 'Guardando perfil...');
                    
                    // Preparar datos - incluir userId si se está editando el perfil de otro usuario
                    const requestData = {
                        opc: 'guardarPerfil',
                        ...data
                    };
                    
                    if (targetUserId !== null) {
                        requestData.userId = targetUserId;
                    }
                    
                    console.log('Datos a enviar:', requestData);
                    console.log('Incapacidades:', requestData.incapacidades);
                    console.log('Contratos:', requestData.contratos);
                    
                    const response = await fetch('controllers/EmpleadoController.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(requestData)
                    });

                    const resultado = await response.json();

                    // Ocultar loading
                    mostrarLoading(false);

                    // Mostrar resultado
                    if (resultado.success) {
                        mostrarMensaje('success', resultado.message);
                        // Scroll al inicio
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    } else {
                        mostrarMensaje('error', resultado.message + (resultado.error ? ': ' + resultado.error : ''));
                    }

                } catch (error) {
                    mostrarLoading(false);
                    mostrarMensaje('error', 'Error al enviar los datos: ' + error.message);
                    console.error('Error:', error);
                }
            });
        }

        // ============================================
        // Subir archivo al servidor
        // ============================================
        async function subirArchivo(archivo, tipo) {
            try {
                const formData = new FormData();
                formData.append('archivo', archivo);
                formData.append('tipo', tipo);
                
                // Incluir userId si se está editando el perfil de otro usuario
                if (targetUserId !== null) {
                    formData.append('userId', targetUserId);
                }

                const response = await fetch('controllers/FileUploadController.php', {
                    method: 'POST',
                    body: formData
                });

                const resultado = await response.json();

                if (resultado.success && resultado.data && resultado.data.ruta) {
                    return resultado.data.ruta;
                } else {
                    mostrarMensaje('warning', `No se pudo subir ${tipo}: ${resultado.message}`);
                    return null;
                }
            } catch (error) {
                console.error(`Error subiendo ${tipo}:`, error);
                mostrarMensaje('warning', `Error al subir ${tipo}`);
                return null;
            }
        }

        function recopilarDatos(formData) {
            // Obtener valores de texto de los selects (no solo IDs)
            const departamentoId = formData.get('departamento') || '';
            const ciudadId = formData.get('ciudad') || '';

            // Obtener texto visible de los selects
            const departamentoTexto = selectDepartamento.options[selectDepartamento.selectedIndex]?.text || '';
            const ciudadTexto = selectCiudad.options[selectCiudad.selectedIndex]?.text || '';

            // Datos personales y laborales
            const personal = {
                telefono: formData.get('telefono') || '',
                direccion: formData.get('direccion') || '',
                barrio: formData.get('barrio') || '',
                ciudad: ciudadTexto, // Guardar el nombre de la ciudad
                departamento: departamentoTexto, // Guardar el nombre del departamento
                cargo: formData.get('cargo') || '',
                tipocontrato: formData.get('tipocontrato') || '',
                fechaingreso: formData.get('fechaingreso') || '',
                saldovacaciones: formData.get('saldovacaciones') || 0,
                eps: formData.get('eps') || '',
                fondopension: formData.get('fondopension') || '',
                cajacompensacion: formData.get('cajacompensacion') || '',
                tiposangre: formData.get('tiposangre') || '',
                condicionesmedicas: formData.get('condicionesmedicas') || '',
                restriccionesmovilidad: chkRestricciones?.checked ? formData.get('restriccionesmovilidad') : '',
                millaslatam: formData.get('millaslatam') || '',
                lifemiles: formData.get('lifemiles') || '',
                rutafotocedula: '',
                rutafotopasaporte: '',
                rutafotolicencia: ''
            };

            // Preferencias
            const restriccionesAlim = formData.getAll('restriccionesalimentarias[]');
            const preferencias = {
                horariovuelopreferido: formData.get('horariovuelopreferido') || '',
                asientopreferido: formData.get('asientopreferido') || '',
                restriccionesalimentarias: restriccionesAlim.join(', ')
            };

            // Familia
            const familia = [];

            // Agregar cónyuge si hay datos
            const nombreConyuge = formData.get('nombre_conyuge');
            if (nombreConyuge && nombreConyuge.trim() !== '') {
                familia.push({
                    nombrecompleto: nombreConyuge,
                    parentesco: 'Esposo/a',
                    telefono: formData.get('telefono_conyuge') || '',
                    fechanacimiento: null,
                    genero: null
                });
            }

            // Agregar hijos
            const nombresHijos = formData.getAll('hijo_nombre[]');
            const fechasHijos = formData.getAll('hijo_fecha[]');
            const generosHijos = formData.getAll('hijo_genero[]');

            for (let i = 0; i < nombresHijos.length; i++) {
                if (nombresHijos[i] && nombresHijos[i].trim() !== '') {
                    familia.push({
                        nombrecompleto: nombresHijos[i],
                        parentesco: 'Hijo',
                        fechanacimiento: fechasHijos[i] || null,
                        genero: generosHijos[i] || null,
                        telefono: null
                    });
                }
            }

            // Agregar contacto de emergencia
            const nombreEmergencia = formData.get('nombre_emergencia');
            if (nombreEmergencia && nombreEmergencia.trim() !== '') {
                const parentescoEmergencia = formData.get('parentesco_emergencia') || '';
                familia.push({
                    nombrecompleto: nombreEmergencia,
                    parentesco: parentescoEmergencia ? parentescoEmergencia : 'Contacto de Emergencia',
                    telefono: formData.get('telefono_emergencia') || '',
                    fechanacimiento: null,
                    genero: null
                });
            }

            return {
                personal,
                preferencias,
                familia
            };
        }

        function validarDatos(data) {
            if (!data.personal.telefono || data.personal.telefono.length < 7) {
                mostrarMensaje('warning', 'Por favor ingrese un teléfono válido');
                return false;
            }

            if (!data.personal.departamento) {
                mostrarMensaje('warning', 'Por favor seleccione un departamento');
                return false;
            }

            if (!data.personal.ciudad) {
                mostrarMensaje('warning', 'Por favor seleccione una ciudad');
                return false;
            }

            return true;
        }

        function mostrarLoading(mostrar, mensaje = null) {
            const btnSubmit = form.querySelector('button[type="submit"]');
            if (btnSubmit) {
                btnSubmit.disabled = mostrar;
                if (mostrar) {
                    const textoMensaje = mensaje || 'Guardando...';
                    btnSubmit.innerHTML = `<i class="fa fa-spinner fa-spin"></i> ${textoMensaje}`;
                } else {
                    btnSubmit.innerHTML = '<i class="fa fa-save"></i> Guardar Perfil Extendido';
                }
            }
        }

        function mostrarMensaje(tipo, mensaje) {
            const tipoClase = {
                'success': 'alert-success',
                'error': 'alert-danger',
                'warning': 'alert-warning',
                'info': 'alert-info'
            } [tipo] || 'alert-info';

            const icon = {
                'success': 'fa-check-circle',
                'error': 'fa-exclamation-circle',
                'warning': 'fa-exclamation-triangle',
                'info': 'fa-info-circle'
            } [tipo] || 'fa-info-circle';

            const alertHTML = `
            <div class="alert ${tipoClase} alert-dismissible fade in" role="alert" style="margin-bottom: 20px;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <i class="fa ${icon}"></i> ${mensaje}
            </div>
        `;

            const container = document.getElementById('seccion-perfil-extendido');
            const existingAlert = container.querySelector('.alert');
            if (existingAlert) {
                existingAlert.remove();
            }

            container.insertAdjacentHTML('afterbegin', alertHTML);

            // Auto-cerrar después de 5 segundos
            setTimeout(() => {
                const alert = container.querySelector('.alert');
                if (alert) {
                    alert.classList.remove('in');
                    setTimeout(() => alert.remove(), 150);
                }
            }, 5000);
        }

        // ============================================
        // Inicialización - Esperar a que jQuery y Select2 estén disponibles
        // ============================================

        // Función para verificar si jQuery y Select2 están disponibles
        function iniciarCuandoEsteDisponible() {
            if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                // jQuery y Select2 están disponibles
                $(document).ready(function() {
                    cargarDepartamentos();
                    inicializarSelect2();

                    // Cargar datos existentes del perfil
                    obtenerYCargarPerfil();

                    // Manejar cambios en inputs de archivo para preview
                    if (inputFotoCedula) {
                        inputFotoCedula.addEventListener('change', function() {
                            manejarCambioArchivo('cedula', this.files[0]);
                        });
                    }

                    if (inputFotoPasaporte) {
                        inputFotoPasaporte.addEventListener('change', function() {
                            manejarCambioArchivo('pasaporte', this.files[0]);
                        });
                    }

                    if (inputFotoLicencia) {
                        inputFotoLicencia.addEventListener('change', function() {
                            const archivo = this.files[0];
                            if (archivo) {
                                manejarCambioArchivo('licencia', archivo);
                                // Mostrar área de categorías
                                if (areaCategoriasLicencia) {
                                    areaCategoriasLicencia.style.display = 'block';
                                }
                            }
                        });
                    }

                    // Manejar colapso del formulario
                    $('#collapsePerfilExtendido').on('shown.bs.collapse', function() {
                        $('.btn-toggle-perfil').removeClass('collapsed');
                    });

                    $('#collapsePerfilExtendido').on('hidden.bs.collapse', function() {
                        $('.btn-toggle-perfil').addClass('collapsed');
                    });
                });
            } else {
                // Esperar 100ms y volver a intentar
                setTimeout(iniciarCuandoEsteDisponible, 100);
            }
        }

        // ============================================
        // Manejar cambio de archivo en inputs file
        // ============================================
        function manejarCambioArchivo(tipo, archivo) {
            if (!archivo) return;

            let preview;
            if (tipo === 'cedula') {
                preview = previewFotoCedula;
            } else if (tipo === 'pasaporte') {
                preview = previewFotoPasaporte;
            } else if (tipo === 'licencia') {
                preview = previewFotoLicencia;
            }

            // Validar tipo de archivo
            const tiposPermitidos = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
            if (!tiposPermitidos.includes(archivo.type)) {
                mostrarMensaje('error', 'Tipo de archivo no permitido. Use JPG, PNG o PDF');
                return;
            }

            // Validar tamaño (5MB máximo)
            const maxSize = 5 * 1024 * 1024;
            if (archivo.size > maxSize) {
                mostrarMensaje('error', 'El archivo es muy grande. Tamaño máximo: 5MB');
                return;
            }

            // Mostrar preview
            if (preview) {
                const spanNombre = preview.querySelector('.archivo-nombre');
                if (spanNombre) {
                    spanNombre.textContent = archivo.name;
                    preview.style.display = 'flex';
                }
            }

            // Guardar referencia temporal
            archivosCargados[tipo] = archivo.name;
        }

        // Iniciar la verificación
        iniciarCuandoEsteDisponible();

    })();
</script>