<?php
include('../config/config.php');
@session_start();
// if( isset($_SESSION['id_evaluacion']) && $_SESSION['id_evaluacion'] > 0 && isset($_SESSION['NameUsuario']) ){
// 	header("location: evaluar.php");
// }else if( isset($_SESSION['_EvalCour_ResultId']) && $_SESSION['_EvalCour_ResultId'] > 0 && isset($_SESSION['NameUsuario']) ){
// 	header("location: evaluar.php");
// }else if( isset($_SESSION['_EncSat_ResultId']) && $_SESSION['_EncSat_ResultId'] > 0 && isset($_SESSION['NameUsuario']) ){
// 	echo ('si'); die();
// 	header("location: encuestar.php");
// }else if( isset($_SESSION['_EnCarg_ReviewId']) && $_SESSION['_EnCarg_ReviewId'] > 0 && isset($_SESSION['NameUsuario']) ){
// 	header("location: encuestar_Cargo.php");
// }else if( isset($_SESSION['evl_obligatoria']) && $_SESSION['evl_obligatoria'] > 0 && isset($_SESSION['NameUsuario']) ){
// 	header("location: encuesta_gerentes.php");
// }else
if (isset($_SESSION['NameUsuario'])) {
  if (isset($_SESSION['url_solicitada']) and !strpos($_SESSION['url_solicitada'], 'login')) {
    header("location: " . $_SESSION['url_solicitada']);
  } else {
    header("location: ../admin/");
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('src/tittle.php'); ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--===============================================================================================-->
  <link rel="icon" type="image/png" href="../template/login/images/faviconAutotrain.png" />
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/bootstrap/css/bootstrap.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/animate/animate.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/css-hamburgers/hamburgers.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/animsition/css/animsition.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/select2/select2.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/daterangepicker/daterangepicker.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/css/util.css">
  <link rel="stylesheet" type="text/css" href="../template/login/css/main.css">
  <!--===============================================================================================-->
</head>
<style type="text/css">
/* Estilo para el contenedor de carga */
#contenedor {
    position: fixed; 
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Fondo semitransparente */
    display: grid;
    place-items: center; /* Centra todos los elementos en el contenedor */
    color: #FFF;
    z-index: 9999; /* Asegura que quede encima de otros elementos */
    text-align: center;
}

/* Estilo de texto "Cargando..." */
.cargando {
    margin-top: 4%;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

/* Estilo para la rueda de carga */
.rueda {
   margin-top: 15%;
    border: 10px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-left-color: transparent;
    width: 80px;
    height: 80px;
    animation: giro 1s linear infinite;
}

@keyframes giro {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

/* precarga del boton ingresar y validar */
.loader-btn {
  border: 3px solid #fff;
  border-top: 3px solid transparent;
  border-radius: 50%;
  width: 18px;
  height: 18px;
  animation: girar 0.8s linear infinite;
  display: inline-block;
  vertical-align: middle;
}

@keyframes girar {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* alerta de envio otp al correo  */
.otp-msg {
  margin-top: 10px;
  font-size: 13px;
  color: #383d41;
  background: #e2e3e5;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #d6d8db;
  text-align: center;
  animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-5px); }
  to { opacity: 1; transform: translateY(0); }
}


  /*responsive*/
  @media only screen and (min-device-width : 768px) and (max-device-width : 1024px) {
    .wrap-login100 {
      margin-left: 0px;
    }
  }

  @media only screen and (min-device-width : 375px) and (max-device-width : 667px) {
    .wrap-login100 {
      margin-left: 0px;
    }
  }

  @media only screen and (min-device-width : 414px) and (max-device-width : 736px) {
    .wrap-login100 {
      margin-left: 0px;
    }
  }

  @media only screen and (min-device-width : 320px) and (max-device-width : 568px) {
    .wrap-login100 {
      margin-left: 0px;
    }
  }

  select:focus,
  input:focus {
    outline: none;
  }

  select option {
    color: black !important;
  }

  select option:hover {
    background: red !important;
  }

  /*the container must be positioned relative:*/
  .custom-select {
    position: relative;
    font-family: Arial;
    background: transparent;
  }

  .custom-select select {
    display: none;
    /*hide original SELECT element:*/
  }

  .select-selected {
    background-color: #6B0E1E;
  }

  /*style the arrow inside the select element:*/
  .select-selected:after {
    position: absolute;
    content: "";
    top: 14px;
    right: 10px;
    width: 0;
    height: 0;
    border: 6px solid transparent;
    border-color: #fff transparent transparent transparent;
  }

  /*point the arrow upwards when the select box is open (active):*/
  .select-selected.select-arrow-active:after {
    border-color: transparent transparent #fff transparent;
    top: 7px;
  }

  /*style the items (options), including the selected item:*/
  .select-items div,
  .select-selected {
    color: #ffffff;
    padding: 8px 16px;
    border: 1px solid transparent;
    border-color: transparent transparent rgba(0, 0, 0, 0.1) transparent;
    cursor: pointer;
    user-select: none;
    background: transparent;
  }

  /*style items (options):*/
  .select-items {
    position: absolute;
    background-color: #6B0E1E;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 99;
  }

  /*hide the items when the select box is closed:*/
  .select-hide {
    display: none;
  }

  .select-items div:hover,
  .same-as-selected {
    background-color: rgba(0, 0, 0, 0.1);
  }

  .contacto {
    color: white;
  }

  body {
    background: #1F2838;
  }
  p a{
    color: #FFF;
  }
</style>

<body>

  <?php
  // Mensajes tras verificación de email
  $emailVerificado = $_GET['email_verificado'] ?? '';
  $errorVerif      = $_GET['error'] ?? '';
  if ($emailVerificado === '1' || !empty($errorVerif)):
  ?>
  <script>
    document.addEventListener('DOMContentLoaded', function(){
      <?php if ($emailVerificado === '1'): ?>
      Swal.fire({
        icon: 'success',
        title: '¡Cuenta verificada!',
        text: 'Tu correo fue verificado correctamente. Ya puedes iniciar sesión.',
        confirmButtonText: 'Ingresar',
        confirmButtonColor: '#ac0423'
      });
      <?php elseif ($errorVerif === 'token_expirado'): ?>
      Swal.fire({
        icon: 'error',
        title: 'Enlace expirado',
        html: 'El enlace de verificación ha expirado (vigencia 15 días).<br>Intenta iniciar sesión para recibir un nuevo correo.',
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#A9A9A9'
      });
      <?php elseif ($errorVerif === 'token_invalido'): ?>
      Swal.fire({
        icon: 'error',
        title: 'Enlace inválido',
        text: 'El enlace de verificación no es válido. Contacta con soporte.',
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#A9A9A9'
      });
      <?php endif; ?>
    });
  </script>
  <?php endif; ?>

  <div class="limiter">
    <!-- precarga -->
    <div id="contenedor" style="display:none;">
    <div class="rueda"></div>
    <div class="cargando">Cargando...</div>
</div>

    <div class="container-login100" style="background-image: url('../template/login/images/bg-01.jpg');">
      <div class="wrap-login100 p-b-100">
        <span class="login100-form-title p-b-41">
          <img src="../template/login/images/Logo.png" style="width: 90%;border-radius: 15px;">
        </span>
        <form action="controllers/usuarios.php" method="post" name="login" id="login" class="login100-form validate-form p-b-33 p-t-5">

          <div class="wrap-input100 validate-input" data-validate="Enter username">
            <input class="input100" type="text" name="username" id="username" placeholder="Identificación" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe82a;"></span>
          </div>
          <input type="hidden" name="zoneid" id="zoneid">
          <br>
          <div class="wrap-input100 validate-input" data-validate="Enter password">
            <input class="input100" type="password" name="password" id="password" placeholder="Contraseña" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe80f;"></span>
          </div>
          <br>
          <div class="wrap-input100 validate-input" data-validate="Enter OTP" id="otp_container" style="display:none;">
              <input class="input100" type="text" name="otp" id="otp" placeholder="Ingrese OTP" autocomplete="off">
              <span class="focus-input100" data-placeholder="&#xe822;"></span>
          </div>
          <div id="otp_msg" style="display:none;" class="otp-msg">
            📩 Hemos enviado un código a tu correo. Revisa tu bandeja y escríbelo aquí.
          </div>
          <input type="hidden" name="opcn" id="opcn" value="login">
          <input type="hidden" name="step" id="step" value="login">
          <!-- <div class="wrap-input100 validate-input" data-validate="Enter password">
						<select class="input100" style="background-color: transparent; border: 0px solid;">
							<option value="">Pais</option>
							<option value="colombia">Chile</option>
							<option value="colombia">Colombia</option>
							<option value="colombia">Paraguay</option>
							<option value="colombia">Uruguay</option>
							<option value="colombia">Peru</option>
							<option value="colombia">Bolivia</option>
						</select>
					</div> -->
          <div class="container-login100-form-btn m-t-32">
              <button id="btnLogin" class="login100-form-btn">
                Ingresar
              </button>
          </div>
          <br>
          <!-- <div style="text-align-last: center;"><a id="btn-registrarme" style="color: white;" href="">Registrarme</a></div> -->
          <div style="padding-top: 20px">
            <!-- <p class="contacto">Contáctenos:<a href="https://autotrain.com.co/index.php/contactenos/" target="_blank"> Click Aquí</a></p> -->
            <p class="contacto">Email: <a href="mailto:contactenos@autotrain.com">contactenos@autotrain.com</a></p>
            <p class="contacto">Celular: <a href="#">+57 313 3812821</a></p>
            <p class="contacto">Website: <a href="https://autotrain.com">autotrain.com</a></p>
          </div>
        </form>

        <form style="display: none;" method="post" name="frm-registrarme" id="frm-registrarme" class="login100-form validate-form p-b-33 p-t-5">

          <div class="wrap-input100">
            <input class="input100" type="text" name="identification" id="identification" placeholder="Identificación" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe822;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="text" name="first_name" id="first_name" placeholder="Nombres" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe82a;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="text" name="last_name" id="last_name" placeholder="Apellidos" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe82a;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="email" name="email" id="email" placeholder="Correo" autocomplete="off" required>
            <span class="focus-input100" data-placeholder="&#xe818;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="text" name="mobile_phone" id="mobile_phone" placeholder="Teléfono" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe830;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="date" name="date_birthday" id="date_birthday" placeholder="Fecha de nacimiento" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe844;"></span>
          </div>
          <div class="wrap-input100 custom-select">
            <select name="gender" id="gender" class="input100 required" style="background-color: transparent; border: 0px solid;">
              <option value="">Genero</option>
              <option value="1">Masculino</option>
              <option value="2">Femenino</option>
            </select>
          </div>
          <div class="wrap-input100 custom-select">
            <select name="pais" id="pais" class="input100 required" style="background-color: transparent; border: 0px solid;" required>
              <option value="">País</option>
              <option value="14">Argentina</option>
              <option value="9">Bolivia</option>
              <option value="1">Colombia</option>
              <option value="7">Chile</option>
              <option value="2">Ecuador</option>
              <option value="10">Paraguay</option>
              <option value="8">Perú</option>
              <option value="11">Uruguay</option>
            </select>
          </div>
          <br>
          <div class="form-check">
            <input style="margin-left: 0px;" type="checkbox" class="form-check-input" id="treatment_policy" name="treatment_policy" require>
            <label style="color: white;" class="form-check-label" for="exampleCheck1">Aceptar <a style="color: #bd272c; text-decoration:underline;" href="politica_datos.html" target="_blank">Política de tratamiento</a> de datos</label>
          </div>
          <input type="hidden" name="opcn" value="registrarme">
          <div class="container-login100-form-btn m-t-32">
            <button id="registrarme" class="login100-form-btn">
              Registrarme
            </button>
          </div>
          <br>
          <div style="text-align-last: center;"><a id="btn-ingresar" style="color: white;" href="">Ingresar</a></div>
        </form>
      </div>
    </div>
  </div>

  <!-- <div id="float-whatsapp" style="position:fixed;bottom:400px;right:20px;z-index: 999999;"> <a href="https://wa.me/573133812821?text=Hola%21+Estoy+en+el+lms+AutoTrain+y+necesito+ayuda.+Muchas+Gracias" target="_blank"> <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"  viewBox="0 0 48 48" width="50" height="50">
		<path fill="#fff" d="M4.868,43.303l2.694-9.835C5.9,30.59,5.026,27.324,5.027,23.979C5.032,13.514,13.548,5,24.014,5c5.079,0.002,9.845,1.979,13.43,5.566c3.584,3.588,5.558,8.356,5.556,13.428c-0.004,10.465-8.522,18.98-18.986,18.98c-0.001,0,0,0,0,0h-0.008c-3.177-0.001-6.3-0.798-9.073-2.311L4.868,43.303z"></path><path fill="#fff" d="M4.868,43.803c-0.132,0-0.26-0.052-0.355-0.148c-0.125-0.127-0.174-0.312-0.127-0.483l2.639-9.636c-1.636-2.906-2.499-6.206-2.497-9.556C4.532,13.238,13.273,4.5,24.014,4.5c5.21,0.002,10.105,2.031,13.784,5.713c3.679,3.683,5.704,8.577,5.702,13.781c-0.004,10.741-8.746,19.48-19.486,19.48c-3.189-0.001-6.344-0.788-9.144-2.277l-9.875,2.589C4.953,43.798,4.911,43.803,4.868,43.803z"></path><path fill="#cfd8dc" d="M24.014,5c5.079,0.002,9.845,1.979,13.43,5.566c3.584,3.588,5.558,8.356,5.556,13.428c-0.004,10.465-8.522,18.98-18.986,18.98h-0.008c-3.177-0.001-6.3-0.798-9.073-2.311L4.868,43.303l2.694-9.835C5.9,30.59,5.026,27.324,5.027,23.979C5.032,13.514,13.548,5,24.014,5 M24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974 M24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974 M24.014,4C24.014,4,24.014,4,24.014,4C12.998,4,4.032,12.962,4.027,23.979c-0.001,3.367,0.849,6.685,2.461,9.622l-2.585,9.439c-0.094,0.345,0.002,0.713,0.254,0.967c0.19,0.192,0.447,0.297,0.711,0.297c0.085,0,0.17-0.011,0.254-0.033l9.687-2.54c2.828,1.468,5.998,2.243,9.197,2.244c11.024,0,19.99-8.963,19.995-19.98c0.002-5.339-2.075-10.359-5.848-14.135C34.378,6.083,29.357,4.002,24.014,4L24.014,4z"></path><path fill="#40c351" d="M35.176,12.832c-2.98-2.982-6.941-4.625-11.157-4.626c-8.704,0-15.783,7.076-15.787,15.774c-0.001,2.981,0.833,5.883,2.413,8.396l0.376,0.597l-1.595,5.821l5.973-1.566l0.577,0.342c2.422,1.438,5.2,2.198,8.032,2.199h0.006c8.698,0,15.777-7.077,15.78-15.776C39.795,19.778,38.156,15.814,35.176,12.832z"></path><path fill="#fff" fill-rule="evenodd" d="M19.268,16.045c-0.355-0.79-0.729-0.806-1.068-0.82c-0.277-0.012-0.593-0.011-0.909-0.011c-0.316,0-0.83,0.119-1.265,0.594c-0.435,0.475-1.661,1.622-1.661,3.956c0,2.334,1.7,4.59,1.937,4.906c0.237,0.316,3.282,5.259,8.104,7.161c4.007,1.58,4.823,1.266,5.693,1.187c0.87-0.079,2.807-1.147,3.202-2.255c0.395-1.108,0.395-2.057,0.277-2.255c-0.119-0.198-0.435-0.316-0.909-0.554s-2.807-1.385-3.242-1.543c-0.435-0.158-0.751-0.237-1.068,0.238c-0.316,0.474-1.225,1.543-1.502,1.859c-0.277,0.317-0.554,0.357-1.028,0.119c-0.474-0.238-2.002-0.738-3.815-2.354c-1.41-1.257-2.362-2.81-2.639-3.285c-0.277-0.474-0.03-0.731,0.208-0.968c0.213-0.213,0.474-0.554,0.712-0.831c0.237-0.277,0.316-0.475,0.474-0.791c0.158-0.317,0.079-0.594-0.04-0.831C20.612,19.329,19.69,16.983,19.268,16.045z" clip-rule="evenodd"></path>
		</svg></a>
		<p>Soporte</p>
	</div>
	<div id="float-whatsapp2" style="position:fixed;bottom:315px;right:17px;z-index: 999999;"> <a href="https://wa.me/573176864137?text=Hola%21+Estoy+en+el+lms+AutoTrain+y+necesito+ayuda.+Muchas+Gracias" target="_blank"> <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 55 48" width="50" height="50">
    <path d="M 23.996094 2.0039062 C 11.852094 2.0039062 1.9941406 11.859906 1.9941406 24.003906 C 1.9941406 28.103906 3.1172656 31.941516 5.0722656 35.228516 L 1.9941406 46.003906 L 13.232422 43.193359 C 16.415422 44.982359 20.087094 46.003906 23.996094 46.003906 C 36.140094 46.003906 45.996094 36.147906 45.996094 24.003906 C 45.996094 11.859906 36.140094 2.0039062 23.996094 2.0039062 z M 23.996094 3.0039062 C 35.586094 3.0039062 44.998047 12.412906 44.998047 24.003906 C 44.998047 35.595906 35.586094 45.002906 23.996094 45.003906 C 20.263094 45.003906 16.761609 44.031219 13.724609 42.324219 C 13.501609 42.198219 13.239187 42.161609 12.992188 42.224609 L 3.4316406 44.613281 L 6.0351562 35.503906 C 6.1091562 35.239906 6.0726406 34.95575 5.9316406 34.71875 C 4.0666406 31.58275 2.9960938 27.919906 2.9960938 24.003906 C 2.9960937 12.412906 12.404094 3.0039062 23.996094 3.0039062 z M 23.996094 6.0039062 C 14.060094 6.0039062 5.9941406 14.070906 5.9941406 24.003906 C 5.9941406 27.364906 6.9127656 30.498594 8.5097656 33.183594 L 9.3925781 34.667969 L 7.7421875 40.443359 L 13.806641 38.927734 L 15.193359 39.707031 C 17.793359 41.169031 20.791094 42.003906 23.996094 42.003906 C 33.930094 42.003906 41.996094 33.938906 41.996094 24.003906 C 41.996094 14.070906 33.931094 6.0039062 23.996094 6.0039062 z M 16.332031 13.003906 L 17.369141 13.015625 C 17.755141 13.031625 18.182938 13.052484 18.585938 14.021484 C 19.070938 15.179484 20.122812 18.063469 20.257812 18.355469 C 20.391813 18.647469 20.483734 18.990906 20.302734 19.378906 C 20.122734 19.766906 20.032719 20.010562 19.761719 20.351562 C 19.491719 20.692563 19.194266 21.113047 18.947266 21.373047 C 18.675266 21.662047 18.394938 21.977453 18.710938 22.564453 C 19.026938 23.147453 20.113656 25.059516 21.722656 26.603516 C 23.790656 28.593516 25.534219 29.211906 26.074219 29.503906 C 26.616219 29.793906 26.932047 29.746469 27.248047 29.355469 C 27.564047 28.964469 28.599937 27.652359 28.960938 27.068359 C 29.320937 26.484359 29.682688 26.580391 30.179688 26.775391 C 30.677688 26.969391 33.337906 28.383781 33.878906 28.675781 C 34.420906 28.965781 34.780969 29.110469 34.917969 29.355469 C 35.050969 29.599469 35.050562 30.768812 34.601562 32.132812 C 34.147562 33.493813 31.942266 34.808297 30.947266 34.904297 C 29.954266 35.003297 29.025172 35.389266 24.451172 33.447266 C 18.949172 31.104266 15.476078 25.025719 15.205078 24.636719 C 14.935078 24.246719 12.994141 21.469656 12.994141 18.597656 C 12.994141 15.727656 14.392672 14.317422 14.888672 13.732422 C 15.385672 13.147422 15.971031 13.003906 16.332031 13.003906 z"></path>
    </svg> </a>
		<p>Ventas</p>
	</div>
	<div id="float-youtube" style="position:fixed;bottom:230px;right:20px;z-index: 999999;"> <a href="https://www.youtube.com/channel/UCcpQVz60AQe6pR58uFRdcRw/videos" target="_blank"> <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 48 48" width="50" height="50">
    <path fill="#FF3D00" d="M43.2,33.9c-0.4,2.1-2.1,3.7-4.2,4c-3.3,0.5-8.8,1.1-15,1.1c-6.1,0-11.6-0.6-15-1.1c-2.1-0.3-3.8-1.9-4.2-4C4.4,31.6,4,28.2,4,24c0-4.2,0.4-7.6,0.8-9.9c0.4-2.1,2.1-3.7,4.2-4C12.3,9.6,17.8,9,24,9c6.2,0,11.6,0.6,15,1.1c2.1,0.3,3.8,1.9,4.2,4c0.4,2.3,0.9,5.7,0.9,9.9C44,28.2,43.6,31.6,43.2,33.9z"></path><path fill="#FFF" d="M20 31L20 17 32 24z"></path>
    </svg> </a>
    <p>Youtube</p>
  </div>
	<div id="float-facebook" style="position:fixed;bottom:145px;right:15px;z-index: 999999;"> <a href="https://www.facebook.com/autotraincolombia/" target="_blank"> <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 48 48" width="50" height="50">
    <linearGradient id="Ld6sqrtcxMyckEl6xeDdMa_uLWV5A9vXIPu_gr1" x1="9.993" x2="40.615" y1="9.993" y2="40.615" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#2aa4f4"></stop><stop offset="1" stop-color="#007ad9"></stop></linearGradient><path fill="url(#Ld6sqrtcxMyckEl6xeDdMa_uLWV5A9vXIPu_gr1)" d="M24,4C12.954,4,4,12.954,4,24s8.954,20,20,20s20-8.954,20-20S35.046,4,24,4z"></path><path fill="#fff" d="M26.707,29.301h5.176l0.813-5.258h-5.989v-2.874c0-2.184,0.714-4.121,2.757-4.121h3.283V12.46 c-0.577-0.078-1.797-0.248-4.102-0.248c-4.814,0-7.636,2.542-7.636,8.334v3.498H16.06v5.258h4.948v14.452 C21.988,43.9,22.981,44,24,44c0.921,0,1.82-0.084,2.707-0.204V29.301z"></path>
    </svg> </a>
		<p>Facebook</p>
	</div>
	<div id="float-instagram" style="position:fixed;bottom:60px;right:17px;z-index: 999999;"> <a href="https://www.instagram.com/autotraincolombia/" target="_blank"> <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-5 0 48 48" width="50" height="50">
    <radialGradient id="yOrnnhliCrdS2gy~4tD8ma_Xy10Jcu1L2Su_gr1" cx="19.38" cy="42.035" r="44.899" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#fd5"></stop><stop offset=".328" stop-color="#ff543f"></stop><stop offset=".348" stop-color="#fc5245"></stop><stop offset=".504" stop-color="#e64771"></stop><stop offset=".643" stop-color="#d53e91"></stop><stop offset=".761" stop-color="#cc39a4"></stop><stop offset=".841" stop-color="#c837ab"></stop></radialGradient><path fill="url(#yOrnnhliCrdS2gy~4tD8ma_Xy10Jcu1L2Su_gr1)" d="M34.017,41.99l-20,0.019c-4.4,0.004-8.003-3.592-8.008-7.992l-0.019-20	c-0.004-4.4,3.592-8.003,7.992-8.008l20-0.019c4.4-0.004,8.003,3.592,8.008,7.992l0.019,20	C42.014,38.383,38.417,41.986,34.017,41.99z"></path><radialGradient id="yOrnnhliCrdS2gy~4tD8mb_Xy10Jcu1L2Su_gr2" cx="11.786" cy="5.54" r="29.813" gradientTransform="matrix(1 0 0 .6663 0 1.849)" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#4168c9"></stop><stop offset=".999" stop-color="#4168c9" stop-opacity="0"></stop></radialGradient><path fill="url(#yOrnnhliCrdS2gy~4tD8mb_Xy10Jcu1L2Su_gr2)" d="M34.017,41.99l-20,0.019c-4.4,0.004-8.003-3.592-8.008-7.992l-0.019-20	c-0.004-4.4,3.592-8.003,7.992-8.008l20-0.019c4.4-0.004,8.003,3.592,8.008,7.992l0.019,20	C42.014,38.383,38.417,41.986,34.017,41.99z"></path><path fill="#fff" d="M24,31c-3.859,0-7-3.14-7-7s3.141-7,7-7s7,3.14,7,7S27.859,31,24,31z M24,19c-2.757,0-5,2.243-5,5	s2.243,5,5,5s5-2.243,5-5S26.757,19,24,19z"></path><circle cx="31.5" cy="16.5" r="1.5" fill="#fff"></circle><path fill="#fff" d="M30,37H18c-3.859,0-7-3.14-7-7V18c0-3.86,3.141-7,7-7h12c3.859,0,7,3.14,7,7v12	C37,33.86,33.859,37,30,37z M18,13c-2.757,0-5,2.243-5,5v12c0,2.757,2.243,5,5,5h12c2.757,0,5-2.243,5-5V18c0-2.757-2.243-5-5-5H18z"></path>
    </svg> </a>
		<p>Instagram</p>
	</div> -->


  <div id="dropDownSelect1"></div>

  <!--===============================================================================================-->
  <script src="../template/login/vendor/jquery/jquery-3.2.1.min.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/animsition/js/animsition.min.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/bootstrap/js/popper.js"></script>
  <script src="../template/login/vendor/bootstrap/js/bootstrap.min.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/select2/select2.min.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/daterangepicker/moment.min.js"></script>
  <script src="../template/login/vendor/daterangepicker/daterangepicker.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/countdowntime/countdowntime.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/js/main.js"></script>
  <script src="../template/login/js/new_login.js?v<?php echo md5(time()); ?>"></script>
  <script>
    var x, i, j, selElmnt, a, b, c;
    /*look for any elements with the class "custom-select":*/
    x = document.getElementsByClassName("custom-select");
    for (i = 0; i < x.length; i++) {
      selElmnt = x[i].getElementsByTagName("select")[0];
      /*for each element, create a new DIV that will act as the selected item:*/
      a = document.createElement("DIV");
      a.setAttribute("class", "select-selected");
      a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
      x[i].appendChild(a);
      /*for each element, create a new DIV that will contain the option list:*/
      b = document.createElement("DIV");
      b.setAttribute("class", "select-items select-hide");
      for (j = 1; j < selElmnt.length; j++) {
        /*for each option in the original select element,------------
        create a new DIV that will act as an option item:*/
        c = document.createElement("DIV");
        c.innerHTML = selElmnt.options[j].innerHTML;
        c.addEventListener("click", function(e) {
          /*when an item is clicked, update the original select box,
          and the selected item:*/
          var y, i, k, s, h;
          s = this.parentNode.parentNode.getElementsByTagName("select")[0];
          h = this.parentNode.previousSibling;
          for (i = 0; i < s.length; i++) {
            if (s.options[i].innerHTML == this.innerHTML) {
              s.selectedIndex = i;
              h.innerHTML = this.innerHTML;
              y = this.parentNode.getElementsByClassName("same-as-selected");
              for (k = 0; k < y.length; k++) {
                y[k].removeAttribute("class");
              }
              this.setAttribute("class", "same-as-selected");
              break;
            }
          }
          h.click();
        });
        b.appendChild(c);
      }
      x[i].appendChild(b);
      a.addEventListener("click", function(e) {
        /*when the select box is clicked, close any other select boxes,
        and open/close the current select box:*/
        e.stopPropagation();
        closeAllSelect(this);
        this.nextSibling.classList.toggle("select-hide");
        this.classList.toggle("select-arrow-active");
      });
    }
     document.getElementById("zoneid").value = Intl.DateTimeFormat().resolvedOptions().timeZone;
    function closeAllSelect(elmnt) {
      /*a function that will close all select boxes in the document,
      except the current select box:*/
      var x, y, i, arrNo = [];
      x = document.getElementsByClassName("select-items");
      y = document.getElementsByClassName("select-selected");
      for (i = 0; i < y.length; i++) {
        if (elmnt == y[i]) {
          arrNo.push(i)
        } else {
          y[i].classList.remove("select-arrow-active");
        }
      }
      for (i = 0; i < x.length; i++) {
        if (arrNo.indexOf(i)) {
          x[i].classList.add("select-hide");
        }
      }
    }
    /*if the user clicks anywhere outside the select box,----------
    then close all select boxes:*/
    document.addEventListener("click", closeAllSelect);

    // if (screen.width < 1520) {
    //   alert('si es menor');
    // }

    
    $(document).ready(function(){

      let pasoOTP = false;

      // 🔥 Control del mensaje OTP
      let otpTimer;

      // Ocultar cuando el usuario escribe o hace focus
      $('#otp').on('input focus', function() {
          $('#otp_msg').fadeOut();
          clearTimeout(otpTimer);
      });

      $('#login').submit(function(e){
          e.preventDefault();
          let formData = $(this).serialize();

          // 🔥 ACTIVAR LOADING
          $('#btnLogin').prop('disabled', true);
          let textoOriginal = $('#btnLogin').text();
          $('#btnLogin').html('<span class="loader-btn"></span> Procesando...');

          if(!pasoOTP){
              // 🔥 Login inicial
              $.post('controllers/usuarios.php', formData, function(res){
                  console.log("RESPUESTA:", res);

                  // 🔥 DESACTIVAR LOADING
                  $('#btnLogin').prop('disabled', false);
                  $('#btnLogin').text(textoOriginal);

                  if(res.includes('OTP_ENVIADO')){
                      $('#otp_container').show();
                      // 🔥 Mostrar mensaje
                      $('#otp_msg').stop(true, true).fadeIn();

                      // 🔥 Ocultar automáticamente en 5 segundos
                      otpTimer = setTimeout(() => {
                          $('#otp_msg').fadeOut();
                      }, 5000);
                      $('#btnLogin').text('Validar OTP');

                      pasoOTP = true;

                      // Cambiar opcn y step para validar OTP
                      $('#opcn').val('validar_otp');
                      $('#step').val('otp');
                  } else if(res.includes('EMAIL_NO_VERIFICADO')){
                      Swal.fire({
                          icon: 'warning',
                          title: 'Verificar cuenta',
                          html: 'Tu cuenta de correo aún no ha sido verificada.<br><br>Te enviamos un enlace de verificación a tu email. Por favor revisa tu bandeja de entrada o la carpeta de spam.<br><br>',
                          confirmButtonText: 'Entendido',
                          confirmButtonColor: '#ac0423'
                      }).then(() => {
                          location.reload();
                      });
                  } else {
                      Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: res,
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#A9A9A9'
                      }).then(() => {
                        location.reload(); // 🔥 ahora sí después del click
                      });
                  }
              });
          } else {
              // 🔥 Validar OTP
              $.post('controllers/usuarios.php', $(this).serialize(), function(res){
                  console.log("RESPUESTA VALIDACIÓN OTP:", res);

                  // 🔥 DESACTIVAR LOADING
                  $('#btnLogin').prop('disabled', false);
                  $('#btnLogin').text(textoOriginal);

                  if(res === 'OTP_VALIDO' || res === 'FORZAR_CAMBIO'){
                      const pathParts = window.location.pathname.split('/');
                      const projectRoot = pathParts[1]; // Por ejemplo, 'autotrain_lms' en local, '' en producción
                      //const adminPath = projectRoot ? `/${projectRoot}/admin/` : '/admin/';
                      const adminPath = (projectRoot && projectRoot !== 'admin') 
                      ? `/${projectRoot}/admin/` 
                      : '/admin/';
                      window.location.href = window.location.origin + adminPath;
                  } else {
                      Swal.fire({
                        icon: 'warning',
                        title: 'Código incorrecto',
                        text: 'El OTP es inválido o ha expirado. Intenta nuevamente.',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#A9A9A9'
                      }).then(() => {
                        $('#otp').val('').focus(); // 🔥 limpia solo el OTP y enfoca
                      });
                  }
              });
          }

      });

    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
<footer style="background-color: #1F2838;">
  <img src="../template/login/images/chile.png" style="width: 20px; margin: 3px;">
  <img src="../template/login/images/colombia.png" style="width: 20px; margin: 3px;">
  <img src="../template/login/images/paraguay.png" style="width: 20px; margin: 3px;">
  <img src="../template/login/images/uruguay.png" style="width: 20px; margin: 3px;">
  <img src="../template/login/images/peru.png" style="width: 20px; margin: 3px;">
  <img src="../template/login/images/bolivia.png" style="width: 20px; margin: 3px;">
  <!-- <a href="https://jaguar.autotrainacademy.com/admin/login" target="_blank"> <img src="https://www.jaguar.autotrainacademy.com/template/login/images/jaguar_landrover.png" style="width: 150px; margin: 3px;"></a>
  <a href="https://isuzu.autotrainacademy.com/admin/login" target="_blank"> <img src="https://www.isuzu.autotrainacademy.com/template/login/images/Logo.png" style="width: 70px; margin: 10px;"></a> -->
  <!-- <a href="https://autocat.autotrainacademy.com/admin/ingreso.php" target="_blank"> <img src="https://autotrainacademy.com/assets/images/logoCAT500.png" style="width: 60px; margin: 3px;"></a> -->
  <!-- <a href="https://autotrainacademy.com/CATPro/admin/view/login.php" target="_blank"> <img src="https://autotrainacademy.com/CATPro/admin/view/jpg/LogoCAT-01.png" style="width: 60px; margin: 10px;"></a>
   <a href="https://catalogo.acdelco.com.co/catalogoweb/cuenta" target="_blank"> <img src="https://acdelco.com.co/wp-content/uploads/2017/09/logo.png" style="width: 90px; margin: 10px;"></a> -->

  <!--<a href="https://www.skf.autotrainacademy.com/admin/login" target="_blank"><img src="https://www.skf.autotrainacademy.com/template/login/images/Logo-07.png" style="width: 60px; margin: 10px;"></a>-->

  <!-- <a href="https://factorygarage.co/" target="_blank"><img src="https://factorygarage.autotrainacademy.com/Agendamientos/admin/views/images/logos/logo_black.png" style="width: 50px; margin: 10px;"></a>  -->
  
  <!-- LMS Derco -->
<!--   <a href="https://autotrainacademy.com/lms_derco/admin/login" target="_blank"><img src="https://autotrainacademy.com/lms_derco/template/login/images/logo.png" style="width: 80px; margin: 10px;"></a>
  <a href="https://gmicaintelligence.com/entrenamiento/admin/login" target="_blank"><img src="https://gmicaintelligence.com/entrenamiento/assets/images/wall/logo-mini.png" style="width: 60px; margin: 10px;"></a>
  <a href="https://lms.linkbggroup.com/" target="_blank"><img src="../assets/LogoLinkBGGroup.png" style="width: 80px; margin: 10px;"></a> -->
  <a href="https://pmw.autotrainacademy.com" target="_blank"><img src="../assets/logopwa.png" style="height: 40px; margin: 5px;"></a>
  <a href="https://repositorio.autotrain.com.co/repositorio" target="_blank"><img src="../assets/repositorio.png" style="height: 40px; margin: 5px;"></a>
  


  <!-- <a href="https://universidad.molpartes.com.co/" target="_blank"><img src="https://autotrainacademy.com/template/login/images/LogoIsuzu.png" style="width: 80px; margin: 10px;"></a> -->

  <a href="https://luduscolombia.com.co/" target="_blank"><img src="../template/login/images/logoLudus.png" style="width:30px;margin: 10px;float: right;padding-top: 15px;"></a>
  <a href="https://autotrain.com.co/" target="_blank"><img src="../template/login/images/LogoAutoTrain.png" style="width: 150px;margin: 10px;float: right;padding-top: 15px;"></a>

  <!-- entrevista consultiva -->
  <!-- <div style="text-align: center; margin-top: -24px; margin-left: 186px;"></div> -->
  
  <!-- FIN entrevista consultiva -->


</footer>

</html>