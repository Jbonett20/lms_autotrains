$(document).ready(function() {
    init();
});

function init() {
  $.ajax({
    url: 'controllers/biblioteca_admin.php',
    type: 'POST',
    dataType: 'JSON',
    data: { opcn: 'init' },
  })
  .done(function(data) {
    console.log(data);

    var tabla = `
    <div class="table-responsive">
      <table id="tabla"class="table table-bordered text-center" style="width: 100%;">
        <thead>
                <tr>
                  <th>IMAGEN</th>
                  <th>DESCRIPCIÓN</th>
                  <th>CREADOR Y FECHA DE CREACIÓN</th>
                  <th>OPCIONES</th>
                </tr>
              </thead>
        <tbody>
    `;

    data.forEach(function(e, i) {
      let fileLink = e.file.startsWith("https://www.youtube.com") 
        ? e.file 
        : "../assets/Biblioteca/" + e.file;
        
  let imageSrc = e.image 
    ? "../assets/Biblioteca/m/" + e.image.trim() 
    : "../assets/images/wall/logo-mini.png";

      tabla += `
        <tr>
          <td align="center">
      <a href="${fileLink}" target="_blank">
        <img src="${imageSrc}" onerror="this.onerror=null;this.src='../assets/images/wall/logo-mini.png';" style="width: 50%;">
      </a>
    </td>
          <td align="center">
            <span class="text-uppercase" style="font-size: 12px;">${e.name}</span><br>
            <span style="font-size: 11px;">${e.description}</span><br>
            ${e.estado}
          </td>
          <td align="center">
            Por: ${e.first_name} ${e.last_name} el ${e.date_creation}
          </td>
          <td align="center">
            <a style="color: red; text-decoration: none; cursor: pointer;" onclick="eliminar(${e.library_id}, '${e.image}', '${e.file}');">
              <i class="fas fa-trash" style="font-size: 16px;"></i>
            </a>
            &nbsp;&nbsp;
            <a style="color: black; text-decoration: none; cursor: pointer;" onclick="editar(${e.library_id})" data-toggle="modal">
              <i class="fas fa-edit" style="font-size: 16px;"  class="editar"></i>
            </a>
          </td>
        </tr>
      `;
    });

    tabla += `
        </tbody>
      </table>
    </div>`;

    $('#tabla').html(tabla);
    $('#cant_registros').html(data.length);

  })
  .fail(function() {
    console.log("error");
  });
}


function init_old() {

  $.ajax({
    url: 'controllers/biblioteca_admin.php',
    type: 'POST',
    dataType: 'JSON',
    data: {opcn: 'init'},
  })
  .done(function( data ) {
    console.log(data)
    var tabla = `<thead>
                    <tr>
                      <th>
                        <div style="border-right: 1px solid #d65050">IMAGEN</div>
                      </th>
                      <th>
                        <div style="border-right: 1px solid #d65050">
                        Descripción
                        </div>
                      </th>
                      <th>
                        <div style="border-right: 1px solid #d65050">
                        Creador y fecha de creación
                        </div>
                      </th>
                      <th>
                        <div>
                        Opciones
                        </div>
                      </th>
                    </tr>
                  </thead>
                  <tbody>`;
    data.forEach( function(e, i) {
      let fileLink = e.file.startsWith("https://www.youtube.com") 
      ? e.file 
      : "../assets/Biblioteca/" + e.file;
        tabla += `<tr>
                  <td align="center">
                    <a href="${fileLink}" target="_blank">
                      <img src="../assets/images/wall/logo-mini.png" style="width: 50%;">
                    </a>
                  </td>
                  <td align="center" > <span class="text-uppercase" style="font-size: 12px;"></strong>`+e.name+`</strong></span><br><span style="font-size: 11px;">`+e.description+`</span><br>`+e.estado+`</td>
                  <td align="center" >Por: `+e.first_name+` `+e.last_name+`el `+e.date_creation+`</td>
                  <td align="center">
                                      <!-- Botón de eliminar con ícono -->
                                      <a style="color: red; text-decoration: none; cursor: pointer;" onclick="eliminar(`+e.library_id+`, '`+e.image+`', '`+e.file+`');">
                                        <i class="fas fa-trash" style="font-size: 16px;"></i>
                                      </a>

                                      <!-- Espacio entre los íconos -->
                                      &nbsp;&nbsp;

                                      <!-- Botón de editar con ícono -->
                                      <a style="color: black; text-decoration: none; cursor: pointer;" href="#Modalprogress_bar" data-toggle="modal">
                                        <i class="fas fa-edit" style="font-size: 16px;" data-library_id="`+e.library_id+`" class="editar"></i>
                                      </a> 
                                    </td>

                </tr>`
    });
    tabla += '</tbody>';
    $('#tabla').html(tabla);
    $('#cant_registros').html(data.length);

  })
  .fail(function() {
    console.log("error");
  });
}

