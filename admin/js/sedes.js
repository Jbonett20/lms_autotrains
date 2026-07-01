$(function () {
  var oMemTable = $("#TableData").dataTable({
    bProcessing: true,
    bServerSide: true,
    sAjaxSource: "controllers/sedes.php?action=getElementsAjax",
    sPaginationType: "bootstrap",
    sDom: "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
    aaSorting: [[0, "asc"]],
    sScrollX: "100%",
    sScrollXInner: "100%",
    bScrollCollapse: true,
    oLanguage: {
      sLengthMenu: "Mostrando _MENU_ Registros por página",
      sZeroRecords: "No hay registros",
      sInfo: "Mostrando _START_ a _END_ de _TOTAL_ registros",
      sInfoEmpty: "Mostrando 0 to 0 of 0 registros",
      sInfoFiltered: "",
      sEmptyTable: "No hay registros",
      sSearch: "Buscar",
      sProcessing: "procesando información...",
      oPaginate: {
        sNext: "Siguiente",
        sPrevious: "Anterior",
        sFirst: "Inicio",
        sLast: "Fin",
      },
    },
  });
});
$(document).ready(function () {
  // Select Placeholders
  $("#status_id").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#area_id").select2({
    placeholder: "Seleccione un area",
    allowClear: true,
  });
  $("#dealer_id").select2({
    placeholder: "Seleccione un concesionario",
    allowClear: true,
  });
  $("#type_headquarter").select2({
    placeholder: "Seleccione un tipo de sede",
    allowClear: true,
  });
  $("#category_id").select2({
    placeholder: "Seleccione una categoria",
    allowClear: false,
  });
});

let table;
const Table = async () => {
  table = $("#tblDatos").DataTable({
    ajax: {
      url: "../controllers/sedesControllers.php",
      dataType: "JSON",
      method: "GET",
      data: { opc: "ctrListar", id },
    },
    columns: [
      { data: "sede", title: "sede" },
      { data: "direccion1", title: "direccion1" },
      { data: "codigo_postal", title: "codigo_postal" },
      { data: "telefono1", title: "telefono1" },
      { data: "email1", title: "email1" },
      {
        data: "tipo_sede",
        title: "tipo_sede",
        render: function (data, type, row, meta) {
          return `${row.tipo_sede == 1 ? "PRINCIPAL" : "SEDE"}`;
        },
      },
      { data: "area", title: "area" },
      {
        data: "estado_id",
        title: "ESTADO",
        render: function (data, type, row, meta) {
          return `${row.estado_id == 1 ? "ACTIVO" : "INACTIVO"}`;
        },
      },
      {
        data: "estado_id",
        title: "ACCIONES",
        render: function (data, type, row, meta) {
          return `<div class="flex flex-wrap" style="justify-content: center;">
                <button class="btn btn-warning mr-1 mb-2 addUpdate editar" 
                        data-operacion="mdlUpdate"
                        data-datos='${JSON.stringify(row)}'
                        data-tw-toggle="modal"
                        data-tw-target="#modAddUpdate">
                  <i class="fa fa-pencil"></i>
                </button>
                <button class="btn btn-danger mr-1 mb-2 inhabilitar"
                        onclick="Eliminar(${row.sede_id},${row.estado_id})">
                  <i class="fa fa-trash"></i>
                </button>
              </div>`;
        },
      },
    ],
    ...configDataTable,
  });

  let btnNuevo = `<div class="flex flex-wrap">
                    <button class="btn btn-success mt-2 addUpdate agregar"
                            data-operacion="mdlAdd"
                            data-tw-toggle="modal"
                            data-tw-target="#modAddUpdate">
                      <i class="fa fa-plus mr-2"></i> AGREGAR
                    </button>
                  </div>`;

  $("#retornaElemento").click(function () {
    window.location = "sedes.php";
  });

  function valida() {
    var valid = 0;
    $("#headquarter").css("border-color", "#efefef");
    $("#bac").css("border-color", "#efefef");
    $("#address1").css("border-color", "#efefef");
    $("#phone1").css("border-color", "#efefef");
    $("#email1").css("border-color", "#efefef");
    var valid = 0;
    if ($("#headquarter").val() == "") {
      $("#headquarter").css("border-color", "#b94a48");
      valid = 1;
    }
    if ($("#bac").val() == "") {
      $("#bac").css("border-color", "#b94a48");
      valid = 1;
    }
    if ($("#address1").val() == "") {
      $("#address1").css("border-color", "#b94a48");
      valid = 1;
    }
    if ($("#phone1").val() == "") {
      $("#phone1").css("border-color", "#b94a48");
      valid = 1;
    }
    if ($("#email1").val() == "") {
      $("#email1").css("border-color", "#b94a48");
      valid = 1;
    }
    if (valid == 0) {
      if (confirm("¿Esta seguro de ejecutar esta instrucción?")) {
        return true;
      } else {
        notyfy({
          text: "ha cancelado la operación",
          type: "information", // alert|error|success|information|warning|primary|confirm
        });
        return false;
      }
    } else {
      notyfy({
        text: "Por favor verifíque la información que esta pendiente",
        type: "warning", // alert|error|success|information|warning|primary|confirm
      });
    }
  }

  function Operacion(msg) {
    // Obtener los valores de los campos
    var telefono1 = $("#phone1").val();
    var telefono2 = $("#phone2").val();
    // Validar: Verificar que teléfono 1 contenga solo números
    var telefono1_valido = /^[0-9]+$/.test(telefono1);
    if (telefono1 && !telefono1_valido) {
      notyfy({
        text: "El teléfono 1 solo puede contener números.",
        type: "error",
      });
      return;
    }

    // Validar: Verificar que teléfono 2 contenga solo números (si es que se proporciona)
    var telefono2_valido = /^[0-9]+$/.test(telefono2);
    if (telefono2 && !telefono2_valido) {
      notyfy({
        text: "El teléfono 2 solo puede contener números.",
        type: "error",
      });
      return;
    }

    $.ajax({
      url: "controllers/sedes.php",
      data: $("#formulario_data").serialize(),
      type: "post",
      dataType: "json",
      success: function (data) {
        var res0 = data.resultado;
        if (res0 == "SI") {
          notyfy({
            text: "La operación ha sido completada satisfactoriamente",
            type: "success", // alert|error|success|information|warning|primary|confirm
          });
        } else {
          notyfy({
            text:
              "No se ha logrado " +
              msg +
              " la información, por favor confirme su conexión y realicela nuevamente",
            type: "error", // alert|error|success|information|warning|primary|confirm
          });
        }
      },
    });
  }
};
