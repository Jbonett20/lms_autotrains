$(document).ready(function () {
    var height = $(window).height();
    $('#app').height(height - 150);
    getUsuarios('');
    consultar_formulario()
    
});

$('#update_list').on('click', function () {
    getUsuarios('');
});

$('#searchText').keyup(function (e) {
    let like = $(this).val();
    getUsuarios(like);
});

$('#transmision').select2({
     placeholder: "SELECCIONAR EL TIPO DE TRANSMISIÓN",
     allowClear: true,
 });

let form_id;
var asesor = "";
let array_user = '';

function consult_form_id(id_cliente){
    $.ajax({
        url: 'controllers/chatpro.php',
        type: 'POST',
        dataType: 'JSON',
        data: { opcn: 'consult_form_id', id_cliente}
    })
    .done(function(data) {
       // console.log(data[0].form_id);
       for (var i = 0; i < data.length; i++) {
           //console.log(data[i].form_id);
           if (data[i].form_id === null) {
                console.log('vacio')
           }else{
              form_id = data[i].form_id
              //$('.option_user').attr('data-form_id', form_id);
           }
           
       }
        
    })
    .fail(function() {
        console.log("error");
    })
   
    
}


function getUsuarios(like) {
    console.log(like)
    let  opcn = "";
    if( like == "" ){
        opcn = 'getUsuarios';
    }else{
        opcn = 'getUsuarioslike';
    }
    $.ajax({
        url: 'controllers/chatpro.php?'+opcn,
        type: 'POST',
        dataType: 'JSON',
        data: { opcn: opcn, like: like}
    })
        .done(function (data) {
            let list_chat = '';
            array_user = data.usr;
            asesor = data.asistencia;
            consult_form_id(data.usr[0].user_id)

            
            data.usr.forEach(function (e, i) {
              // console.log('esto es '+ form_id)
                list_chat += `<div class="row sideBar-body option_user" data-form_id="`+form_id+`" data-id="us_`+e.user_id+`" data-index_user="` + i + `">
                            <div class="col-sm-3 col-xs-3 sideBar-avatar">
                                <div class="avatar-icon">
                                    <img src="../assets/images/usuarios/`+ e.image + `">
                                </div>
                            </div>
                            <div class="col-sm-9 col-xs-9 sideBar-main">
                                <div class="row">
                                    <div class="col-sm-8 col-xs-8 sideBar-name">
                                        <span class="name-meta">`+ e.usuario + `
                                        </span>
                                    </div>
                                    <div class="col-sm-4 col-xs-4 pull-right sideBar-time">
                                        <span id=us_`+e.user_id+` class="time-meta pull-right">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>`
            });
            // setTimeout(()=>{alert('hola')},5000)
            $('#list_user').html(list_chat);
            $('.option_user').first().trigger('click');
            
        })
        .fail(function () {
            console.log('error');
            setTimeout(function(){ $('#formulario').css('display','none'); }, 10);
        });
}


let user_id;
$('#list_user').on('click', '.option_user', function () {
    let i = $(this).data('index_user');
    user_id = array_user[i].user_id;
    var id_form = $(this).data('form_id')
    //console.log('esto del lado del instructor '+id_form)
    if (id_form) {
        console.log('sin valor')
    }else{
        form_id = $(this).data('form_id')
    }
    
    //console.log('click '+ form_id)
    cambiarchat( array_user[i].usuario, array_user[i].image)

});

function cambiarchat(nombre, image) {
    $('#name_user_chat').html(nombre);
    $("#img_user_chat").attr("src", '../assets/images/usuarios/' + image);
    
    if (asesor) {
//console.log('entra '+asesor)
        $('#formulario').css('display','none')
        $('#app').css('display','block')
        $('#finalizar').css('display','block')
        //consultamsj();
    }else{
        $('#finalizar').css('display','none')
    }
   consultamsj();
    
}

$('#finalizar').click(function(event) {
    /* Act on the event */
    //alert(form_id)
    var f = new Date();
    var idmsj =  "msj_"+f.getTime();
    var msj = "*****************************Consulta*Anterior*Finalizada*****************************";
    
    $.ajax({
        url: 'controllers/chatpro.php',
        type: 'POST',
        dataType: 'JSON',
        data: {opcn: 'finalizar',form_id,user_id,msj,idmsj},
    })
    .done(function(data) {
        $('#finalizar').css('display','none');
        swal("Se ha cerrado el caso!", "Pero los mensajes se mantendrán visible!", "success");
         window.location.reload();
    })
    .fail(function() {
        console.log("error");
    })
});

