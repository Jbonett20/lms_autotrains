$('#btn-registrarme').click(function (e) { 
    e.preventDefault();
    $('#login').css('display', 'none');
    $('#frm-registrarme').fadeIn();
});

$('#btn-ingresar').click(function (e) { 
    e.preventDefault();
    $('#frm-registrarme').css('display', 'none');
    $('#login').fadeIn();
});

$('#registrarme').click(function (e) { 
    e.preventDefault();
    var data = new FormData();
      var other_data = $('#frm-registrarme').serializeArray();
      $.each(other_data,function(key,input){
      data.append(input.name,input.value);
      });
    
    if ($('#gender').val() == '') {
        alert('Por favor selecciona un genero');
        return false;
    }

    if (!$("#treatment_policy").is(':checked')) {
        alert('Por favor aceptas nuestras políticas de tratamiento de datos');	
        return; false
    } 
    
    if ($("#identification").val() == '') {
        alert('Por escribe tu nimero de identificación');	
        return false;
    } 
    if ($("#first_name").val() == '') {
        alert('Por favor escribe tus nombres');	
    } 
    if ($("#last_name").val() == '') {
        alert('Por favor escribe tus apellidos');	
        return false;
    } 
    if ($("#email").val() == '') {
        alert('Por favor escribe tu email');	
    } 
    if ($("#mobile_phone").val() == '') {
        alert('Por favor escribe tu teléfono');	
        return false;
    } 
    if ($("#date_birthday").val() == '') {
        alert('Por favor escribe tu fecha de nacimiento');
        return; false	
    } 
    // Mostrar el contenedor de carga
   $('#contenedor').css('display', 'block');
    
$.ajax({
    url: 'controllers/usuarios.php',
    type: 'POST',
    dataType: 'JSON',
    data:         data,
    cache:        false,
    contentType:  false,
    processData:  false,
    data: data,
})
.done(function(data) {
   // Mostrar el mensaje de éxito
   alert(data.msj);
        
   // Ocultar la precarga
   $('#contenedor').css('display', 'none');
   
   // Ocultar el formulario de registro y mostrar el login
   $('#frm-registrarme').css('display', 'none');
   $('#login').fadeIn();
})
.fail(function() {
    console.log("error");
})
    
    
});