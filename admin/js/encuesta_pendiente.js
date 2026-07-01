$(document).ready(function () {
    
});

var respuestas = [];

// Captura de respuestas al cambiar
$(document).on('change', '.respuesta', function () {
    var form = $(this).closest('.encuestaForm'); 
    var encuesta_pregunta_id = $(this).parents('.form-group').data('encuesta_pregunta_id');
    var pos = $(this).parents('.form-group').data('pos');
    var course_id_encuesta = form.find('.course_id').val(); 
    var encuesta_id = form.find('.encuesta_id').val(); 

    // Guardar la respuesta
    if (!form.data('respuestas')) {
        form.data('respuestas', []);
    }

    var respuestas = form.data('respuestas');
    respuestas[pos] = { encuesta_pregunta_id: encuesta_pregunta_id, puntaje: $(this).val(), course_id_encuesta: course_id_encuesta };
    form.data('respuestas', respuestas);
});

// Evento para enviar el formulario
// $(document).on('click', '.enviar', function (e) {
//     e.preventDefault();

//     var form = $(this).closest('.encuestaForm'); 
//     var respuestas = form.data('respuestas') || [];
//     var encuesta_id = form.find('.encuesta_id').val(); 
//     var cant_preg = form.find('.form-group').length;

//     // Validar respuestas
//     var contador = 0;
//     form.find(".form-group").each(function () {
//         var input = $(this).find('.respuesta');
//         if (input.is(':radio')) {
//             if (input.is(':checked')) {
//                 contador++;
//             }
//         } else if (input.is('input:text')) {
//             if (input.val().trim() !== "") {
//                 contador++;
//             }
//         }
//     });

//     if (contador < cant_preg) {
//         alert('Te faltan preguntas por responder');
//         return false;
//     }

//   /*   $(this).prop("disabled", true);  */

//     $.ajax({
//         url: 'controllers/encuestas_pendientes.php',
//         type: 'POST',
//         dataType: 'JSON',
//         data: {
//             opcn: 'guardarEncuesta',
//             encuesta_id: encuesta_id,
//             datos: respuestas
//         }
//     })
//     .done(function (data) {
//         if (!data.error) {
//             notyfy({
//                 text: data.msj,
//                 type: 'success'
//             });
//             setTimeout(function () { location.reload(); }, 2000);
//         } else {
//             notyfy({
//                 text: data.msj,
//                 type: 'error'
//             });
//         }
//     })
//     .fail(function () {
//         console.log('error');
//     });
// });

$(document).on('click', '.enviar', function (e) {
    e.preventDefault();

    var form = $(this).closest('.encuestaForm'); 
    var respuestas = form.data('respuestas') || [];
    var encuesta_id = form.find('.encuesta_id').val(); 
    var cant_preg = form.find('.form-group').length;

    // Validar respuestas
    var contador = 0;
    form.find(".form-group").each(function () {
        var input = $(this).find('.respuesta');
        var numberBox = $(this).find('.number-box.selected'); // Busca cuadros numerados seleccionados

        if (input.length > 0 && input.is('input:text')) {
            // Validar preguntas abiertas
            if (input.val().trim() !== "") {
                contador++;
            }
        } else if (numberBox.length > 0) {
            // Validar preguntas con cuadros numerados
            contador++;
        }
    });

    if (contador < cant_preg) {
        alert('Te faltan preguntas por responder');
        return false;
    }

    // Enviar las respuestas
    $.ajax({
        url: 'controllers/encuestas_pendientes.php',
        type: 'POST',
        dataType: 'JSON',
        data: {
            opcn: 'guardarEncuesta',
            encuesta_id: encuesta_id,
            datos: respuestas
        }
    })
    .done(function (data) {
        if (!data.error) {
            notyfy({
                text: data.msj,
                type: 'success'
            });
            setTimeout(function () { location.reload(); }, 2000);
        } else {
            notyfy({
                text: data.msj,
                type: 'error'
            });
        }
    })
    .fail(function () {
        console.log('error');
    });
});


// Captura la selección de un cuadro numerado
$(document).on('click', '.number-box', function () {
    var form = $(this).closest('.encuestaForm'); 
    var encuesta_pregunta_id = $(this).parents('.form-group').data('encuesta_pregunta_id');
    var pos = $(this).parents('.form-group').data('pos');
    var course_id_encuesta = form.find('.course_id').val(); 
    var encuesta_id = form.find('.encuesta_id').val(); 

    // Deseleccionar otros cuadros en el mismo grupo
    $(this).siblings('.number-box').removeClass('selected');

    // Marcar el cuadro seleccionado
    $(this).addClass('selected');

    // Guardar la respuesta
    if (!form.data('respuestas')) {
        form.data('respuestas', []);
    }

    var respuestas = form.data('respuestas');
    respuestas[pos] = { encuesta_pregunta_id: encuesta_pregunta_id, puntaje: $(this).data('value'), course_id_encuesta: course_id_encuesta };
    form.data('respuestas', respuestas);
});
