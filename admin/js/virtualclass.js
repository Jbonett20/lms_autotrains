import { socket } from './cliente-socket-io.js'
import {
  quienLevanto,
  validarAutorizacion
} from './funcionalidadesVirtualClass.js'
import { param } from '../helpers/js/recuperarGetUrl.js'
let scrool_chat = 0
let mensajes_nuevos = 0
let diapo_actu = ''
let msj_id = ''

document.addEventListener('DOMContentLoaded', () => {
  /**
   * Transmision
   */
  if (
    $('#valida_alumno').length == 1 &&
    $('#finAlumnoTransmisor').length == 0
  ) {
    recibir()
  }
  scrool_alfinal()
  msj_id = $('#msjId').html()
  var alto = $('.content').height()
  $('#content-dia-user').css('height', alto + 'px')
  if ($('#finAlumnoTransmisor').length == 1) {
    iniciarAlumno()
  }
  if ($('#profesor').length == 1) {
    quienLevanto()
  }
  diapsiitva_Actual()
  validarAutorizacion()
})

function scrool_alfinal () {
  var div = document.getElementById('ventana-chat')
  div.scrollTop = '999999'
}

$('.mini-diap').click(function (e) {
  let key = $(this).data('key')
  // console.log(key)

  $('.content-diapositiva').removeClass('content-diapositiva-active')
  $('#diapositivaNumero' + key).addClass('content-diapositiva-active')

  $('.mini-diap').removeClass('active green')
  $(this).addClass('active')
  diapo_actu = $(this).data('diapositiva')
  var question_id = $(this).data('question_id')
  let userId = $('#idUsuario').val()
  let schedule_id = param('schedule')
  if (question_id != 0) {
    buscarPreguntaVct(question_id, userId, schedule_id)
  }
  // inicio
  var image = $(this).attr('data-image')
  var ruta = $(this).attr('data-ruta')
  var archivo = $(this).attr('data-archivo')
  pintar_diapositiva(archivo, ruta, image, question_id)
  // fin
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?cambiardiapositiva',
    dataType: 'json',
    data: { opcn: 'cambiardiapositiva', diapositiva: diapo_actu }
  })
    .done(function (data) {
      $('#diapo_' + data.id).addClass('active green')
      socket.emit('diapositivas', true)
      $('#responder').css('display', 'none')
    })
    .fail(function () {
      console.log('error')
    })
})

// TODO: HACER REVISION MAS DETALLADA
function buscarPreguntaVct (question_id = 0, userId = 0, schedule_id = 0) {
  $.ajax({
    type: 'post',
    url: 'controllers/preguntas_programacion_vct.php',
    data: {
      opcn: 'buscarPregunta',
      question_id: question_id,
      userId: userId,
      schedule_id: schedule_id
    },
    dataType: 'json',
    success: function (response) {
      // console.log(response)
      if (response.length === 0) {
        document.querySelector('#inicio_preg').style.display = 'inline'
        return
      }
      if (response.estado == 2) {
        //  let id_pegunta_programacion_vct = response.pregunta_programacion_vct_id
        document.querySelector('#fin_preg').style.display = 'inline'
        document.querySelector('#inicio_preg').style.display = 'none'
      }
    }
  })
}

// TODO: PENDINUG
$('#inicio_preg').click(function () {
  document.querySelector('#fin_preg').style.display = 'inline'
  // $('#responder').css('display', '')
  // document.getElementById('responder').style.display = ''
  let userId2 = $('#idUsuario').val()
  let schedule_id2 = param('schedule')
  // console.log(schedule_id2)
  var question_id2 = $(this).data('question_id')
  $.ajax({
    type: 'post',
    url: 'controllers/preguntas_programacion_vct.php',
    data: {
      opcn: 'addPreguntaVct',
      userId2,
      schedule_id2,
      question_id2
    },
    dataType: 'json',
    success: function ({ msg }) {
      // console.log(msg)
      if (msg === 'datos Guardados Correctamente') {
        document.querySelector('#inicio_preg').style.display = 'none'
        $('#responder').css('display', 'block')
        socket.emit('habilitarReponderPregunta', true)
      }
    }
  })
})

