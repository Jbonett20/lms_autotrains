$(document).ready(function () {
  $("#curso").select2({
    placeholder: "Seleccione un curso",
    allowClear: true,
  });

  $("#fecha").select2({
    placeholder: "Seleccione una fecha",
    allowClear: true,
  });

  Cursos(); // METODO CURSOS
});

// DECLARACIÓN DE VARIABLES
let curso = document.querySelector("#curso");
let fechaProgramacion = document.querySelector("#fecha");
let frmReporte = $("#frmReporte");

// METODO QUE LISTA TODOS LOS CURSOS EN EL SELECT
const Cursos = () => {
  $.ajax({
    type: "POST",
    url: "./controllers/reporte_curso_estudiantes.php",
    data: { opc: "ctrCursos" },
    dataType: "JSON",
    success: function (res) {
      let options = '<option></option>'
      options += res
        ?.map((e, i) => {
          return `<option value="${e.course_id}">${e.course}</option>`;
        })
        .join(" ");
      curso.innerHTML = options;
    },
  });
};

// EVENTO QUE BUSCA LAS FECHAS QUE SE PROGRAMO EL CURSO
$("#curso").change(function (e) {
  e.preventDefault();
  let opt = e.target.value;
  $("#fecha").removeAttr("disabled");
  if (!opt) {
    $('#fecha').val('').trigger('change');
    fechaProgramacion.innerHTML = "";
    $("#fecha").attr("disabled", "disabled");
    return;
  }
  FechasProgramacion(opt);
});

// METODO QUE LISTA LAS FECHA DE PROGRAMACION DE UN CURSO DADO
const FechasProgramacion = (curso) => {
  $.ajax({
    type: "POST",
    url: "./controllers/reporte_curso_estudiantes.php",
    data: { opc: "ctrFechas", curso },
    dataType: "JSON",
    success: function (res) {
      let options = '<option></option>'
      options += res
        ?.map((e, i) => {
          return `<option value="${e.fecha}">${e.fecha}</option>`;
        })
        .join(" ");
      fechaProgramacion.innerHTML = options;
    },
  });
};

// EVENTO PARA GENERAR EL REPORTE EN FORMATO EXCEL
frmReporte.submit(function (e) {
  e.preventDefault();
  let curso = document.querySelector("#curso").value;
  let fecha = document.querySelector("#fecha").value;

  if (!curso) {
    notyfy({
      text: 'Debes selecionar un curso',
      type: 'warning'
    });
    // console.log("Debes selecionar un curso");
    return
  }

  if (!fecha) {
    notyfy({
      text: 'Debes selecionar una fecha de programación',
      type: 'warning'
    });
    // console.log("Debes selecionar una fecha de programación");
    return
  }
  
  window.location.href = `./controllers/reporte_curso_estudiantes.php?opc=ctrReporte&curso=${curso}&fecha=${fecha}`;
  
});