opcn = '';
$('#agregar').click(function(event) {
  opcn = 'crear';
  $('form').trigger("reset");
  $("#charge_id").val([]).trigger('change');
  $("#dealer_id").val([]).trigger('change');
  $("#rol_id").val([]).trigger('change');
  $("#region_id").val([]).trigger("change");

});


function eliminar(library_id, image, file) {
  Swal.fire({
    title: '¿Está seguro de eliminar el resultado de esta evaluación?',
    icon: 'warning',
    heightAuto: false,
    showCancelButton: true,
    confirmButtonColor: '#9b9b9b',
    cancelButtonColor: '#FF0000',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      // Si el usuario confirma, ejecuta la llamada AJAX
      $.ajax({
        url: 'controllers/biblioteca_admin.php',
        type: 'POST',
        dataType: 'JSON',
        data: { opcn: 'eliminar', library_id: library_id, image: image, file: file },
      })
      .done(function(data) {
        Swal.fire({
          text: data.msj,
          icon: data.type === 'success' ? 'success' : 'error',
          timer: 4000,
          showConfirmButton: false
        });
        init();
      })
      .fail(function() {
        Swal.fire({
          text: 'Ocurrió un error al intentar eliminar el registro.',
          icon: 'error',
          timer: 3000,
          showConfirmButton: false
        });
        console.log("error");
      });
    }
  });
}

function eliminar_old( library_id, image, file ){
  var r = confirm("¿Está seguro de eliminar el resultado de esta evaluación?");
  if (r) {
      $.ajax({
         url: 'controllers/biblioteca_admin.php',
      type: 'POST',
      dataType: 'JSON',
      data: {opcn: 'eliminar', library_id:library_id, image: image, file: file},
      })
      .done(function( data ) {
        notyfy({
            text: data.msj,
            type: data.type
        });
        init();
      })
      .fail(function() {
        console.log("error");
      });

  }else{
    return false;
  }
};

// Selec que estan dentro de form para cargar o actualizar lso archivos
$(document).ready(function(){
    // Select Placeholders
    $("#segment_id").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });

    $("#status_id").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });
    $("#charge_id").select2({
        placeholder: "Seleccione la (las) trayectorias",
        allowClear: true
    });

    $("#dealer_id").select2({
        placeholder: "Seleccione la (las) empresas",
        allowClear: true
    });
    $("#rol_id").select2({
        placeholder: "Seleccione el perfil",
        allowClear: true
    });
    $("#region_id").select2({
      placeholder: "Seleccione el Pais",
      allowClear: true,
    });
});
//Fin select


// Inicio Funcion para seleaccionar un archivo o una URL
url_archivo = false;
$('#checkbox').click(function  input (){
  if($("#checkbox").is(':checked')) {
    url_archivo = true;
    $('#archivo_biblioteca').css('display', 'none');
    $('#video_youtube').css('display', 'block');
  } else {

    url_archivo = false;
    $('#archivo_biblioteca').css('display', 'block');
    $('#video_youtube').css('display', 'none');
  }
});
// Fin Funcion para seleaccionar un archivo o una URL

//Inicio para subir o crear los archivos
function _(el){
  return document.getElementById(el);
}
// $('#checkbox').change(function(event) {
//   $('.checkbox .checkbox-custom #checkbox').prop('checked')
// });
function uploadFile() {
  // Detectar si es una URL de YouTube
  let url_archivo = $('#checkbox').prop('checked');
  let checkbox = url_archivo ? 'on' : 'off';

  // Validaciones básicas
  if ($('#name').val() == '') {
    notyfy({ text: 'Ingresa un nombre', type: 'warning' });
    return;
  }

  if ($('#description').val() == '') {
    notyfy({ text: 'Ingresa una descripción', type: 'warning' });
    return;
  }

  // Validaciones específicas en modo edición
  if (opcn == 'editar') {
    if ($('#image').val() == '') {
      if (!confirm("No has seleccionado una imagen, no se modificará la actual, ¿desea continuar?")) return;
    }

    if (!url_archivo && $('#file1').val() == '') {
      if (!confirm("No has seleccionado un archivo, no se modificará el actual, ¿desea continuar?")) return;
    }
  } else {
    // Modo creación
    if (url_archivo) {
      if ($('#url').val() == '') {
        notyfy({ text: 'Escribe una URL para tu archivo', type: 'warning' });
        return;
      }
    } else {
      if ($('#file1').val() == '') {
        notyfy({ text: 'Selecciona un archivo', type: 'warning' });
        return;
      }
    }
  }

  // Manejo del nombre del archivo o URL
  var newFileName = "";
  if (!url_archivo) {
    let file1Input = document.getElementById('file1');
    if (file1Input.files.length > 0) {
      let fileName = file1Input.files[0].name;
      let arrayFileName = fileName.split(".");
      newFileName = "";
      for (let i = 0; i < arrayFileName.length; i++) {
        if (i == arrayFileName.length - 1) newFileName += '.';
        newFileName += arrayFileName[i];
      }
    }
  } else {
    newFileName = $('#url').val();
  }

  // Preparar los datos para envío
  var formdata = new FormData();

  if (!url_archivo) {
    let file1Input = document.getElementById('file1');
    if (file1Input.files.length > 0) {
      formdata.append("file1", file1Input.files[0]);
    }
  }

  let imageInput = document.getElementById('image');
  if (imageInput.files.length > 0) {
    formdata.append("image", imageInput.files[0]);
  }

  formdata.append('name', $('#name').val());
  formdata.append('name_file', newFileName);
  formdata.append('description', $('#description').val());
  formdata.append('segment_id', $('#segment_id').val());
  formdata.append('status_id', $('#status_id').val());
  formdata.append('opcn', opcn);
  formdata.append('charge_id', $('#charge_id').val());
  formdata.append('region_id', $('#region_id').val());
  formdata.append('dealer_id', $('#dealer_id').val());
  formdata.append('rol_id', $('#rol_id').val());
  formdata.append('url', $('#url').val());
  formdata.append('checkbox', checkbox);
  formdata.append('library_id', library_id); 
  // Enviar con AJAX
  var ajax = new XMLHttpRequest();
  ajax.upload.addEventListener("progress", progressHandler, false);
  ajax.addEventListener("load", completeHandler, false);
  ajax.addEventListener("error", errorHandler, false);
  ajax.addEventListener("abort", abortHandler, false);

  ajax.open("POST", "controllers/biblioteca_admin.php");
  ajax.send(formdata);
}