//TODO: PREGUNTAR PARA REFACTORIZAR

$('#fin_preg').click(handleClickBtnFinalizar)
function handleClickBtnFinalizar () {
  let userId3 = $('#idUsuario').val()
  let schedule_id3 = param('schedule')
  let question_id3 = $(this).data('question_id')

  $.ajax({
    type: 'post',
    url: 'controllers/preguntas_programacion_vct.php',
    data: {
      opcn: 'updatePreguntaVct',
      userId3,
      schedule_id3,
      question_id3
    },
    dataType: 'json',
    success: function (response) {
      // console.log(response)
      document.querySelector('#fin_preg').style.display = 'none'
      socket.emit('inHabilitarReponderPregunta', true)
    }
  })
}

function pintar_diapositiva (archivo, ruta, image, question_id = 0) {
  
  let schedule_id = param('schedule')
  var diapositiva_actual = ''
  if (archivo.indexOf('.mp4') > -1) {
    diapositiva_actual =
      '<video style="width: 100%;max-height: 800px;" class="img-responsive" controls autoplay>'
    diapositiva_actual +=
      '<source src="' + ruta + archivo + '" type="video/mp4">'
    diapositiva_actual += 'Your browser does not support the video tag.'
    diapositiva_actual += '</video>'
  } else if (archivo.indexOf('.pdf') > -1) {
    diapositiva_actual =
      '<embed src="' + ruta + archivo + '" style="height:600px; width:100%;">'
  } else if (archivo.indexOf('.preg') > -1) {
    $.ajax({
      type: 'post',
      url: 'controllers/virtualclass.php?cargarPregunta',
      dataType: 'html',
      data: { opcn: 'cargarPregunta', question_id, schedule_id }
    })
      .done(function (data) {
        diapositiva_actual = data
        if (!comPantalla) {
          $('#diapositiva_actual').css('display', 'none')
          $('#diapositiva_actual').html(diapositiva_actual)
          $('#diapositiva_actual').fadeIn()
        } else {
          $('#diapositiva_actual').html('')
        }
      })
      .fail(function (data) {})
  } else {
    diapositiva_actual +=
      '<img style="width: 100%;max-height: 800px;" class="img-responsive" src="' +
      ruta +
      image +
      '" >'
  }

  if (!comPantalla) {
    $('#diapositiva_actual').css('display', 'none')
    $('#diapositiva_actual').html(diapositiva_actual)
    $('#diapositiva_actual').fadeIn()
  } else {
    $('#diapositiva_actual').html('')
  }
}

$('.ver').click(function (e) {
  e.stopPropagation()
})

$('#frm_chat').submit(function (e) {
  e.preventDefault()
  var msj = $('#mi-msj').val()
  if (msj.trim() == '') {
    return
  }
  var foto = $('#mi-foto').attr('src')
  // var f = new Date()
  // var idmsj = 'msj_' + f.getTime()
  var idmsj = `msj_${new Date().getTime()}`
  var msj_div = `<div class="direct-chat-msg right">
                <div class="direct-chat-info clearfix">
                <span class="direct-chat-name pull-right">Yo</span>
                <span id="${idmsj}" class="direct-chat-timestamp pull-left"><i class="fa fa-clock-o"></i></span>
                </div>
                <!-- /.direct-chat-info -->
                <img class="direct-chat-img" src="${foto}" alt="img">
                <!-- /.direct-chat-img -->
                <div class="direct-chat-text">
                ${msj}
                </div>
            </div>`
  $('#ventana-chat').append(msj_div)
  scrool_alfinal()
  $('#mi-msj').val('')
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php',
    dataType: 'json',
    data: { opcn: 'nuevomsj', msj, idmsj }
  })
    .done(function (data) {
      if (!data.error) {
        var x = document.getElementById('sonido_chat')
        x.play()
        $('#' + data.idmsj).html(
          data.time + ' <i class="fa fa-check text-info"></i>'
        )
        // console.log('emitir listarMensaje')
        socket.emit('ejecutar', { msj_id, scrool_chat, mensajes_nuevos })
      } else {
        var x = document.getElementById('sonido_chat')
        x.play()
        $('#' + idmsj).html('<i class="fa fa-close text-danger"></i>')
      }
    })
    .fail(function (data) {
      var x = document.getElementById('sonido_chat')
      x.play()
      $('#' + idmsj).html('<i class="fa fa-close text-danger"></i>')
    })
})

