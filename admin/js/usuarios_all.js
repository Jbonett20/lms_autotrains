$(function () {
  var oMemTable = $('#TableData').dataTable({
    "bProcessing": true,
    "bServerSide": true,
    "sAjaxSource": "controllers/usuarios_all.php?action=getElementsAjax",
    "sPaginationType": "bootstrap",
    "sDom": "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
    "aaSorting": [[0, "asc"]],
    "sScrollX": "100%",
    "sScrollXInner": "100%",
    "bScrollCollapse": true,
    "oLanguage": {
      "sLengthMenu": "Mostrando _MENU_ Registros por página",
      "sZeroRecords": "No hay registros que coincidan con la búsqueda",
      "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
      "sInfoEmpty": "Mostrando 0 to 0 of 0 registros",
      "sInfoFiltered": "(filtrado de _MAX_ registros totales)",
      "sEmptyTable": "No hay registros disponibles",
      "sSearch": "Buscar en todos los campos:",
      "sProcessing": "Procesando búsqueda...",
      "oPaginate": {
        "sNext": "Siguiente",
        "sPrevious": "Anterior",
        "sFirst": "Inicio",
        "sLast": "Fin"
      }
    },
    "fnServerData": function (sSource, aoData, fnCallback, oSettings) {
      // Implementar debouncing para la búsqueda
      var searchValue = '';
      for (var i = 0; i < aoData.length; i++) {
        if (aoData[i].name === 'sSearch') {
          searchValue = aoData[i].value;
          break;
        }
      }

      // Limpiar timeout anterior
      if (window.searchTimeout) {
        clearTimeout(window.searchTimeout);
      }

      // Esperar 500ms después de que el usuario deje de escribir
      window.searchTimeout = setTimeout(function () {
        oSettings.jqXHR = $.ajax({
          "dataType": 'json',
          "type": "GET",
          "url": sSource,
          "data": aoData,
          "success": function (json) {
            fnCallback(json);
          },
          "error": function (xhr, error, thrown) {
            console.error('Error en la búsqueda:', error);
            notyfy({
              text: 'Error al cargar los datos. Por favor, intente nuevamente.',
              type: 'error'
            });
          }
        });
      }, searchValue ? 500 : 0); // Solo aplicar delay si hay texto de búsqueda
    }
  });

  // Mejorar el placeholder del campo de búsqueda
  setTimeout(function () {
    $('.dataTables_filter input').attr('placeholder', 'Buscar por nombre, cédula, email, cargo, empresa, etc...');
    $('.dataTables_filter input').css('width', '300px');
  }, 100);
});
$(document).ready(function () {
  $("#charge_id").select2({
    placeholder: "Seleccione uno",
    allowClear: true
  });
  $("#rol_id").select2({
    placeholder: "Seleccione uno",
    allowClear: true
  });
  $("#status_id").select2({
    placeholder: "Seleccione uno",
    allowClear: true
  });
  $("#headquarter_id").select2({
    placeholder: "Seleccione uno",
    allowClear: true
  });

  $("#dealer_id").select2({
    placeholder: "Seleccione uno",
    allowClear: true
  });
  $("#type_user_id").select2({
    placeholder: "Seleccione uno",
    allowClear: true
  });
  $("#action").select2({
    placeholder: "Seleccione el perfil",
    allowClear: true
  });
  $("#headquarter_id_m").select2({
    placeholder: "Seleccione el perfil",
    allowClear: true
  });
  $("#cargar_headquarter").select2({
    placeholder: "Seleccione uno",
    allowClear: true
  });
  $("#no_time_ev").select2({
    placeholder: "Seleccione uno",
    allowClear: true
  });

  /* Oculta la precarga */
  $(".loader").fadeOut()
});

function validarAdjunto(archivo) {
  /* Oculta la precarga */
  $(".loader").fadeOut()
  var extenciones = new Array(".csv", ".xls");
  var resultado = false;
  if (!archivo) {
    notyfy({
      text: 'No se ha seleccionado ningún archivo',
      type: 'error' // alert|error|success|information|warning|primary|confirm
    });
  } else {
    var extencion = (archivo.substring(archivo.lastIndexOf("."))).toLowerCase();
    console.log(extencion);
    for (var i = 0; i < extenciones.length; i++) {
      if (extenciones[i] == extencion) {
        resultado = true;
        break;
      }//fin if
    }//fin for
    if (!resultado) {
      notyfy({
        text: 'No se ha seleccionado ningún archivo en formato separado por comas (.csv)',
        type: 'error' // alert|error|success|information|warning|primary|confirm
      });
    }
  }//fin else
  return resultado;
}//fin funcion validar
$("#form_CargarCSV").submit(function (event) {
  /* Muestra la precarga */
  try {
    event.preventDefault();
  $(".loader").fadeIn();
  /* $(".modal-footer").html('none'); */
  var archivo = $("#archivo_csv").val();
  var headquarter = $("#cargar_headquarter").val();
  if (validarAdjunto(archivo)) {
    var datos = new FormData();
    datos.append("archivo_csv", $("#archivo_csv")[0].files[0]);
    datos.append("opcn", "cargar");
    datos.append("cargar_headquarter", headquarter);
    $.ajax({
      type: 'post',
      dataType: 'html',
      url: 'usuarios_ajax.php',
      contentType: false,
      data: datos,
      processData: false
    }).done(function (respuesta) {
      $("#cerrarForm").trigger("click");
      $("#div_resultado").html(respuesta);
      $("#btn_resultado").trigger("click");
      /* Oculta la precarga */
      $(".loader").fadeOut()
      
    });
  }
} catch (error) {
  console.log(error)
}

  

});
$('#descargar_plantilla').click(function(){
  Swal.fire({
    title: 'Para llenar la planilla exitosamente y realizar una carga masivamente de usuarios se le recomienda ver las instrucciones. ¿Desea continuar con la descarga?',
    icon: 'info',
    iconColor: '#9b9b9b',
    confirmButtonColor: '#9b9b9b'
  }).then((result) => {
    if (result.isConfirmed) {
        window.location.href = 'usuarios_ajax.php?opcion=plantilla';
    }
  });
});