$("#comment").keypress(function (e) {
    if (e.which == 13) {
        $('#frm_enviar').submit()
    }
});

$('#frm_enviar').submit(function (e) {
    e.preventDefault();
    var msj = $('#comment').val()
    if (msj.trim() == '') {
        return;
    }
      var data = new FormData();
            // var file = document.getElementById('file-archivo').files[0];
            // var photo_new = file == undefined ? '' : file ;
            var file = document.getElementById('file-photo').files[0];
            var photo_new = file == undefined ? '' : file;
            data.append('photo_new', photo_new);

            var other_data = $(this).serializeArray();
            $.each(other_data, function(key, input) {
                data.append(input.name, input.value);
            });
            data.append('form_id',form_id)
            data.append('user_id',user_id)
            data.append('msj',msj)
            data.append('opcn', 'nuevomsj');

     // var foto = $('#mi-foto').attr('src')
    //$('#photo2').attr("src",imagenglobal).hide().fadeIn('slow');
  

    var f = new Date();
    var idmsj =  "msj_"+f.getTime();
    var msj_div = `<div class="row message-body">
                        <div class="col-sm-12 message-main-sender">
                            <div class="sender">
                                <div class="message-text">
                                <img id="photo2 img01" onclick="onClick(this)" class="w3-hover-opacity">
                                    `+msj+`
                                </div>
                                <span class="message-time pull-right" id="`+idmsj+`">
                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                </span>
                            </div>
                        </div>
                    </div>`;
    $('#conversation').append(msj_div);
    //scrool_alfinal()
    data.append('idmsj',idmsj)
   
    $('#comment').val('')
          
    $.ajax({
                  url: "controllers/chatpro.php?nuevomsj",
                  data:         data,
                  contentType:  false,
                  processData:  false,
                  type:         'POST',
                  dataType:     'JSON',
    }).done(function( data ) {
        $("#photo").attr('src','');
        $('.previsualizar_img').css('display','none');
        if (!data.error) {
            // var x = document.getElementById("sonido_chat");
            // x.play();
            $('#'+data.idmsj).html(data.time+' <i class="fa fa-check text-info"></i>');
        }else{
            // var x = document.getElementById("sonido_chat");
            // x.play();
            $('#'+idmsj).html('<i class="fa fa-close text-danger"></i>');
        }

      })
      .fail(function( data ) {
        //var x = document.getElementById("sonido_chat");
        //x.play();
        $('#'+idmsj).html('<i class="fa fa-close text-danger"></i>');
      })
});

//-------------------formulario freddy-----------------------/// 

function consultar_formulario(){
    $.ajax({
        url: 'controllers/chatpro.php',
        type: 'POST',
        dataType: 'JSON',
        data: {opcn: 'consultar_formulario'},
    })
    .done(function(data) {

        if (asesor) {
        $('#formulario').css('display','none')
        $('#app').css('display','block')
        //consultamsj();
        return;
        }else if (data == ''){
             $('#app').css('display','none')
             $('#formulario').css('display','block')
             // console.log('entra2')

            }else{
                consultamsj()
            }

       for (var i = 0; i < data.length; i++) {
               
               if (data[i].status == 2) {
                 //location.reload();
                $('#app').css('display','none')
                $('#formulario').css('display','block')
               }else if(data[i].status == 1){
                form_id = data[i].form_id;
                $('#formulario').css('display','none')
                $('#app').css('display','block')

               }
        }

        //console.log(form_id)
    })
    .fail(function() {
        // setTimeout(function(){ $('#formulario').css('display','none'); }, 1000);
        console.log("error");
    })
    
}


$('#frm_catpro').submit(function(event) {
    event.preventDefault();
        var info={}
        
        var formu = $(this).serializeArray();

         info ={
             formu
          };
    
   
        var nombre = $('#nombre').val();
        var modelo = $('#modelo').val();
        var version = $('#version').val();
        var motor = $('#motor').val();
        var transmision = $('#transmision').val();
        var descripcion = $('#descripcion').val();
        
    
        

    var datos = $(this).serializeArray();
        datos.push({name:'opcn',value:'insertar_formulario'})
        datos.push({name:'user_id',value:user_id})

    $.ajax({
        url: 'controllers/chatpro.php',
        type: 'POST',
        dataType: 'JSON',
        data: datos,
    })
    .done(function(data) {
        console.log('esto es el id del formulario = '+data);
         form_id = data
         $('#formulario').css('display','none')
         $('#app').css('display','block')
         inserchat_formulario(nombre, modelo, version, motor, transmision, descripcion,info)
    })
    .fail(function() {
        console.log("error");
    })
     
});


