const express = require('express')
const app = express()
const fs = require('fs')
const https = require('https')
const MySQL = require('./mysqlConnectNode')
const port = 3200
const options = {
  key: fs.readFileSync('./certificados/my_key.key'),
  cert: fs.readFileSync('./certificados/my_cert.crt'),
  ca: fs.readFileSync('./certificados/test_ca.crt'),
  requestCert: false,
  rejectUnauthorized: false
}

// Configuracion local
const server = require('http').Server(app)
const io = require('socket.io')(server)

// configuración en el servidor
// const server = https.createServer(options, app);
// const io = require("socket.io")(server);

io.on('connection', async socket => {
  let socketId = socket.id
  const { user_id, shedule_id } = socket.handshake.query
  if (!shedule_id && !user_id) {
    console.log('No hay informacion para unirse a la sala')
    return true
  }

  socket.join(shedule_id)
  // socket.to(shedule_id).emit('UsuarioConectado', socket.id)
  socket.broadcast.to(shedule_id).emit('UsuariosConectados')
  let query = `INSERT INTO ludus_conect_socket_vct(socket_id, shedule_id, user_id) VALUES ("${socketId}",${shedule_id}, ${user_id} )`
  await ejecutarSql(query)

  socket.on('ejecutar', function (data) {
    socket.broadcast.to(shedule_id).emit('listarMensaje', data)
  })

  socket.on('diapositivas', data => {
    socket.broadcast.to(shedule_id).emit('diapositivas', data)
  })

  socket.on('habilitarReponderPregunta', data => {
    socket.broadcast.to(shedule_id).emit('habilitarReponderPregunta', data)
  })

  socket.on('inHabilitarReponderPregunta', data => {
    socket.broadcast.to(shedule_id).emit('inHabilitarReponderPregunta', data)
  })

  socket.on('levantarMano', data => {
    socket.broadcast.to(shedule_id).emit('levantarMano', data)
  })

  socket.on('autorizarAlumno', data => {
    socket.broadcast.to(shedule_id).emit('autorizarAlumno', data)
  })

  socket.on('disconnect', async () => {
    const { user_id, shedule_id } = socket.handshake.query
    let query = `UPDATE ludus_conect_socket_vct SET fecha_desconectado = now() WHERE user_id = ${user_id} AND socket_id = "${socketId}" AND shedule_id = ${shedule_id}`
    await ejecutarSql(query)
    socket.broadcast.to(shedule_id).emit('desconectado', socket.id)
  })

  socket.on('join-room', (roomId, userId, userName, rol) => {
    socket.join(roomId)
    // socket.to(roomId).broadcast.emit("user-connected", userId);
    socket.broadcast.to(roomId).emit('user-connected', userId, rol)
  })

  async function ejecutarSql (query) {
    let respuesta = {}

    const db = new MySQL({
      host: 'localhost',
      user: 'root',
      password: '',
      database: 'autotrainacademy_lms'
    })

    try {
      await db.connect()
      respuesta.result = await db.query(query)
      respuesta.msj = 'Operacion exitosa'
      await db.end()
    } catch (error) {
      respuesta.result = {}
      respuesta.msj = 'Error al ejecutar la operacion'
    }

    return respuesta
  }
})

server.listen(port, function () {
  console.log('Servidor corriendo en http://localhost:' + port)
})
