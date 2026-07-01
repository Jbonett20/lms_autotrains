/**
 * Módulo de Observaciones
 * Maneja toda la funcionalidad relacionada con las observaciones de usuarios
 * Autor: Sistema AutoTrain
 * Fecha: Noviembre 2025
 */

var ObservacionesModule = (function() {
    'use strict';
    
    // Variables privadas
    var config = {
        urlController: 'controllers/observaciones.php',
        modalSelector: '#modalObservaciones',
        formSelector: '#formObservaciones',
        listContainerSelector: '#listaObservaciones',
        textareaSelector: '#nuevaObservacion',
        userIdSelector: '#user_id'
    };
    
    var currentUserId = null;
    
    /**
     * Inicializar el módulo
     */
    function init() {
        currentUserId = $(config.userIdSelector).val();
        bindEvents();
    }
    
    /**
     * Vincular eventos
     */
    function bindEvents() {
        // Cargar observaciones al abrir el modal
        $(config.modalSelector).on('show.bs.modal', function() {
            loadObservaciones();
        });
        
        // Manejar envío del formulario
        $(config.formSelector).on('submit', function(e) {
            e.preventDefault();
            createObservacion();
        });
        
        // Manejar eliminación de observaciones (delegado)
        $(document).on('click', '.btn-eliminar-observacion', function() {
            var observacionId = $(this).data('id');
            deleteObservacion(observacionId);
        });
        
        // Limpiar formulario al cerrar modal
        $(config.modalSelector).on('hidden.bs.modal', function() {
            clearForm();
        });
    }
    
    /**
     * Crear nueva observación
     */
    function createObservacion() {
        var observacion = $(config.textareaSelector).val().trim();
        
        if (observacion === '') {
            showAlert('Por favor ingrese una observación.', 'warning');
            return;
        }
        
        // Deshabilitar botón mientras se procesa
        var submitBtn = $(config.formSelector).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Guardando...');
        
        $.ajax({
            url: config.urlController,
            type: 'POST',
            data: {
                action: 'crear',
                usuario_id: currentUserId,
                observacion: observacion
            },
            dataType: 'json',
            timeout: 10000
        })
        .done(function(response) {
            if (response.error) {
                showAlert(response.message, 'danger');
            } else {
                $(config.textareaSelector).val('');
                showAlert(response.message, 'success');
                loadObservaciones(); // Recargar lista
            }
        })
        .fail(function(xhr, status, error) {
            console.error('Error AJAX al crear observación:', xhr.responseText);
            showAlert('Error al conectar con el servidor. Por favor intente nuevamente.', 'danger');
        })
        .always(function() {
            // Restaurar botón
            submitBtn.prop('disabled', false).html(originalText);
        });
    }
    
    /**
     * Cargar lista de observaciones
     */
    function loadObservaciones() {
        // Mostrar indicador de carga
        showLoadingState();
        
        $.ajax({
            url: config.urlController,
            type: 'GET',
            data: {
                action: 'listar',
                usuario_id: currentUserId
            },
            dataType: 'json',
            timeout: 10000
        })
        .done(function(response) {
            if (response.error) {
                showErrorState(response.message);
            } else {
                renderObservaciones(response.observaciones);
            }
        })
        .fail(function(xhr, status, error) {
            console.error('Error AJAX al cargar observaciones:', xhr.responseText);
            showErrorState('Error al conectar con el servidor.');
        });
    }
    
    /**
     * Eliminar observación
     */
    function deleteObservacion(observacionId) {
        if (!observacionId) {
            showAlert('ID de observación inválido.', 'warning');
            return;
        }
        
        if (!confirm('¿Está seguro de que desea eliminar esta observación?')) {
            return;
        }
        
        var elemento = $('[data-observacion-id="' + observacionId + '"]');
        
        $.ajax({
            url: config.urlController,
            type: 'POST',
            data: {
                action: 'eliminar',
                observacion_id: observacionId
            },
            dataType: 'json',
            timeout: 10000
        })
        .done(function(response) {
            if (response.error) {
                showAlert(response.message, 'danger');
            } else {
                // Animación de eliminación
                elemento.fadeOut(300, function() {
                    $(this).remove();
                    // Si no quedan observaciones, recargar para mostrar mensaje vacío
                    if ($('.observacion-item').length === 0) {
                        loadObservaciones();
                    }
                });
                showAlert(response.message, 'success');
            }
        })
        .fail(function(xhr, status, error) {
            console.error('Error AJAX al eliminar observación:', xhr.responseText);
            showAlert('Error al eliminar la observación.', 'danger');
        });
    }
    
    /**
     * Renderizar lista de observaciones
     */
    function renderObservaciones(observaciones) {
        var html = '<h6 class="text-muted"><i class="fa fa-list"></i> Observaciones Registradas:</h6>';
        
        if (!observaciones || observaciones.length === 0) {
            html += getEmptyState();
        } else {
            observaciones.forEach(function(obs) {
                html += renderObservacionItem(obs);
            });
        }
        
        $(config.listContainerSelector).html(html);
        
        // Aplicar animación a nuevas observaciones
        $('.nueva-observacion').addClass('fade-in');
    }
    
    /**
     * Renderizar un item de observación
     */
    function renderObservacionItem(obs) {
        var fechaCreacion = obs.fecha_creacion || 'Sin fecha';
        var creador = (obs.first_name && obs.last_name) ? 
                     obs.first_name + ' ' + obs.last_name : 
                     'Sistema Administrador';
        
        return '<div class="observacion-item nueva-observacion" data-observacion-id="' + obs.id_obser + '">' +
            '<div class="panel panel-default">' +
                '<div class="panel-body">' +
                    '<div class="row">' +
                        '<div class="col-md-10">' +
                            '<p class="observacion-texto">' + escapeHtml(obs.observaciones) + '</p>' +
                        '</div>' +
                        '<div class="col-md-2 text-right">' +
                            '<small class="text-muted">' +
                                '<i class="fa fa-calendar"></i> ' + fechaCreacion + '<br>' +
                                '<i class="fa fa-user"></i> ' + creador +
                            '</small><br>' +
                            '<button type="button" class="btn btn-danger btn-xs btn-eliminar-observacion" data-id="' + obs.id_obser + '">' +
                                '<i class="fa fa-trash"></i> Eliminar' +
                            '</button>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</div>';
    }
    
    /**
     * Mostrar estado de carga
     */
    function showLoadingState() {
        var html = '<h6 class="text-muted"><i class="fa fa-list"></i> Observaciones Registradas:</h6>' +
            '<div class="well well-sm">' +
                '<p class="text-muted text-center">' +
                    '<i class="fa fa-spinner fa-spin"></i> Cargando observaciones...' +
                '</p>' +
            '</div>';
        
        $(config.listContainerSelector).html(html);
    }
    
    /**
     * Mostrar estado de error
     */
    function showErrorState(mensaje) {
        var html = '<h6 class="text-muted"><i class="fa fa-list"></i> Observaciones Registradas:</h6>' +
            '<div class="well well-sm">' +
                '<p class="text-danger text-center">' +
                    '<i class="fa fa-exclamation-triangle"></i> ' + escapeHtml(mensaje) +
                '</p>' +
            '</div>';
        
        $(config.listContainerSelector).html(html);
    }
    
    /**
     * Mostrar estado vacío
     */
    function getEmptyState() {
        return '<div class="well well-sm">' +
            '<p class="text-muted text-center">' +
                '<i class="fa fa-info-circle"></i> No hay observaciones registradas para este usuario.' +
            '</p>' +
        '</div>';
    }
    
    /**
     * Limpiar formulario
     */
    function clearForm() {
        $(config.textareaSelector).val('');
        $(config.formSelector).find('.alert').remove();
    }
    
    /**
     * Mostrar alertas dentro del modal
     */
    function showAlert(mensaje, tipo) {
        // Remover alertas anteriores
        $(config.formSelector).find('.alert').remove();
        
        var iconClass = getAlertIcon(tipo);
        var alerta = $('<div class="alert alert-' + tipo + ' alert-dismissible" role="alert">' +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
            '</button>' +
            '<i class="fa fa-' + iconClass + '"></i> ' + escapeHtml(mensaje) +
        '</div>');
        
        $(config.formSelector).prepend(alerta);
        
        // Ocultar mensaje después de 4 segundos
        setTimeout(function() {
            alerta.fadeOut(500, function() {
                $(this).remove();
            });
        }, 4000);
        
        // Scroll al inicio del formulario para ver el mensaje
        $(config.formSelector)[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    /**
     * Obtener ícono según tipo de alerta
     */
    function getAlertIcon(tipo) {
        var icons = {
            'success': 'check-circle',
            'warning': 'exclamation-triangle',
            'danger': 'times-circle',
            'info': 'info-circle'
        };
        return icons[tipo] || 'info-circle';
    }
    
    /**
     * Escapar caracteres HTML para prevenir XSS
     */
    function escapeHtml(str) {
        if (typeof str !== 'string') return str;
        
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#x27;',
            '/': '&#x2F;'
        };
        
        return str.replace(/[&<>"'/]/g, function(s) {
            return map[s];
        });
    }
    
    /**
     * Actualizar configuración
     */
    function updateConfig(newConfig) {
        $.extend(config, newConfig);
    }
    
    /**
     * Obtener configuración actual
     */
    function getConfig() {
        return $.extend({}, config);
    }
    
    // API pública
    return {
        init: init,
        loadObservaciones: loadObservaciones,
        createObservacion: createObservacion,
        deleteObservacion: deleteObservacion,
        updateConfig: updateConfig,
        getConfig: getConfig
    };
})();

// Inicializar cuando el documento esté listo
$(document).ready(function() {
    // Solo inicializar si estamos en una página que tiene el modal de observaciones
    if ($('#modalObservaciones').length > 0) {
        ObservacionesModule.init();
    }
});