$(function() {
    var oMemTable = $('#TableData').dataTable({
        "bProcessing": true,
        "bServerSide": true,
        "sAjaxSource": "controllers/concesionarios.php?action=getElementsAjax",
        "sPaginationType": "bootstrap",
        "sDom": "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
        "aaSorting": [[ 0, "asc" ]],
        "sScrollX": "100%",
        "sScrollXInner": "100%",
        "bScrollCollapse": true,
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ Registros por página",
            "sZeroRecords": "No hay registros",
            "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando 0 to 0 of 0 registros",
            "sInfoFiltered": "",
            "sEmptyTable": "No hay registros",
            "sSearch": "Buscar",
            "oPaginate":{
                "sNext" : "Siguiente",
                "sPrevious" : "Anterior",
                "sFirst" : "Inicio",
                "sLast" : "Fin"
            }
        }
    });
});
$(document).ready(function(){
    // Select Placeholders
    $("#sentinel").select2({
        placeholder: "Seleccione un tipo",
        allowClear: true
    });
    $("#estado").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });
    $("#categoria").select2({
        placeholder: "Seleccione una categoria",
        allowClear: true
    });
     $("#perfilextendido").select2({
        placeholder: "Seleccione una opción",
        allowClear: true
    });
});

$( "#formulario_data" ).submit(function( event ) {
    if(valida()){
        if($('#opcn').val()=="crear"){
            Operacion('Crear');
        }else if($('#opcn').val()=="editar"){
            Operacion('Actualizar');
        }else{
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se ha logrado completar la operación',
                confirmButtonColor: '#9b9b9b'
            });
        }
        
    }
    event.preventDefault();
});

$("#retornaElemento").click(function() {
    window.location="concesionarios.php";
});

function valida(){
    var valid = 0;
    $('#nombre').css( "border-color", "#efefef" );
    var valid = 0;
    if($('#nombre').val() == ""){
        $('#nombre').css( "border-color", "#b94a48" );
        valid = 1;
    }
    if (valid == 0) {
        return true
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia',
            text: 'Por favor, verifique la información pendiente',
            confirmButtonColor: '#9b9b9b'
        });
        return false;
    }
}

function Operacion(msg) {
    $.ajax({
        url: 'controllers/concesionarios.php',
        data: $('#formulario_data').serialize(),
        type: 'post',
        dataType: "json",
        success: function(data) {
            var res0 = data.resultado;
            if (res0 == "SI") {
                Swal.fire({
                    icon: 'success',
                    title: 'Empresa completada exitosamente',
                    confirmButtonColor: '#9b9b9b'
                });
            } else if (res0 == "Duplicado") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Advertencia',
                    text: 'El concesionario ya fue registrado anteriormente',
                    confirmButtonColor: '#9b9b9b'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se ha logrado ' + msg + ' la información, por favor confirme su conexión y realícela nuevamente',
                    confirmButtonColor: '#9b9b9b'
                });
            }
        }
    });
}
