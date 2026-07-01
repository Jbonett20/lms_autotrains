/**
 * @author Rafael Arrieta Salcedo <rarrieta@luduscolombia.com>
 * @create date 2022-02-07 10:08:43
 * @desc Se configura archivo base para todo el proyecto
 */

// Evento que carga la actualizar la pagina
document.addEventListener("DOMContentLoaded", async() => {
  await GetInfoDataTable(); // configuracion opciones DataTable
  await Table(); // Tabla de cursos
  
});

let table;
const Table = async ()=>{
  table = $("#tblDatos").DataTable({
    ajax: {
      url: "../controllers/empresaControllers.php",
      dataType: "JSON",
      method: "GET",
      data: { opc: "ctrListar" },
    },
    columns: [
      { data: "empresa_id", title: "#" },
      { data: "empresa", title: "Empresa" },
      { data: "fecha_creacion", title: "FECHA CREACION" },
      { data: "name", title: "CREADOR" },
      { data: "estado_id", title: "ESTADO",
        render: function (data, type, row) {
            return `${(row.estado_id == 1) ? 'ACTIVO' : 'INACTIVO'}`;
        }
      },
      { data: "estado_id", title: "ACCION",
      render: function (data, type, row) {
        return `<div class="flex flex-wrap" style="justify-content: center;">
                <button class="btn btn-warning mr-1 mb-2 addUpdate editar" 
                        data-operacion="mdlUpdate"
                        data-datos='${JSON.stringify(row)}'
                        data-tw-toggle="modal"
                        data-tw-target="#modAddUpdate">
                  <i class="fa fa-pencil"></i>
                </button>
                <button class="btn btn-danger mr-1 mb-2 inhabilitar"
                        onclick="Eliminar(${row.empresa_id},${row.estado_id})">
                  <i class="fa fa-trash"></i>
                </button>
                <button class="btn btn-warning mr-1 mb-2 sedes"
                        onclick="Sedes(${row.empresa_id})">
                        <i class="fa fa-eye"></i>
                </button>
              </div>`;
      }
    },
    ],
    ...configDataTable
  });

  let btnNuevo = `<div class="flex flex-wrap">
                    <button class="btn btn-success mt-2 addUpdate agregar"
                            data-operacion="mdlAdd"
                            data-tw-toggle="modal"
                            data-tw-target="#modAddUpdate">
                      <i class="fa fa-plus mr-2"></i> AGREGAR
                    </button>
                  </div>`;

  $("#tblDatos_length").append(btnNuevo);

  let option = table.columns()[0].map((el, index) => {
      if (table.columns().header()[index].innerText == "Empresa") {
        return `<option value="${index}">${table.columns().header()[index].innerText
          }</option>`;
      }
    })
    .join(" ");
  $("#nameCampo").html(option);
  //espera que la table se cargue por completo para ejecutarse
  $('#tblDatos').DataTable().on("draw", function(){
    // Toltis
    tippy('.editar', {
        content: "Editar",
      });
    tippy('.inhabilitar', {
      content: "Inhabilitar",
    });
    tippy('.agregar', {
      content: "Agregar",
    });
    tippy('.sedes', {
      content: "Ver sedes por empresa",
    });
  })
}

// NOS REDIRECCIONA AL DETALLE DEL CURSO SELECCIONADO
const Sedes = (id) => {
  window.location.href = `sedes?id=${id}`
};
// Evento para add o update
document.querySelector("#Agregar").addEventListener("click", async (ev)=>{
  ev.preventDefault()
  let form = document.querySelector("#frm")
  let elementos = {};
  elementos["opc"] = "ctrAddUpdate";
  // Configuración de los componentes del formularios que son requeridos
  let restricciones = {
    empresa: {
      presence: { message: "es requerido" },
    },
  };
  const errors = validate(form, restricciones);
  if (errors) {
    // Metodo que valida si hay componentes requeridos vacios en un formulario y los toma como error
    erroresValidacionFormulario(form, errors);
    return;
  }

  // Datos del formulario
  form.elements.forEach((e) => {
    elementos[e.name] = e.value;
  });
  let { data, error } = await All("POST", "../controllers/empresaControllers.php", elementos);
  notificacion(error, "Nuevo", data.mensaje);
  table.ajax.reload();
  // Cerramos la modal
  document.querySelector("#cerrarModalAgregar").click()
})

$('body').on('click','.addUpdate',function(){
    document.getElementById('frm').reset();
    $('#operacion').val($(this).data('operacion'))
    $('.title').html(($(this).data('operacion') == 'mdlAdd') ? 'AGREGAR' : 'EDITAR')
    if($(this).data('operacion') == 'mdlAdd') return;
    let datos = $(this).data('datos');
    $('#id').val(datos.empresa_id)
    $('#empresa').val(datos.empresa)
})
// FUNCTION ELIMINAR
const Eliminar = (id,estado) => {
  swal({
    title: (estado) ? 'Inactivar' : 'Activar',
    text: `Estas seguro de (${estado ? 'Inactivar' : 'Activar'}) este registro`,
    icon: 'warning',
    buttons: true,
    buttons: ["NO", `SI,(${estado ? 'Inactivar' : 'Activar'})`],
    dangerMode: true,
}).then((resul) => {
  if(!resul) return
  inactivar(id,estado)
});
}
 const inactivar = async (id,estado) => {
  let elementos = {
    opc: 'ctrDelete',
    id: id,
    estado: (estado) ? '0' : '1'
  };
  let { data, error } =  await All("PUT", "../controllers/empresaControllers.php", elementos);
  notificacion(error, "Nuevo", data.mensaje);
  table.ajax.reload();
 }

