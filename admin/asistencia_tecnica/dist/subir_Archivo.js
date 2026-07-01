// modal para editar un archivo
function subir_archivo(datos_form, file) {
        // archivo
        // var archivos = document.getElementById("archivo");
        // var file = archivos.files[0] ? archivos.files[0] : '' ;
        //datos_form.push({name: "coursefile_id", value: coursefile_id});
        uploadFile(file, datos_form, 'subir_archivos', '../controllers/asistencia_tecnica.php'); //uploadFile(archivo a cargar, imagen del archivo, datos formulario html, opcion que se pedira en el controlador.php);
}


function id(el){
  return document.getElementById(el);
}

//Inicio para subir o crear los archivos
function uploadFile(file, datos, opcn, url){
  console.log('sisi')
  // fin
  var file = file  == '' ? '' :file;
  console.log(file)
  var formdata = new FormData();
  formdata.append("archivo", file);

  opcn == ''? '' : formdata.append('opcn', opcn);
  for (var i = 0; i < datos.length; i++) {
      formdata.append(datos[i].name,datos[i].value);
  }
  var ajax = new XMLHttpRequest();
  ajax.upload.addEventListener("progress", progressHandler, false);
  ajax.addEventListener("load", completeHandler, false);
  ajax.upload.addEventListener("progress", progressHandler, false);
  ajax.addEventListener("load", completeHandler, false);
  ajax.addEventListener("error", errorHandler, false);
  ajax.addEventListener("abort", abortHandler, false);
  ajax.open("POST", url);
  ajax.send(formdata);
}

function progressHandler(event){
          //id("loaded_n_total").innerHTML = "Se han cargado "+event.loaded+" bytes de "+event.total;
          // var percent = (event.loaded / event.total) * 100;
          // id("progressBar").style.width = Math.round(percent)+'%';
          // id("progressBar").text= Math.round(percent)+'%';
          // _("progressBar").value = Math.round(percent);
          // $('body #status').html(Math.round(percent)+'% Cargado ');
          //id("status").innerHTML = Math.round(percent)+'% Cargando... por favor espere';
}
function completeHandler(event){
    var datos = JSON.parse(event.target.responseText);
    console.log(datos)
    if( datos.error ){
        alert('Resultado inesperado');
    }else{
        alert(datos.msj );
        // alert(datos.ruta );
        $('#message').html(datos.ruta);
        $('#message').val( '<a href="'+datos.ruta+'" target="_blank">Archivo</a>');

        $('#frm_enviar').submit()
    }

}
function errorHandler(event){
  id("status").innerHTML = "Upload Failed";
}
function abortHandler(event){
  id("status").innerHTML = "Upload Aborted";
}
//Fin funcion para cargar el archivo