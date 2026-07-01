/**
 * Reporte de Observaciones de Usuarios
 * Compatible con DataTables version antigua
 */

// Variable global para DataTable
var dataTable = null;

// Configuración
var config = {
    tableSelector: '#tablaObservaciones',
    controllerUrl: 'controllers/reporte_observaciones_usuarios.php',
    alertSelector: '#alert-container'
};

/**
 * Mostrar alerta
 */
function showAlert(message, type) {
    type = type || 'info';
    
    var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible" role="alert">' +
                   '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                   '<span aria-hidden="true">&times;</span>' +
                   '</button>' +
                   message +
                   '</div>';
    
    if ($(config.alertSelector).length > 0) {
        $(config.alertSelector).html(alertHtml);
    } else {
        $(config.tableSelector).before('<div id="alert-container">' + alertHtml + '</div>');
    }
}

/**
 * Ocultar alerta
 */
function hideAlert() {
    $(config.alertSelector).fadeOut(function() {
        $(this).empty().show();
    });
}

/**
 * Inicializar DataTable
 */
function initializeDataTable() {
    try {
       
        // Verificar que DataTables esté disponible
        if (!$.fn.dataTable) {
            console.error('DataTables no está disponible');
            showAlert('Error: DataTables no está cargado', 'danger');
            return;
        }
        
        // Limpiar tabla existente
        if (dataTable) {
            try {
                if (typeof dataTable.fnDestroy === 'function') {
                    dataTable.fnDestroy();
                } else if (typeof dataTable.destroy === 'function') {
                    dataTable.destroy();
                }
            } catch (e) {
                console.warn('Error limpiando DataTable:', e);
            }
        }
        
        // Configurar manejo de errores
        if ($.fn.dataTable.ext) {
            $.fn.dataTable.ext.errMode = 'none';
        }
        
        // Inicializar DataTable (versión antigua)
        dataTable = $(config.tableSelector).dataTable({
            "bProcessing": true,
            "bServerSide": true,
            "sAjaxSource": config.controllerUrl + "?action=getObservaciones",
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "iDisplayLength": 25,
            "aLengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "sPaginationType": "full_numbers",
            "aoColumns": [
                {"sWidth": "8%", "sClass": "text-center", "bSortable": true},
                {"sWidth": "10%", "bSortable": true},
                {"sWidth": "8%", "bSortable": true},
                {"sWidth": "8%", "sClass": "text-center", "bSortable": true},
                {"sWidth": "10%", "bSortable": true},
                {"sWidth": "10%", "bSortable": true},
                {"sWidth": "8%", "sClass": "text-center", "bSortable": true},
                {"sWidth": "10%", "bSortable": true},
                {"sWidth": "8%", "bSortable": true},
                {"sWidth": "20%", "bSortable": false}
            ],
            "oLanguage": {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ registros",
                "sZeroRecords": "No se encontraron resultados",
                "sEmptyTable": "Ningún dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sInfoPostFix": "",
                "sSearch": "Buscar:",
                "sUrl": "",
                "sInfoThousands": ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                }
            },
            "fnServerData": function(sSource, aoData, fnCallback, oSettings) {
                // Agregar parámetros adicionales para búsqueda
                var searchValue = '';
                for (var i = 0; i < aoData.length; i++) {
                    if (aoData[i].name === 'sSearch') {
                        searchValue = aoData[i].value;
                        break;
                    }
                }
                
                oSettings.jqXHR = $.ajax({
                    "dataType": 'json',
                    "type": "GET",
                    "url": sSource,
                    "data": aoData,
                    "success": function(data) {
                        if (data && data.aaData && !data.error) {
                            fnCallback(data);
                        } else if (data && data.error) {
                            console.error('Error del servidor:', data.error);
                            showAlert('Error al cargar los datos: ' + data.error, 'danger');
                            // Devolver estructura vacía pero válida
                            fnCallback({
                                sEcho: data.sEcho || 1,
                                iTotalRecords: 0,
                                iTotalDisplayRecords: 0,
                                aaData: []
                            });
                        } else {
                            console.error('Respuesta inválida del servidor:', data);
                            showAlert('Respuesta inválida del servidor', 'danger');
                            fnCallback({
                                sEcho: 1,
                                iTotalRecords: 0,
                                iTotalDisplayRecords: 0,
                                aaData: []
                            });
                        }
                    },
                    "error": function(xhr, error, code) {
                        console.error('Error AJAX:', {error: error, code: code, status: xhr.status, response: xhr.responseText});
                        showAlert('Error de conexión: ' + error, 'danger');
                        // Devolver estructura vacía para evitar que DataTable falle
                        fnCallback({
                            sEcho: 1,
                            iTotalRecords: 0,
                            iTotalDisplayRecords: 0,
                            aaData: []
                        });
                    }
                });
            },
            "fnDrawCallback": function() {
                console.log('Tabla renderizada');
            },
            "fnInitComplete": function() {
                hideAlert();
            }
        });
        
        
    } catch (error) {
        console.error('Error inicializando DataTable:', error);
        showAlert('Error al inicializar la tabla: ' + error.message, 'danger');
    }
}

