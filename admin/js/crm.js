/**
 * Script JavaScript para el módulo CRM
 * Compatible con DataTables versión antigua (usando API legacy)
 */

// Variable global para almacenar la instancia de DataTable
let tablaCRM;

// Configuración
const URL_CONTROLLER = 'controllers/Crm.php';

/**
 * Inicialización
 */
$(function() {
    inicializarDataTable();
    configurarEventos();
});

/**
 * Inicializa DataTables con API antigua compatible con el proyecto
 */
function inicializarDataTable() {
    tablaCRM = $('#tablaCRM').dataTable({
        "bProcessing": true,
        "bServerSide": true,
        "sAjaxSource": URL_CONTROLLER + "?action=getElementsAjax",
        "sPaginationType": "bootstrap",
        "aaSorting": [[0, "desc"]],
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ Registros por página",
            "sZeroRecords": "No hay registros que coincidan con la búsqueda",
            "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando 0 a 0 de 0 registros",
            "sInfoFiltered": "(filtrado de _MAX_ registros totales)",
            "sEmptyTable": "No hay datos disponibles",
            "sSearch": "Buscar:",
            "sProcessing": "Procesando...",
            "oPaginate": {
                "sNext": "Siguiente",
                "sPrevious": "Anterior",
                "sFirst": "Inicio",
                "sLast": "Fin"
            }
        },
        "fnServerData": function(sSource, aoData, fnCallback, oSettings) {
            
            oSettings.jqXHR = $.ajax({
                "dataType": 'json',
                "type": "POST",
                "url": sSource,
                "data": aoData,
                "success": function(json) {
                    fnCallback(json);
                },
                "error": function(xhr, error, thrown) {
                    console.error('Error AJAX:', error);
                    console.error('Status:', xhr.status);
                    console.error('Response:', xhr.responseText);
                    mostrarAlerta('error', 'Error', 'No se pudieron cargar los datos');
                }
            });
        },
        "aoColumns": [
            { "mData": "crmid", "sWidth": "50px", "sClass": "center" },
            { "mData": "nombre", "sClass": "center" },
            { "mData": "empresa", "sClass": "center" },
            { "mData": "correo", "sClass": "center" },
            { "mData": "ciudad", "sClass": "center" },
            { "mData": "telefono", "sClass": "center", "bSortable": false },
            { "mData": "mediocontacto", "sClass": "center", "bSortable": false },
            { 
                "mData": "estadoseguimiento",
                "sClass": "center",
                "bSortable": false,
                "mRender": function(data, type, full) {
                    return renderEstadoBadge(data);
                }
            },
            { "mData": "responsable", "sClass": "center" },
            { 
                "mData": "fechaproxcontacto",
                "sClass": "center",
                "bSortable": false,
                "mRender": function(data, type, full) {
                    return data ? formatearFecha(data) : '-';
                }
            },
            { 
                "mData": "prioridad",
                "sClass": "center",
                "bSortable": false,
                "mRender": function(data, type, full) {
                    return renderPrioridadBadge(data);
                }
            },
            { 
                "mData": "fechacreacion",
                "sClass": "center",
                "mRender": function(data, type, full) {
                    return data ? formatearFechaHora(data) : '-';
                }
            },
            {
                "mData": null,
                "bSortable": false,
                "bSearchable": false,
                "sClass": "center",
                "sWidth": "120px",
                "mRender": function(data, type, full) {
                    return `
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-warning btnEditar" data-id="${full.crmid}" title="Editar">
                                <i class="glyphicon glyphicon-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btnEliminar" data-id="${full.crmid}" title="Eliminar">
                                <i class="glyphicon glyphicon-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });
    
}

/**
 * Configura eventos del módulo
 */
function configurarEventos() {
    // Botón nuevo contacto
    $('#btnNuevoContacto').on('click', function(e) {
        e.preventDefault();
        abrirModalNuevo();
    });
    
    // Botón guardar en modal
    $('#btnGuardar').on('click', guardarContacto);
    
    // Eventos de edición y eliminación en la tabla
    $('#tablaCRM').on('click', '.btnEditar', function() {
        const id = $(this).data('id');
        cargarContactoParaEditar(id);
    });
    
    $('#tablaCRM').on('click', '.btnEliminar', function() {
        const id = $(this).data('id');
        confirmarEliminacion(id);
    });
    
    // Limpiar formulario al cerrar modal
    $('#modalCRM').on('hidden.bs.modal', function() {
        limpiarFormulario();
    });
}

/**
 * Abre el modal para crear un nuevo contacto
 */
function abrirModalNuevo() {
    limpiarFormulario();
    document.getElementById('crmid').value = '';
    document.getElementById('modalCRMLabel').textContent = 'Nuevo Contacto CRM';
    $('#modalCRM').modal('show');
}

/**
 * Guarda un contacto (crear o actualizar)
 */
function guardarContacto() {
    const formData = new FormData(document.getElementById('formCRM'));
    formData.append('accion', 'guardar');
    
    const btn = document.getElementById('btnGuardar');
    btn.disabled = true;
    btn.textContent = 'Guardando...';
    
    fetch(URL_CONTROLLER, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            mostrarAlerta(data.icono || 'error', 'Error', data.mensaje);
        } else {
            mostrarAlerta(data.icono || 'success', 'Éxito', data.mensaje);
            $('#modalCRM').modal('hide');
            tablaCRM.fnDraw();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('error', 'Error', 'Ocurrió un error al guardar el contacto');
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Guardar';
    });
}

/**
 * Carga un contacto para editar
 */
function cargarContactoParaEditar(id) {
    const formData = new FormData();
    formData.append('accion', 'consultarPorId');
    formData.append('crmid', id);
    
    fetch(URL_CONTROLLER, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            mostrarAlerta('error', 'Error', data.mensaje);
        } else {
            llenarFormularioConDatos(data);
            document.getElementById('modalCRMLabel').textContent = 'Editar Contacto CRM';
            $('#modalCRM').modal('show');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('error', 'Error', 'No se pudo cargar el contacto');
    });
}

/**
 * Confirma y elimina un contacto
 */
function confirmarEliminacion(id) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: '¿Está seguro?',
            text: "Esta acción no se puede revertir",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#bd272c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            heightAuto: false
        }).then((result) => {
            if (result.isConfirmed) {
                eliminarContacto(id);
            }
        });
    } else {
        if (confirm('¿Está seguro de eliminar este contacto?')) {
            eliminarContacto(id);
        }
    }
}

/**
 * Elimina un contacto
 */
function eliminarContacto(id) {
    const formData = new FormData();
    formData.append('accion', 'eliminar');
    formData.append('crmid', id);
    
    fetch(URL_CONTROLLER, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            mostrarAlerta('error', 'Error', data.mensaje);
        } else {
            mostrarAlerta('success', 'Éxito', data.mensaje);
            tablaCRM.fnDraw();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('error', 'Error', 'Ocurrió un error al eliminar el contacto');
    });
}

/**
 * Llena el formulario con datos de un contacto
 */
function llenarFormularioConDatos({data}) {
    document.getElementById('crmid').value = data.crmid || '';
    document.getElementById('nombre').value = data.nombre || '';
    document.getElementById('empresa').value = data.empresa || '';
    document.getElementById('correo').value = data.correo || '';
    document.getElementById('ciudad').value = data.ciudad || '';
    document.getElementById('telefono').value = data.telefono || '';
    document.getElementById('mediocontacto').value = data.mediocontacto || '';
    document.getElementById('estadoseguimiento').value = data.estadoseguimiento || 'Nuevo';
    document.getElementById('responsable').value = data.responsable || '';
    document.getElementById('fechaproxcontacto').value = data.fechaproxcontacto || '';
    document.getElementById('prioridad').value = data.prioridad || 'Media';
    document.getElementById('notas').value = data.notas || '';
}

/**
 * Limpia el formulario
 */
function limpiarFormulario() {
    document.getElementById('formCRM').reset();
    document.getElementById('crmid').value = '';
}

/**
 * Muestra una alerta con SweetAlert2 o alert nativo
 */
function mostrarAlerta(tipo, titulo, mensaje) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: tipo,
            title: titulo,
            text: mensaje,
            confirmButtonColor: '#bd272c',
            heightAuto: false
        });
    } else {
        alert(titulo + ': ' + mensaje);
    }
}

/**
 * Renderiza un badge para el estado de seguimiento
 */
function renderEstadoBadge(estado) {
    const badges = {
        'Nuevo': '<span class="badge badge-nuevo">Nuevo</span>',
        'Contactado': '<span class="badge badge-contactado">Contactado</span>',
        'En Seguimiento': '<span class="badge badge-seguimiento">Seguimiento</span>',
        'Calificado': '<span class="badge badge-calificado">Calificado</span>',
        'Cerrado': '<span class="badge badge-cerrado">Cerrado</span>',
        'Perdido': '<span class="badge badge-perdido">Perdido</span>'
    };
    return badges[estado] || estado;
}

/**
 * Renderiza un badge para la prioridad
 */
function renderPrioridadBadge(prioridad) {
    const badges = {
        'Alta': '<span class="badge badge-danger">Alta</span>',
        'Media': '<span class="badge badge-warning">Media</span>',
        'Baja': '<span class="badge badge-success">Baja</span>'
    };
    return badges[prioridad] || prioridad;
}

/**
 * Formatea una fecha YYYY-MM-DD a DD/MM/YYYY
 */
function formatearFecha(fecha) {
    if (!fecha) return '-';
    const partes = fecha.split('-');
    if (partes.length === 3) {
        return `${partes[2]}/${partes[1]}/${partes[0]}`;
    }
    return fecha;
}

/**
 * Formatea una fecha y hora YYYY-MM-DD HH:MM:SS a DD/MM/YYYY HH:MM
 */
function formatearFechaHora(fechaHora) {
    if (!fechaHora) return '-';
    const partes = fechaHora.split(' ');
    if (partes.length === 2) {
        const fecha = formatearFecha(partes[0]);
        const hora = partes[1].substring(0, 5); // HH:MM
        return `${fecha} ${hora}`;
    }
    return fechaHora;
}