function progressHandler(event){
  var percent = (event.loaded / event.total) * 100;
  _("progressBar").style.width = Math.round(percent)+'%';
  _("status").innerHTML = Math.round(percent)+'% Cargando... por favor espere';
}
function completeHandler(event){
  var datos = JSON.parse(event.target.responseText);
  console.log(datos)
  _("status").innerHTML = datos.msj+'<br>'+datos.cargos+'<br>'+datos.concesionarios+'<br>'+datos.roles

  setTimeout(_("progressBar").style.width = "0", 3000);

   notyfy({
                    text: 'Archivo cargado correctamente ',
                    type: 'success' // alert|error|success|information|warning|primary|confirm
                });
  init();
  //oculta la modal y la notificacion despues de 3 segundos Freddy mendoza/05/07/2020
  $('#Modalprogress_bar').modal('hide')
  setTimeout(function(){ $('.notyfy_message').click(); }, 3000);
}
function errorHandler(event){
  _("status").innerHTML = "Upload Failed";
}
function abortHandler(event){
  _("status").innerHTML = "Upload Aborted";
}
//Fin funcion para cargar el archivo
let library_id = null;
function editar(id) {
    opcn = 'editar';
    library_id = id;

    // --- LIMPIAR TODOS LOS CAMPOS ANTES DE CARGAR DATA ---
    $('#upload_form')[0].reset(); // limpia todos los inputs y textareas
    $('#charge_id, #region_id, #dealer_id, #rol_id, #segment_id, #status_id').val(null).trigger('change'); // limpia los selects con múltiples opciones

    $('#checkbox').prop('checked', false); // desmarca el checkbox manualmente
    $('#video_youtube').hide(); // oculta campo URL
    $('#archivo_biblioteca').show(); // muestra campo archivo
    $('#url').val(''); // limpia campo URL
    $('#image').val('');
    $('#file1').val('');
    $('#status').html('');
    $('#progressBar').css('width', '0%');

    // --- ABRIR MODAL ---
    $('#Modalprogress_bar').modal('show');

    // --- CONSULTAR DATOS Y LLENAR FORMULARIO ---
    $.ajax({
        url: 'controllers/biblioteca_admin.php',
        type: 'POST',
        dataType: 'JSON',
        data: { opcn: 'consultar_libreria', library_id: library_id },
    })
    .done(function(data) {
        console.log(data);

        // Llenar campos múltiples
        $("#charge_id").val(data.cargos.map(e => e.charge_id)).trigger('change');
        $("#region_id").val(data.pais.map(e => e.pais_id)).trigger('change');
        $("#dealer_id").val(data.concesionarios.map(e => e.dealer_id)).trigger('change');
        $("#rol_id").val(data.roles.map(e => e.rol_id)).trigger('change');

        // Checkbox de YouTube y su campo relacionado
        if (data.libreria.checkbox === 'on') {
            $('#checkbox').prop('checked', true);
            $('#video_youtube').show();
            $('#archivo_biblioteca').hide();
            $('#url').val(data.libreria.file);
        } else {
            $('#checkbox').prop('checked', false);
            $('#video_youtube').hide();
            $('#archivo_biblioteca').show();
            $('#url').val('');
        }

        // Inputs simples
        $('#name').val(data.libreria.name);
        $('#description').val(data.libreria.description);
        $('#segment_id').val(data.libreria.specialty_id).trigger('change');
        $('#status_id').val(data.libreria.status_id).trigger('change');

        // Limpia notificaciones luego de unos segundos
        setTimeout(() => $('.notyfy_message').click(), 3000);
    })
    .fail(function() {
        console.log("Error al consultar los datos de la biblioteca");
    });
}