function inserchat_formulario(nombre, modelo, version, motor, transmision, descripcion,info){
        
        //console.log('info')
             var msj;
             var datos;
             var msj_div;
             var idmsj;
             var f;
           
                       f = new Date();
                       idmsj =  "msj_"+f.getTime();
                       msj_div = `<div class="row message-body">
                                                <div class="col-sm-12 message-main-sender">
                                                    <div class="sender">
                                                        <div class="message-text">
                                                        
                                                            <p style="font-size: 17px;font-weight: 900;"> Nombre: `+nombre+`</p>
                                                            <p style="font-size: 17px;font-weight: 900;"> Modelo: `+modelo+`</p>
                                                            <p style="font-size: 17px;font-weight: 900;">  Motor: `+motor+`</p>
                                                            <p style="font-size: 17px;font-weight: 900;">Versión: `+version+`</p>
                                                            <p style="font-size: 17px;font-weight: 900;">Transmisión: `+transmision+`</p>
                                                            <p style="font-size: 17px;font-weight: 900;">Descripción del problema: `+descripcion+`</p>
                                                         
                                                        </div>
                                                        <span class="message-time pull-right">
                                                         `+f.getFullYear()+'-'+f.getMonth()+'-'+f.getDay()+' '+f.getHours()+':'+f.getMinutes()+':'+f.getSeconds()+ `
                                                         </span>
                                                            <i class="fa fa-check text-info" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                            </div>`;



             var mensaje;

                 mensaje=`  *NOMBRE: ${nombre}
                            *MODELO: ${modelo}
                            *MOTOR: ${motor}
                            *VERSIÓN: ${version}
                            *TRANSMISIÓN: ${transmision}
                            *DESCRIPCIÓN DEL PROBLEMA: ${descripcion}`

            //console.log(form_id);
                 var datos = new FormData();
                 datos.append('opcn','nuevomsj')
                 datos.append('user_id', user_id);
                 datos.append('msj',mensaje)
                 datos.append('form_id',form_id)
                 datos.append('idmsj',idmsj)
          
            //console.log(mensaje);
            //console.log(datos); 
             
              $('#conversation').append(msj_div);
              $('#comment').val('')
              
   $.ajax({
        url: "controllers/chatpro.php?nuevomsj",
                  data:         datos,
                  contentType:  false,
                  processData:  false,
                  type:         'POST',
                  dataType:     'JSON',
    })
      .done(function(data) {
        //console.log(data);
         
         $('#formulario').css('display','none')
         $('#app').css('display','block')
        
    })
    .fail(function() {
        console.log("error");
    })
        
}


function consultamsj() {
      
    $.ajax({
        type: "post",
        url: "controllers/chatpro.php?getMensajes",
        dataType: "json",
        data: {opcn:'getMensajes',user_id:user_id},
    }).done(function( data ) {
        let mensajes = '';
        // console.log(data[data.length - 1].form_id)
        form_id = data[data.length - 1].form_id
        //console.log(form_id)
        if(data.length > 0){ id_chat = data[data.length - 1].id_chat}
        data.forEach(function (e, i) {
            if (e.imagen != '') {
                var img = '../assets/file_chatpro/'+e.imagen
            }else{
                img = '';
            }

            mensajes += `<div class="row message-body">
                            <div class="col-sm-12 message-main-`+e.quien_chat+`">
                                <div class="`+e.quien_chat+`">
                                    <div class="message-text">
                                    <img id="photo2 img01" src="`+img+`" onclick="onClick(this)" class="w3-hover-opacity " style="width:100%"">
                                        `+e.mensaje+`
                                    </div>
                                    <span class="message-time pull-right">
                                        `+e.creacion+`
                                    </span>
                                </div>
                            </div>
                        </div>`;
        });
            $('#conversation').html(mensajes);
            var div = document.getElementById('conversation');
            div.scrollTop = '9999';
      })
      .fail(function( data ) {
          console.log('error')
      })
}

 setInterval(function(){ mensajes_nuevos(); }, 2000);

