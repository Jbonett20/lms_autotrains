export const quienLevanto = () => {
  console.log('Levantaron la mano funcion')
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?quienLevanto',
    dataType: 'json',
    data: { opcn: 'quienLevanto' }
  })
    .done(function (data) {
      var html = ''
      var stilo = ''
      data.forEach(e => {
        if (e.status_id == 1) {
          stilo = 'style="background: #4caf50;"'
        }
        var slash = ''
        if (e.silenciar == 1) {
          slash = '-slash'
        }

        html += `<li ${stilo}>
                    <a href="#" data-alumnoId="${e.user_id}">
                      <i class="quitar_alumno fa fa-close text-red"></i>
                        <span class="autorizarAlumno">${e.usuario}</span>
                        <i class="silenciar fa fa-microphone${slash} text-red"></i>
                    </a>
                  </li>`
      })
      if (data.length > 0) {
        $('#cuantosLevantaron').html(data.length)
      } else {
        $('#cuantosLevantaron').html('')
      }
      $('#listaManoLevantada').html(html)
    })
    .fail(function () {
      console.log('error')
    })
}


//Valida si fue autorizado para transmitir
export const validarAutorizacion = () => {
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?validarAutorizacion',
    dataType: 'json',
    data: { opcn: 'validarAutorizacion' }
  })
    .done(function (data) {
      if (data.silenciar == 1 && $('.OT_publisher .OT_active').length == 0) {
        $('.OT_publisher .OT_mute').trigger('click')
      }

      if (data.silenciar == 0 && $('.OT_publisher .OT_active').length == 1) {
        $('.OT_publisher .OT_mute').trigger('click')
      }

      if (!data.error) {
        if ($('#finAlumnoTransmisor').length == 1) {
          return
        }
        location.reload()
      } else {
        if (data.status_id == 2) {
          $('#levantarMano').html(
            '<i class="text-green fa fa-hand-paper-o">Pedir la palabra</i>'
          )
        } else {
          $('#levantarMano').html(
            '<i class="text-danger fa fa-hand-paper-o">Pedir la palabra</i>'
          )
          if ($('#finAlumnoTransmisor').length == 1) {
            location.reload()
          }
        }
      }
    })
    .fail(function () {
      console.log('error')
    })
}
// fin levantar la mano
