$(document).ready(function() {
  consultar()
    $("#multiple").select2({
                    placeholder: "Seleccione una sesión",
                    allowClear: true
          });

});

function consultar(){
    //var editar = '<button data-id="'+data[i].user_id+'" type="button" class="editar btn btn-success btn-xs" data-toggle="modal" data-target="#agregar_cursos"><i class="fa fa-edit" ></i></button>'
 var form_id=[];

    var tabla = $('#asistentes').dataTable({
     "destroy": true,
     "ajax":{

        url: 'controllers/reporte_chatpro.php',
        type: 'POST',
        dataType: 'JSON',
        data: {opcn:'consultar_reporte'},
        //dataSrc: ''
       },
      
      columns: [

      {data: 'form_id',title: "ID"},
      {data: 'modelo',title: "MODELO"},
      {data: 'motor',title: "MOTOR"},
      {data: 'transmision',title: "TRANSMISION"},
      {data: 'version',title: "VERSION"},
      {data: 'descripcion',title: "DESCRIPCION DEL CASO"},
      {data: null,title: "ESTADO",
               "render": function ( data, type, row) {
                //console.log(row.status)
                if (row.status == 2) {
                    row.status = 'Cerrado'
                }else{
                  row.status = 'Abierto'
                }
                // $('#num_asistentes').html(row.xnum_part+' Participantes');
                 return row.status
           
             },
      },
      {data: 'tecnico',title: "CLIENTE"},
      {data: 'date_creation',title: "FECHA DE CREACION"},
      {data: 'asesor',title: "ASESOR"},
      {data: 'date_edition',title: "FECHA DE CIERRE"},
      {data: null,title: "Asignar Asesor",
               "render": function ( data, type, row) {
                 console.log(row)
                if (row.status == 'Cerrado') {
                    row.status
                }else{
                    row.status = '<button data-form_id="'+row.form_id+'" type="button" class="editar btn btn-success btn-xs" data-toggle="modal" data-target="#asignar_asesor"><i class="fa fa-edit" ></i></button>'
                 
                }
                // $('#num_asistentes').html(row.xnum_part+' Participantes');
                 return row.status
           
             },
      },
      ],
      "language": {
      "sProcessing": "Procesando...",
      "sZeroRecords": "No se encontraron resultados",
      "sEmptyTable": "Ningun dato disponible en esta tabla",
      "oPaginate": {
      "sFirst": "Primero",
      "sLast": "0‰3ltimo",
      "sNext": "Siguiente",
      "sPrevious": "Anterior"
      },
      "oAria": {
      "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
      "sSortDescending": ": Activar para ordenar la columna de manera descendente"
      }
      }
      ,
      dom: 'lBfrtip',
      pageLength: 15,
      buttons: [
      {extend : 'excelHtml5',
      text: '<i class="las la-file-excel">EXCEL</i>',
      filename: 'clientes_autotrain',
      },
      {extend : 'pdfHtml5',
      text: '<i class="las la-file-pdf">PDF</i>',
      //orientation: 'landscape',
      filename: 'clientes_autotrain',
      exportOptions: {
      // columns: [0,1,2,3,4,5,6,7,8],
      }
      },
      {extend: 'print',text: '<i class="las la-print">IMPRIMIR</i>', filename: 'clientes_autotrain'}
      ]
        
    });
   
          
             
            
}
var form_id;
 $('body').on('click', '.editar', function() {
          
            form_id = $(this).data('form_id')
         
            $.ajax({
                    url: 'controllers/reporte_chatpro.php',
                    type: 'POST',
                    dataType: 'JSON',
                    data: {opcn: 'consultar_asesor'},
                })
                .done(function(data) {
                    console.log(data)

                   var datos = "";

                     $.each(data, function(key, value) {
                          //cursos_id = [value['course_id']]
                            
                            

                             datos += '<option value="' + value.user_id + '">' + value.nombre +' </option>';
                        });
                      $("#multiple").html(datos);
                   
                     //$("#multiple").val(cursos_id).trigger('change');
                })

                .fail(function() {
                    console.log("error");
                })
        })


$('#edit_asesor').submit(function (e) {
    e.preventDefault(); 

    var datos = $(this).serializeArray();
        datos.push({name:'opcn',value:'asignar_asesor'})
        datos.push({name:'form_id',value:form_id})
        
        $.ajax({
          url: 'controllers/reporte_chatpro.php',
          type: 'POST',
          dataType: 'JSON',
          data: datos,
        })
        .done(function(data) {
          //console.log(data);
          $('#asignar_asesor').modal('hide')
          consultar()
        })
        .fail(function() {
          console.log("error");
        })
        
});