let = id_chat = 0;
function mensajes_nuevos(){
    $.ajax({
        type: "post",
        url: "controllers/chatpro.php?getMensajesNuevos",
        dataType: "json",
        data: {opcn: 'getMensajesNuevos', user_id:user_id, id_chat:id_chat},
    }).done(function( data ) {
        let mensajes = '';
        if(data.length > 0){ id_chat = data[data.length - 1].id_chat}

        data.forEach(function (e, i) {
             if (e.imagen != '') {
                var img = '../assets/file_chatpro/'+e.imagen
            }else{
                img = '';
            }
            mensajes += `<div class="row message-body">
                            <div class="col-sm-12 message-main-`+e.quien_chat+`">
                                <div class="`+e.quien_chat+`">
                                    <div class="message-text">
                                    <img id="photo2 img01" src="`+img+`" onclick="onClick(this)" class="w3-hover-opacity " style="width:100%"">
                                        `+e.mensaje+`
                                    </div>
                                    <span class="message-time pull-right">
                                        `+e.creacion+`
                                    </span>
                                </div>
                            </div>
                        </div>`;
        });
        $('#conversation').append(mensajes);
        var div = document.getElementById('conversation');
            div.scrollTop = '9999';
      })
      .fail(function( data ) {
          console.log('error')
      })
}

 setInterval(function(){ notificarMensaje(); }, 2000);

function notificarMensaje(){
    $.ajax({
        type: "post",
        url: "controllers/chatpro.php?notificarMensaje",
        dataType: "json",
        data: {opcn: 'notificarMensaje', user_id:user_id},
    }).done(function( data ) {
            //console.log(data)
            if( data.length > 0 ){ $("#update_list").css("display", "block");}else{$("#update_list").css("display", "none");}
            
            let aux = 0;
            data.forEach(function (e, i) {
                if( $("#us_"+e.id_usuario).length == 0 ){
                    aux++
                }
                $("#us_"+e.id_usuario).html(e.mensajes);
            });
            //console.log(aux)
            if( aux > 0 ){
                $("#update_list").css("display", "block");
            }else{
                $("#update_list").css("display", "none");
            }
      })
      .fail(function( data ) {
          console.log('error')
      })
}

$('body').on('click', '.sideBar-body', function () {
    $(".sideBar-body").css("background-color", "white");
    let id = $(this).data('id');
    $("#"+id).html('');
    
});


/*====================================================================
=    // btn de adjunatr archivo freddy mendoza  jue/11/02/2021       =
===========================================================*/
$('#btn_archivo').click(function(event) {
    /* Act on the event */

    $('#file-photo').click()
});

//previsualizar foto antes de subirla
var imagenglobal;
$(function() {

  $('#file-photo').change(function(e) {
      addImage(e);
     });

     function addImage(e){
      var file = e.target.files[0],
      imageType = /image.*/;

      if (!file.type.match(imageType))
       return;

      var reader = new FileReader();
      reader.onload = fileOnload;
      reader.readAsDataURL(file);
     }

     function fileOnload(e) {
      var result=e.target.result;
      $('#photo').attr("src",result).hide().fadeIn('slow');
      imagenglobal = result
      $('.previsualizar_img').css('display','block');
      $('#photo2').attr("src",result).hide().fadeIn('slow');
            var f = new Date();
            
            
            var msj_div = `<div class="row message-body2">
                                <div class="col-sm-12 message-main-sender">
                                    <div class="sender">
                                        <div class="message-text">
                                        <img id="photo2 img01" src="`+result+`" onclick="onClick(this)" class="w3-hover-opacity" style="width:100%"">
                                           
                                       <span class="message-time pull-right">
                                        `+f.getFullYear()+'-'+f.getMonth()+'-'+f.getDay()+' '+f.getHours()+':'+f.getMinutes()+':'+f.getSeconds()+ `
                                    </span>
                                     <i class="fa fa-check text-info" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>`;
            $('#conversation').append(msj_div);
           //alert('Escribe un mensaje para enviar la imagen')
            swal("Escribe un mensaje para enviar la imagen!", "", "success");
      
     }

});

 $('.cancelar_arch').click(function(){

      $("#file-photo").val(null);
      $("#photo").attr('src','');
      $("#img01").attr('src','');
      $(".message-body2").remove();
      $('.previsualizar_img').css('display','none');
    

 });

function onClick(element) {

  document.getElementById("img01").src = element.src;
  document.getElementById("modal01").style.display = "block";
}