/**
 * Cargar estadísticas
 */
function loadStatistics() {
    
    $.ajax({
        url: config.controllerUrl,
        type: 'POST',
        data: {
            action: 'obtener_estadisticas'
        },
        dataType: 'json',
        success: function(response) {
            if (response && response.success) {
                $('#total-observaciones').text(response.data.total_observaciones || 0);
                $('#usuarios-con-observaciones').text(response.data.usuarios_con_observaciones || 0);
            } else {
                console.error('Error en respuesta de estadísticas:', response);
                $('#total-observaciones').text('N/A');
                $('#usuarios-con-observaciones').text('N/A');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error cargando estadísticas:', error);
            $('#total-observaciones').text('Error');
            $('#usuarios-con-observaciones').text('Error');
        }
    });
}

/**
 * Recargar tabla
 */
function reloadTable() {
    try {
        if (dataTable) {
            if (typeof dataTable.fnReloadAjax === 'function') {
                dataTable.fnReloadAjax();
            } else {
                initializeDataTable();
            }
        } else {
            initializeDataTable();
        }
        
        loadStatistics();
        
    } catch (error) {
        console.error('Error recargando tabla:', error);
        showAlert('Error al actualizar los datos', 'warning');
    }
}

/**
 * Vincular eventos
 */
function bindEvents() {
    // Limpiar alertas automáticamente después de 10 segundos
    setTimeout(function() {
        hideAlert();
    }, 10000);
}

/**
 * Inicializar todo
 */
function init() {
    // Verificar dependencias
    if (typeof $ === 'undefined') {
        console.error('jQuery no está disponible');
        return;
    }
    
    if (!$.fn.dataTable) {
        console.error('DataTables no está disponible');
        showAlert('Error: DataTables no está cargado', 'danger');
        return;
    }
    
    // Inicializar componentes
    initializeDataTable();
    loadStatistics();
    bindEvents();
}

// Inicializar cuando el documento esté listo
$(document).ready(function() {
    
    // Verificar que estamos en la página correcta
    if ($('#tablaObservaciones').length > 0) {
        
        try {
            // Evitar conflictos con librerías del template
            if (typeof $.fn.uniform !== 'undefined') {
                $.fn.uniform = function() { return this; };
            }
            
            // Esperar un momento para que todas las librerías se carguen
            setTimeout(function() {
                init();
            }, 200);
            
        } catch (e) {
            console.error('Error al inicializar:', e);
            showAlert('Error al inicializar la tabla: ' + e.message, 'danger');
        }
    } else {
        console.log('Elemento #tablaObservaciones no encontrado');
    }
});

// Manejar errores AJAX globales solo para nuestro controlador
$(document).ajaxError(function(event, xhr, settings, thrownError) {
    if (settings.url && settings.url.includes('reporte_observaciones_usuarios.php')) {
        console.error('Error AJAX:', {
            url: settings.url,
            status: xhr.status,
            error: thrownError
        });
        
        if (xhr.status === 403) {
            showAlert('No tiene permisos para esta acción', 'danger');
        } else if (xhr.status === 500) {
            showAlert('Error del servidor', 'danger');
        } else if (xhr.status === 0) {
            showAlert('Error de conexión', 'warning');
        }
    }
});