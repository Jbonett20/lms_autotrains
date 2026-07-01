import Crud from "../../helpers/js/Crud.js"
import { Toas } from '../pais/pais.js'
/* import { Toas } from "../../helpers/js/Toas.js" */
//lo primero que se ejecuta
document.addEventListener("DOMContentLoaded",function(e){
    e.preventDefault()
})

$('body').on('click', '#btnDepCiudad', function(){
    let idPais = $(this).data('pais')
    let idDepartamento = $(this).data('departamento')
    let idCiudad = $(this).data('ciudad')
    let Ciudad = $(this).data('city')
     listarDepartamentosXPais(idPais, 'select') 
    $('#nombCiudad').val(Ciudad)
    $('#idNombPais').val(idPais)
    $('#idCiu').val(idCiudad)
    $('#idDep').val(idDepartamento)
    
     // Ajustar la posición vertical del modal
     $('#modalDepCiu').on('shown.bs.modal', function () {
        $(this).css('top', '24%'); // Puedes ajustar el valor para modificar la posición
      });
      // Llamar a la función con callback
    listarDepartamentosXPais(idPais, 'select', function() {
        // Solo cuando se hayan cargado los <option> del select
        $('#selectCiuDept').val(idDepartamento).trigger('change') // si usas select2
        $('#modalDepCiu').modal('show')
        $('#modDetalles').modal('hide')
    })

      $('#modalDepCiu').modal('show')
      $('#modDetalles').modal('hide')
      $('#selectCiuDept').val(idDepartamento)
      
})
function listarDepartamentosXPais(idPais, tipo, callback = () => {}){
    let crud = new Crud(`app/controllers/Departamento.php?id=${idPais}&tipo=${tipo}`)
     crud.consultar((res)=>{
         console.log(res) 
        if(tipo === 'tabla'){
            let detalle = '';
            res.data.forEach(el =>{
                   detalle += `<tr>
                                    <td class="span">
                                        ${el.zone.toUpperCase()}
                                    </td>
                                    <td class="span">
                                        ${el.area.toUpperCase()}
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-light" id="btnDepCiudad" data-pais="${el.region_id}" data-departamento="${el.zone_id}" data-city="${el.area}" data-ciudad="${el.area_id}">Editar</button>
                                    </td>
                                </tr>`            
            }) 
             // Destruye el DataTable anterior si existe
            if ($.fn.DataTable.isDataTable('#tablaDetalle')) {
                $('#tablaDetalle').DataTable().destroy();
            }
            $('#tablaDetalle tbody').html(detalle)
            // Inicializa DataTable
          $('#tablaDetalle').DataTable({
              responsive: true,
          }); 
        }else if (tipo === 'select'){
  if(res.data && Array.isArray(res.data)){
    let option = '';
    res.data.forEach(el =>{
      option +=`<option value="${el.zone_id}">${el.zone}</option>` 
    }) 
    $('#selectCiuDept').html(`<option></option>${option}`);
    $('#selec').html(`<option></option>${option}`);
    $('#selec').select2({
      placeholder: "Seleccione un departamento",
      allowClear: true,
    });
    callback()
  }else{
    console.error('Error:', res);
    $('#selectCiuDept').html('<option>No hay departamentos</option>');
    callback()
  }
}
    })
    
}
$('body').on('submit', '#formEditarCiuDep', function(e){
    e.preventDefault()
    let ciudadDepartamento = $('#formEditarCiuDep').serializeArray()
    let data = {};
    ciudadDepartamento.forEach(el => {
        data[el.name] = el.value
    });
    let crud = new Crud('app/controllers/Ciudad.php')
    crud.editar(data,(res)=>{
        const {error, mensaje, icono } = res
        Toas(icono, "Alerta", mensaje)
         if(!error){
            /* location.reload(); */
             $('#modalDepCiu').modal('hide')
         }
    })
})
//aquí recibe lo que exporta de pais.js
export { listarDepartamentosXPais }