$('#mensajes_nuevos').click(function (e) {
  e.preventDefault()
  scrool_alfinal()
})
$('#ventana-chat').on('scroll', function () {
  let element = document.getElementById('ventana-chat')

  if (element.offsetHeight + element.scrollTop >= element.scrollHeight) {
    $('#mensajes_nuevos').html('')
    scrool_chat = $('#ventana-chat').scrollTop()
    mensajes_nuevos = 0
  }
})

function diapsiitva_Actual () {
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?diapositivaActual',
    dataType: 'json',
    data: { opcn: 'diapositivaActual' }
  })
    .done(function (data) {
      if (data.length == 0) {
        return false
      } else {
        if (diapo_actu == data.coursefile_id) {
          return
        }
        diapo_actu = data.coursefile_id
        $('.content-diapositiva').removeClass('content-diapositiva-active')
        $('#diapositivaNumero' + data.coursefile_id).addClass(
          'content-diapositiva-active'
        )

        pintar_diapositiva(
          data.archivo,
          data.ruta,
          data.image,
          data.question_id
        )
      }
    })
    .fail(function () {
      console.log('error')
    })
}

// Transmisión Token Diego
//apiKey = "46813974";
//Secret = df3f78189b36c4001a6a1537d9b126e344274d6a
//sessionId = "";
//token = "";

// Transmisión Token SR Ricardo
//var apiKey = "46054122";
//var Secret = "d462227395f7d4b9bcd47de4176be3d3d80d9c83"
//var sessionId = "1_MX40NjA1NDEyMn5-MTY1NTMyMjI5NjYyOH5GQXJweDQveTgwdzkvTXlsQWFjbUlaa1J-fg";
//var token = "T1==cGFydG5lcl9pZD00NjA1NDEyMiZzaWc9ZWY3NzU4MmY4NzQ2ZWFhODYyYzdiMGRkMGRmNDMwMTYxYjkyZWFmMTpzZXNzaW9uX2lkPTFfTVg0ME5qQTFOREV5TW41LU1UWTFOVE15TWpJNU5qWXlPSDVHUVhKd2VEUXZlVGd3ZHprdlRYbHNRV0ZqYlVsYWExSi1mZyZjcmVhdGVfdGltZT0xNjU1MzIyMzEyJm5vbmNlPTAuNjI3Mjc5MjU2NzA1Nzg0NSZyb2xlPXB1Ymxpc2hlciZleHBpcmVfdGltZT0xNjU1OTI3MTExJmluaXRpYWxfbGF5b3V0X2NsYXNzX2xpc3Q9";

// Token luis  - 8 - de marzo cracion de token
//var apiKey = '46054122';
//const Secret = ''
//var sessionId = '2_MX40NjA1NDEyMn5-MTY3ODMwNjE0MTYxNX4ydFpsZHQ0WU5xclF4SjNHR1ZmSWpuTmt-fn4';
//var token = 'T1==cGFydG5lcl9pZD00NjA1NDEyMiZzaWc9YzBjMWM3N2JiNDRlZDM3MzU0ODEyOTIzOGUwMWVhZmVhMmE1OGZmZjpzZXNzaW9uX2lkPTJfTVg0ME5qQTFOREV5TW41LU1UWTNPRE13TmpFME1UWXhOWDR5ZEZwc1pIUTBXVTV4Y2xGNFNqTkhSMVptU1dwdVRtdC1mbjQmY3JlYXRlX3RpbWU9MTY3ODMwNjE2NSZub25jZT0wLjIwMjMwMTA4NDY3ODQ5NzYmcm9sZT1wdWJsaXNoZXImZXhwaXJlX3RpbWU9MTY4MDg5ODE2NSZpbml0aWFsX2xheW91dF9jbGFzc19saXN0PQ==';

