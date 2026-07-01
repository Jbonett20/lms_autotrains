$(document).ready(function () {
    // Capturar los valores iniciales de los inputs ocultos
    let encuesta_id = $('#encuesta_id').val();
    let course_id = $('#course_id').val();
    let cant_preg = $('#cant_preg').val();

    // Arreglo para almacenar las respuestas
    let respuestas = [];
//aalsd
    // Manejar cambios en los campos de texto
    $(document).on('change', '.respuesta', function () {
        let encuesta_pregunta_id = $(this).parents('.form-group').data('encuesta_pregunta_id');
        let pos = $(this).parents('.form-group').data('pos');
        let valor = $(this).val();

        // Guardar o actualizar la respuesta
        respuestas[pos] = {
            encuesta_pregunta_id: encuesta_pregunta_id,
            respuesta: valor
        };
    });

    // Manejar clics en los cuadros numerados
    $(document).on('click', '.number-box', function () {
        let encuesta_pregunta_id = $(this).parents('.form-group').data('encuesta_pregunta_id');
        let pos = $(this).parents('.form-group').data('pos');
        let valor = $(this).data('value');

        // Marcar el cuadro seleccionado
        $(this).siblings().removeClass('selected');
        $(this).addClass('selected');

        // Guardar o actualizar la respuesta
        respuestas[pos] = {
            encuesta_pregunta_id: encuesta_pregunta_id,
            respuesta: valor
        };
    });

    // Manejar el envío del formulario
    $('#encuestaForm').on('submit', function (e) {
        e.preventDefault();
        let schedule_curso= document.getElementById('schedule_curso').value;
        // Verificar si todas las respuestas están completas
        if (respuestas.length < cant_preg) {
            alert('Por favor, responda todas las preguntas antes de enviar.');
            return;
        }

        // Enviar datos al servidor mediante AJAX
        $.ajax({
            url: 'controllers/encuestas_guardar.php',
            type: 'POST',
            dataType: 'JSON',
            data: {
                opcn: 'guardarEncuesta',
                encuesta_id: encuesta_id,
                course_id: course_id,
                schedule: schedule_curso,
                respuestas: respuestas
            },
            success: function (response) {
                 alert('Encuesta enviada exitosamente.');
                setTimeout(function () { window.location.href='index.php' }, 2000);
                // Redirigir o realizar otra acción si es necesario
            },
            error: function () {
                alert('Error al enviar la encuesta. Por favor, inténtelo de nuevo.');
            }
        });
    });
});
