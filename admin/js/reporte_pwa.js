$(document).ready(function(){
    // Select Placeholders
    $('#start_date1').bdatepicker({
        format: "yyyy-mm-dd",
        startDate: "2015-01-01"
    });
    $('#end_date1').bdatepicker({
        format: "yyyy-mm-dd",
        startDate: "2015-01-01"
    });
    $('#consultar_btn').click(function () {
        $('#opcn').val('consultar');
    });
});

function validar() {
    let start_date = new Date($('#start_date1').val()); 
    let end_date = new Date($('#end_date1').val());
    
        let diasdif= end_date.getTime()-start_date.getTime();
        let contdias = Math.round(diasdif/(1000*60*60*24));
        console.log(contdias)
        if( contdias > 31){
            alert('Seleccione una fecha no mayor a 30 días')
            return false;
        }else{
            return true;
        }   
}
$(document).ready(function () {
        $('#miTabla1').DataTable({
            "paging": true,   // Activar paginación
            "lengthChange": false,  // Ocultar control para cambiar número de registros por página
            "searching": false, // Activar búsqueda
            "ordering": true,  // Activar ordenamiento
            "info": true,  // Mostrar información de la tabla (página actual, total de registros, etc.)
            "autoWidth": false,  // Desactivar el ajuste automático del ancho de las columnas
            "pageLength": 10  // Número de registros por página
        });
    });
 