let apiKey = '46054122'
let sessionId = $('#sessionid').val()
let token = $('#token').val()

//compartir pantalla
let extensionId = 'ijgfggkmnahehfeimghpomadjmmkiphd'
let ffWhitelistVersion // = '36';

// Handling all of our errors here by alerting them
function handleError (error) {
  if (error) {
    alert(error.message)
  }
}

let estado = 1

let iniciarVideo = document.getElementById('iniciar')

if (iniciarVideo) {
  iniciarVideo.addEventListener('click', () => {
    console.log('Iniciar')
    iniciar()
  })
}
function iniciar () {
  if (estado == 1) {
    ini()
    estado = 2
  } else {
    location.reload()
  }
}

$('#finAlumnoTransmisor').click(function (e) {
  e.preventDefault()
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?finAlumnoTransmisor',
    dataType: 'json',
    data: { opcn: 'finAlumnoTransmisor' }
  })
    .done(function (data) {
      if (!data.error) {
        location.reload()
      }
    })
    .fail(function () {
      console.log('error')
    })
})

let comPantalla = false
let alumTransmite = false
function iniciarAlumno () {
  alumTransmite = true
  console.log('inicia alumno a transmitir')
  $('#iniciar').css('display', 'none')
  $('#img-profesor').css('display', 'none')
  $('#finAlumnoTransmisor').css('visibility', 'visible')
  $('#levantarMano').css('visibility', 'hidden')
  $('#profesor').css('display', 'block')
  let session = OT.initSession(apiKey, sessionId)
  // Subscribe to a newly created stream
  //anterior
  session.on('streamCreated', function (event) {
    if (event.stream.videoType === 'screen') {
      comPantalla = true
      document.getElementById('diapositiva_actual').style.display = 'none'
      var subOptions = {
        insertMode: 'append',
        width: '930',
        height: '523'
      }
      subscriber = session.subscribe(event.stream, 'screen-preview', subOptions)
    } else {
      session.subscribe(
        event.stream,
        'profesor',
        {
          insertMode: 'append',
          width: '100%',
          height: '100%'
        },
        handleError
      )
    }
  })

  // Create a publisher
  var publisher = OT.initPublisher(
    'profesor',
    {
      insertMode: 'append',
      width: '100%',
      height: '100%'
    },
    handleError
  )

  session.on('streamDestroyed', function (event) {
    $('#diapositiva_actual').css('display', 'block')
  })

  // Connect to the session
  session.connect(token, function (error) {
    // If the connection is successful, initialize a publisher and publish to the session
    if (error) {
      handleError(error)
    } else {
      session.publish(publisher, handleError)
    }
  })
}

function recibir () {
  let session = OT.initSession(apiKey, sessionId)

  session.on('streamCreated', function (event) {
    if (event.stream.videoType === 'screen') {
      comPantalla = true
      document.getElementById('diapositiva_actual').style.display = 'none'

      var subOptions = {
        insertMode: 'append',
        width: '930',
        height: '523'
      }
      subscriber = session.subscribe(event.stream, 'screen-preview', subOptions)
    } else {
      session.subscribe(
        event.stream,
        'profesor',
        {
          insertMode: 'append',
          width: '100%',
          height: '100%'
        },
        handleError
      )
    }
  })

  session.on('streamDestroyed', function (event) {
    $('#diapositiva_actual').css('display', 'block')
  })

  session.connect(token, function (error) {
    if (error) {
      handleError(error)
    }
  })
}

