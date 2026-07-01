// METODO QUE LISTA LOS ESTADOS
const Estados = async () => {
  let { data, error } = await GetAll("GET", "../controllers/estadosController.php", "ctrOpcionesSelect");
  if (!error) {
    let opts = data.map(function (e, i) {
      return `<option value="${e.estado_id}">${e.estado.toUpperCase()}</option>`
    }).join(" ")
    
    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["estado"]) {
      document.getElementById("frmAgregar").elements["estado"].innerHTML = opts
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["estado"]) {
      document.getElementById("frmEditar").elements["estado"].innerHTML = opts
    }
    
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

// METODO QUE LISTA LOS PAISES
const Paises = async () => {
  let { data, error } = await GetAll("GET", "../controllers/paisesController.php", "ctrOpcionesSelect");
  if (!error) {
    let opts = data.map(function (e, i) {
      return `<option value="${e.pais_id}">${e.pais.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["pais"]) {
      document.getElementById("frmAgregar").elements["pais"].innerHTML = opts
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["pais"]) {
      document.getElementById("frmEditar").elements["pais"].innerHTML = opts
    }

  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

// METODO QUE LISTA LOS GENEROS
const Generos = async () => {
  let { data, error } = await GetAll("GET", "../controllers/generosController.php", "ctrOpcionesSelect");
  if (!error) {
    let opts = data.map(function (e, i) {
      return `<option value="${e.genero_id}">${e.genero.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["genero"]) {
      document.getElementById("frmAgregar").elements["genero"].innerHTML = opts
    }

    if (document.getElementById("frmEditar")  && document.getElementById("frmEditar").elements["genero"]) {
      document.getElementById("frmEditar").elements["genero"].innerHTML = opts
    }
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

// METODO QUE LISTA TODO LOS TIPO DE CURSOS
const TipoCursos = async () => {
  let { data, error } = await GetAll("GET", "../controllers/tipoCursoController.php", "ctrOpcionesSelect");
  if (!error) {
    let opts = data.map(function (e, i) {
      return `<option value="${e.tipo_curso_id}">${e.tipo.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["tipo_curso"]) {
      document.getElementById("frmAgregar").elements["tipo_curso"].innerHTML = opts
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["tipo_curso"]) {
      document.getElementById("frmEditar").elements["tipo_curso"].innerHTML = opts
    }
    
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

// METODO QUE LISTA LAS ESPECIALIDADES
const Especialidades = async () => {
  let { data, error } = await GetAll("GET", "../controllers/especialidadController.php", "ctrOpcionesSelect");
  if (!error) {
    
    let opts = data.map(function (e, i) {
      return `<option value="${e.especialidad_id}">${e.especialidad.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["especialidad"]) {
      document.getElementById("frmAgregar").elements["especialidad"].innerHTML = opts
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["especialidad"]) {
      document.getElementById("frmEditar").elements["especialidad"].innerHTML = opts
    }

  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

// METODO QUE LISTA LOS NIVELES
const Niveles = async () => {
  let { data, error } = await GetAll("GET", "../controllers/nivelesController.php", "ctrOpcionesSelect");
  if (!error) {

    let opts = data.map(function (e, i) {
      return `<option value="${e.nivel_id}">${e.nivel.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["nivel"]) {
      document.getElementById("frmAgregar").elements["nivel"].innerHTML = opts
    }
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

// METODO QUE LISTA LAS TRAYECTORIAS "CARGOS"
const Trayectorias = async () => {
  let { data, error } = await GetAll("GET", "../controllers/cargosController.php", "ctrOpcionesSelect");
  if (!error) {

    let opts = data.map(function (e, i) {
      return `<option value="${e.cargo_id}">${e.cargo.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["cargo"]) {
      document.getElementById("frmAgregar").elements["cargo"].innerHTML = opts;
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["cargo"]) {
      document.getElementById("frmEditar").elements["cargo"].innerHTML = opts
    }
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

// METODO QUE LISTA LOS USUARIO CON EL ROL DE PROFESOR
const Profesores = async () => {
  let { data, error } = await GetAll("GET", "../controllers/usuariosController.php", "ctrProfesores");
  if (!error) {
    let opts = data.map(function (e, i) {
      return `<option value="${e.usuario_id}">${e.profesor.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["profesor"]) {
      $("#frmAgregar #profesor").append(opts)
    }

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["auxiliar"]) {
      $("#frmAgregar #auxiliar").append(opts)
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["profesor"]) {
      document.getElementById("frmEditar").elements["profesor"].innerHTML = opts
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["auxiliar"]) {
      document.getElementById("frmEditar").elements["auxiliar"].innerHTML = opts
    }
  } else {
    notificacion(true, "Error", error); // METODO PARA ENVIO DE NOTIFICACIONES SI OCURRE UN ERROR
  }
};

// METODO QUE LISTA LAS EMPRESAS
const Empresas = async () => {
  let { data, error } = await GetAll("GET", "../controllers/empresasController.php", "ctrOpcionesSelect");
  if (!error) {

    let opts = data.map(function (e, i) {
      return `<option value="${e.empresa_id}">${e.empresa.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["empresa"]) {
      document.getElementById("frmAgregar").elements["empresa"].innerHTML = opts;
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["empresa"]) {
      document.getElementById("frmEditar").elements["empresa"].innerHTML = opts
    }
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

// METODO QUE LISTA LOS SALONES
const Salones = async () => {
  let { data, error } = await GetAll("GET", "../controllers/salonesController.php", "ctrOpcionesSelect");
  if (!error) {

    let opts = data.map(function (e, i) {
      return `<option value="${e.salon_id}">${e.salon}</option>`
    }).join(" ")

    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["salon"]) {
      $("#frmAgregar #salon").append(opts)
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["salon"]) {
      $("#frmAgregar #salon").append(opts)
    }
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};
const TipoSede = async () => {
  let opts =  `<option value=""></option>
              <option value="1">PRINCIPAL</option>
               <option value="2">SEDE</option>`
  if (document.getElementById("frm")) {
    document.getElementById("frm").elements["tipoSede"].innerHTML = opts
  }
}
const Area = async () => {
  let { data, error } = await GetAll("GET", "../controllers/areasControllers.php", "ctrOpcionesSelect");
  if (!error) {

    let opts = data.map(function (e, i) {
      return `<option value="${e.area_id}">${e.area.toUpperCase()}</option>`
    }).join(" ")

    if (document.getElementById("frm") && document.getElementById("frm").elements["area"]) {
        document.getElementById("frm").elements["area"].innerHTML = opts;
    }
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

const Cursos = async (id) => {
 
  let { data, error } = await Get("GET", "../controllers/cursosController.php", "ctrOpcionesSelect", id);
  if (!error) {
    let opts = data.map(function (e, i) {
      return `<option value="${e.curso_id}">${e.curso.toUpperCase()}</option>`
    }).join(" ")
    
    if (document.getElementById("frmAgregar") && document.getElementById("frmAgregar").elements["prerrequisitos"]) {
      document.getElementById("frmAgregar").elements["prerrequisitos"].innerHTML = opts
    }

    if (document.getElementById("frmEditar") && document.getElementById("frmEditar").elements["prerrequisitos"]) {
      document.getElementById("frmEditar").elements["prerrequisitos"].innerHTML = opts
    }
    
  } else {
    // Metodo para envio de notificaciones si ocurre un error
    notificacion(true, "Error", error);
  }
};

const ModalCrearConfigSelects2 = () => {
  $("#frmAgregar #cargo").select2();
  $("#frmAgregar #tipo_curso").select2();
  $("#frmAgregar #estado").select2();
  $("#frmAgregar #especialidad").select2();
  $("#frmAgregar #nivel").select2();
  $("#frmAgregar #genero").select2();
  $("#frmAgregar #pais").select2();
  $("#frmAgregar #profesor").select2({
    placeholder: "SELECCIONE UN PROFESOR",
    allowClear: true
  });
  $("#frmAgregar #auxiliar").select2({
    placeholder: "SELECCIONE UN PROFESOR AUXILIAR",
    allowClear: true
  });
  $("#frmAgregar #salon").select2({
    placeholder: "SELECCIONE UN SALÓN",
    allowClear: true
  });
  $("#frmAgregar #ciudades").select2({
    placeholder: "SELECCIONE UN SALÓN",
    allowClear: true
  });
  // $("#frm #area").select2();
}

const ModalEditarConfigSelects2 = () => {
  $("#frmEditar #cargo").select2();
  $("#frmEditar #tipo_curso").select2();
  $("#frmEditar #estado").select2();
  $("#frmEditar #especialidad").select2();
  $("#frmEditar #genero").select2();
  $("#frmEditar #pais").select2();
  $("#frmEditar #profesor").select2({
    placeholder: "SELECCIONE UN PROFESOR",
    allowClear: true
  });
  $("#frmEditar #auxiliar").select2({
    placeholder: "SELECCIONE UN PROFESOR AUXILIAR",
    allowClear: true
  });
  $("#frmEditar #salon").select2({
    placeholder: "SELECCIONE UN SALÓN",
    allowClear: true
  });
}

