$( "#formulario" ).submit(function( event ) {
    if(valida()){
        Actualizar();
    }
    event.preventDefault();
});


function valida(){
    var valid = 0;
    $('#contrasena').css( "border-color", "#efefef" );
    $('#re_contrasena').css( "border-color", "#efefef" );
    var valid = 0;
    if($('#contrasena').val() == ""){
        $('#contrasena').css( "border-color", "#b94a48" );
        valid = 1;
    }else if($('#re_contrasena').val() != $('#contrasena').val()){
        $('#re_contrasena').css( "border-color", "#b94a48" );
        valid = 1;
    }
    if(valid == 0){
        if(confirm('¿Esta seguro de almacenar esta información?')){
            return true;
        }else{
            notyfy({
                text: 'ha cancelado la operación',
                type: 'information' // alert|error|success|information|warning|primary|confirm
            });
            return false;
        }
    }else{
        notyfy({
            text: 'Por favor verifíque la información que esta pendiente',
            type: 'warning' // alert|error|success|information|warning|primary|confirm
        });
    }
}

function Actualizar(){
    $.ajax({ url: 'controllers/usuarios.php',
        data: $('#formulario').serialize(),
        type: 'post',
        dataType: "json",
        success: function(data) {
            var res0 = data.resultado;
            if(res0 == "SI"){
                notyfy({
                    text: 'Su contraseña se ha cambiado satisfactoriamente',
                    type: 'success' // alert|error|success|information|warning|primary|confirm
                });
            }else{
                notyfy({
                    text: 'No se ha logrado actualizar la información, por favor confirme su conexión y realicela nuevamente',
                    type: 'error' // alert|error|success|information|warning|primary|confirm
                });
            }
        }
    });
}
//para el password de cambiar contraseña ver lo q se escribe
const showHidePass = document.getElementById('showHidePassword');
const userPassword = document.getElementById('contrasena');

showHidePass.addEventListener('click', function(e) {
    let showHideAttr = userPassword.getAttribute('type');

    if (showHideAttr === 'password') {
        showHideAttr = 'text';
    } else {
        showHideAttr = 'password';
    }
    userPassword.setAttribute('type', showHideAttr);
    this.classList.toggle('fa-eye-slash');
});

//para confirmar el password  de cambiar contraseña ver lo q se escribe
const verpass = document.getElementById('toggleReContrasena');
const passUser = document.getElementById('re_contrasena');

verpass.addEventListener('click', function(e) {
let showHideAttr = passUser.getAttribute('type');

if (showHideAttr === 'password') {
    showHideAttr = 'text';
} else {
    showHideAttr = 'password';
}
passUser.setAttribute('type', showHideAttr);
this.classList.toggle('fa-eye-slash');
});