function ini () {
  if ($('#profesor').length == 0 || $('#alumnoTransmisor').length == 0) {
    $('#img-profesor').css('display', 'none')
    $('#profesor').css('display', 'block')
    $('#iniciar').html('<i class="text-danger fa fa-stop" aria-hidden="true">')
    let session = OT.initSession(apiKey, sessionId)

    // Subscribe to a newly created stream
    session.on('streamCreated', function (event) {
      session.subscribe(
        event.stream,
        'profesor',
        {
          insertMode: 'append',
          width: '100%',
          height: '100%'
        },
        handleError
      )
    })

    // Create a publisher
    var publisher = OT.initPublisher(
      'profesor',
      {
        insertMode: 'append',
        width: '100%',
        height: '100%'
      },
      handleError
    )

    // Connect to the session
    session.connect(token, function (error) {
      // If the connection is successful, initialize a publisher and publish to the session
      if (error) {
        handleError(error)
      } else {
        session.publish(publisher, handleError)
      }
    })
  }
}
//FIn transmision

let CompartirPantalla = document.getElementById('compartirPantallaVct')

if (CompartirPantalla) {
  CompartirPantalla.addEventListener('click', () => {
    console.log('compartir pantalla')
    compartirPantalla()
  })
}

//Compartir pantalla
function compartirPantalla () {
  let session = OT.initSession(apiKey, sessionId)
  // OT.checkScreenSharingCapability(function(response) {
  //   if(!response.supported || response.extensionRegistered === false) {
  //     // This browser does not support screen sharing
  //   }
  // });
  OT.checkScreenSharingCapability(function (response) {
    if (!response.supported || response.extensionRegistered === false) {
      // This browser does not support screen sharing.
    } else if (response.extensionInstalled === false) {
      // Prompt to install the extension.
    } else {
      var screenPublisherElement = document.createElement('div')
      // Screen sharing is available. Publish the screen.
      var publisher = OT.initPublisher(
        screenPublisherElement,
        //var publisher = OT.initPublisher('screen-preview',
        { videoSource: 'screen' },
        function (error) {
          if (error) {
            // Look at error.message to see what went wrong.
          } else {
            session.publish(publisher, function (error) {
              if (error) {
                // Look error.message to see what went wrong.
              }
            })
          }
        }
      )
    }
  })
}
//Fin compartir pantalla

$('body').on('click', '.silenciar', function (e) {
  e.preventDefault()
  var alumnoId = $(this).parents('a').attr('data-alumnoId')

  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?silenciar',
    dataType: 'json',
    data: { opcn: 'silenciar', user_id: alumnoId }
  })
    .done(function (data) {
      //console.log(data)
    })
    .fail(function () {
      console.log('error')
    })
})

$('body').on('click', '.autorizarAlumno', function (e) {
  e.preventDefault()
  var alumnoId = $(this).parents('a').attr('data-alumnoId')
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?autorizarAlumno',
    dataType: 'json',
    data: { opcn: 'autorizarAlumno', user_id: alumnoId }
  })
    .done(function (data) {
      console.log(data)
      socket.emit('autorizarAlumno', true)
    })
    .fail(function () {
      console.log('error')
    })
})

$('body').on('click', '.quitar_alumno', function (e) {
  e.preventDefault()
  var alumnoId = $(this).parents('a').attr('data-alumnoId')
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?quitar_alumno',
    dataType: 'json',
    data: { opcn: 'quitar_alumno', user_id: alumnoId }
  })
    .done(function (data) {
      //console.log(data)
      socket.emit('autorizarAlumno', true)
    })
    .fail(function () {
      console.log('error')
    })
})

$('#quitarNotificaciones').click(function (e) {
  e.preventDefault()
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?quitarNotificaciones',
    dataType: 'json',
    data: { opcn: 'quitarNotificaciones' }
  })
    .done(function (data) {
      socket.emit('levantarMano', true)
    })
    .fail(function () {
      console.log('error')
    })
})

//para el estudiante
const estudianteAlzoMano = document.getElementById('levantarMano')
if (estudianteAlzoMano) {
  estudianteAlzoMano.onclick = e => {
    e.preventDefault()
    navigator.mediaDevices
      .getUserMedia({ audio: true, video: true })
      .then(function (stream) {
        $.ajax({
          type: 'post',
          url: 'controllers/virtualclass.php?levantarMano',
          dataType: 'json',
          data: { opcn: 'levantarMano' }
        })
          .done(function (data) {
            console.log(data)

            $('#levantarMano').html(
              '<i class="text-green fa fa-hand-paper-o">Pedir la palabra</i>'
            )
            socket.emit('levantarMano', true)
          })
          .fail(function () {
            console.log('error')
          })
      })
      .catch(function (error) {
        // Error al obtener acceso al micrófono y la cámara
        // console.error(error)
        console.log('no hay permisos levantar la mano')
      })
  }
}

