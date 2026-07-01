/**
 * Configuración con servidor socket io client
 * @author Rafael Arrieta Salcedo <rarrieta@luduscolombia.com>
 * @create fecha 2021-05-07 16:23:06
 * @modify fecha 2021-05-07 16:23:06
 */

import { param } from '../helpers/js/recuperarGetUrl.js'
import { quienLevanto, validarAutorizacion } from './funcionalidadesVirtualClass.js'
let shedule_id = param('schedule')
let idUsuario = document.getElementById('idUsuario').value

/* const socket = io(`https://autotrainacademy.com:3000/`, {
   transports: ["websocket"],
   upgrade: false,
   rejectUnauthorized: false,
 }); */

 export const socket = io(`http://localhost:3200/`, {
  transports: ['websocket'],
  rejectUnauthorized: false,
  query: {
    user_id: idUsuario,
    shedule_id
  }
})

socket.on('connect', async () => {
  const { shedule_id } = socket.io.opts.query
  const userConected = await fetchPeticion(
    `controllers/socketVctControllers.php?opc=ctrConectados&sheduleId=${shedule_id}`,
    'GET'
  )
  if (userConected) {
    usuariosConectados(userConected.datos)
  }
})


socket.on('levantarMano', data => {
  // console.log('levantarMano cliente socket');
  
  if ($('#profesor').length == 1) {
    quienLevanto()
  }
})

socket.on('UsuariosConectados', async () => {
  const userConected = await fetchPeticion(
    `controllers/socketVctControllers.php?opc=ctrConectados&sheduleId=${shedule_id}`,
    'GET'
  )
  if (userConected) {
    usuariosConectados(userConected.datos)
  }
})

socket.on('desconectado', async  data => {
  const userConected = await fetchPeticion(
    `controllers/socketVctControllers.php?opc=ctrConectados&sheduleId=${shedule_id}`,
    'GET'
  )
  if (userConected) {
    usuariosConectados(userConected.datos)
  }
})

socket.on('autorizarAlumno', data => {
  validarAutorizacion()
})

const fetchPeticion = async (URL, method, data = {}) => {
  let respuesta = []
  const headers = {
    'Content-Type': 'application/json'
  }
  const options = {
    method,
    headers,
    redirect: 'follow'
  }
  if (method === 'POST') {
    const body = JSON.stringify(data)
    options.body = body
  }
  try {
    const response = await fetch(URL, options)
    respuesta = await response.json()
  } catch (error) {
    console.log(error)
  }
  return respuesta
}

function usuariosConectados (data) {
  $('#cant_conectados').html(data.length)
  const conectados = data
    .map(e => {
      return `<li>
                  <a href="javascript:void(0)">
                  <img class="direct-chat-img" src="../assets/images/usuarios/${e.image}" alt="img">
                  <div class="menu-info">
                      <h4 class="control-sidebar-subheading">${e.first_name} ${e.last_name}</h4>
                      <p> <i class="fa fa-circle text-green"></i> ${e.headquarter}</p>
                  </div>
                  </a>
              </li>`
    })
    .join(' ')
  $('#usuarios_conectados').html(conectados)
}