setInterval(() => {
  // validarAutorizacion()
}, 2000)

$('body').on('submit', '#frm-responder', function (e) {
  e.preventDefault()
  var datos = $(this).serializeArray()

  datos.push({ name: 'opcn', value: 'responderPreguntas' })
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?responderPreguntas',
    dataType: 'json',
    data: datos
  })
    .done(function (data) {
      alert(data.msj)
      $('#diapositiva_actual').html('')
    })
    .fail(function () {
      console.log('error')
    })
})

$('#finalizar').click(function () {
  if (!confirm('¿Estas seguro de finalizar el curso?')) {
    return false
  }
  console.log('continua')
  $(this).prop('disabled', true)
  var datos = {}
  datos.schedule_id = param('schedule') || 0
  datos.module_id = param('id') || 0
  datos.opcn = 'finalizar_curso'
  $.ajax({
    url: 'controllers/virtualclass.php?opcn=finalizarcurso',
    data: datos,
    type: 'post',
    dataType: 'json'
  })
    .done(function (data) {
      if (data.error) {
        alert(data.message)
      } else {
        alert(data.message)
        window.location = 'index.php'
      }
    })
    .always(function () {
      $('#finalizar').prop('disabled', false)
    })
})

const mensajes = () => {
  $.ajax({
    type: 'post',
    url: 'controllers/virtualclass.php?msjNuevos',
    dataType: 'json',
    data: { opcn: 'msjNuevos', msj_id }
  })
    .done(function (data) {
      if (data.msj_id <= msj_id) {
        return
      }

      msj_id = data.msj_id
      var div_msj = ''
      var cant_mensajes_a = $('.direct-chat-msg').length
      data.msj.forEach(e => {
        div_msj += `<div class="direct-chat-msg left ">
                              <div class="direct-chat-info clearfix">
                              <span class="direct-chat-name pull-left">${e.first_name} ${e.last_name}</span>
                              <span class="direct-chat-timestamp pull-right">${e.time}</span>
                              </div>
                              <!-- /.direct-chat-info -->
                              <img class="direct-chat-img" src="../assets/images/usuarios/${e.image}" alt="img">
                              <!-- /.direct-chat-img -->
                              <div class="direct-chat-text">
                              ${e.comment_text}
                              </div>
                              <!-- /.direct-chat-text -->
                          </div>`
      })
      $('#ventana-chat').append(div_msj)
      var cant_mensajes_d = $('.direct-chat-msg').length
      if (scrool_chat == $('#ventana-chat').scrollTop()) {
        scrool_alfinal()
      } else {
        //TODO: revisar este codigo
        if (cant_mensajes_d > cant_mensajes_a) {
          mensajes_nuevos = cant_mensajes_d - cant_mensajes_a + mensajes_nuevos
          $('#mensajes_nuevos').html(
            'Tienes ' +
              mensajes_nuevos +
              ' mensajes sin leer <img src="../assets/Biblioteca/FlechaAbajo.gif" style="margin-left: 1%; width: 11px;">'
          )
          $('#sonido_mensajes_nuevos').trigger('play')
        }
      }
    })
    .fail(function () {
      console.log('error')
    })
}

/**
 * Escuchando eventos de socket
 */
socket.on('listarMensaje', function (data) {
  mensajes()
})

socket.on('diapositivas', () => {
  diapsiitva_Actual()
})

socket.on('habilitarReponderPregunta', () => {
  let responder = document.getElementById('responder')
  if (responder) {
    responder.style.display = 'block'
  }
})

socket.on('inHabilitarReponderPregunta', () => {
  let responder = document.getElementById('responder')
  if (responder) {
    responder.style.display = 'none'
  }
})




/**
 * Fin eventos de socket
 */
