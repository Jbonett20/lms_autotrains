<?php include('src/seguridad.php'); ?>
<?php
$_GET['opcn'] = 'ver';
$_GET['id'] = $_GET['course_id'];
$id_usuario = 0;
if(isset($_GET['user_id'])){
	$id_usuario = $_GET['user_id'];
	include_once('models/usuarios.php');
	$usuario_Class_CS = new Usuarios();
	$datos_Usr = $usuario_Class_CS->consultaDatosUsuario($id_usuario);
	$name_usr = $datos_Usr['first_name'].' '.$datos_Usr['last_name'];
	$identification_usr = $datos_Usr['identification'];
	unset($usuario_Class_CS);
}else{
	$name_usr = $_SESSION['NameUsuario'];
	$identification_usr = $_SESSION['identification'];
}
$minuscula       = array("á", "é", "í", "ó", "ú", "ñ" );
$mayuscula       = array("Á", "É", "Í", "Ó", "Ú", "Ñ");
$name_usr = str_replace($minuscula, $mayuscula , $name_usr);
include('controllers/cursos.php');
/*Confirma que haya pasado el curso*/

// if($confirmaResultado == 0){

// 	header("location: login.php");
// }
$tieneTID = 0;
if(isset($TrayectoriaTID)){
	$tieneTID = $TrayectoriaTID;
}
/*Confirma que haya pasado el curso*/
// 137 - CID CONSULTOR INTEGRAL DIESEL
// 31 - ASESOR TECNICO DIESEL
/*funciones
--Al español fechas.
*/
	$date = $_GET['date'];
	$mes = date('F', strtotime(str_replace('-','/', $date)));
	$ano = date('Y', strtotime(str_replace('-','/', $date)));
	$dia_m = date('D', strtotime(str_replace('-','/', $date)));
	$dia_m = str_replace('Sun', 'Domingo', $dia_m);
	$dia_m = str_replace('Mon', 'Lunes', $dia_m);
	$dia_m = str_replace('Tue', 'Martes', $dia_m);
	$dia_m = str_replace('Wed', 'Mi&Eacute;rcoles', $dia_m);
	$dia_m = str_replace('Thu', 'Jueves', $dia_m);
	$dia_m = str_replace('Fri', 'Viernes', $dia_m);
	$dia_m = str_replace('Sat', 'S&Aacute;bado', $dia_m);

	$mes = str_replace('January', 'Enero', $mes);
	$mes = str_replace('February', 'Febrero', $mes);
	$mes = str_replace('March', 'Marzo', $mes);
	$mes = str_replace('April', 'Abril', $mes);
	$mes = str_replace('May', 'Mayo', $mes);
	$mes = str_replace('June', 'Junio', $mes);
	$mes = str_replace('July', 'Julio', $mes);
	$mes = str_replace('August', 'Agosto', $mes);
	$mes = str_replace('September', 'Septiembre', $mes);
	$mes = str_replace('October', 'Octubre', $mes);
	$mes = str_replace('November', 'Noviembre', $mes);
	$mes = str_replace('December', 'Diciembre', $mes);

	$dia = date('d', strtotime(str_replace('-','/', $date)));
	$miFecha = $dia_m.' '.$dia.' de '.$mes.' de '.$ano;
/*funciones
--Al español fechas.
*/

$duration = 0;
if(isset($registroConfiguracionModulosDetail)){
	// print_r($registroConfiguracionModulosDetail);return;
	foreach ($registroConfiguracionModulosDetail as $iID => $data_modules) {
		$duration = $data_modules['duration_time']+$duration;
	}
	// print_r($registroConfiguracionDetail);return;
	if($registroConfiguracionDetail['type']=="WBT"){
		$tipo = "virtual ";
	}else{
		$tipo = "presencial ";
	}
}else{
	header("location: login.php");
}

?>
<page class="back">
	<style type="text/css">
<!--
		@font-face {
			font-family: LouisRegular;
			src: url('../assets/fonts/LouisRegular.ttf') format('truetype');
		}
		@font-face {
			font-family: LouisItalici;
			src: url('../assets/fonts/LouisItalic.ttf') format('truetype');
		}
		@font-face {
			font-family: DurantItalici;
			src: url('../assets/fonts/DurantItalic.ttf') format('truetype');
		}
		.back{
			background-color: #013C9E;
		}
		.cont_principal{
			background-image: url(../assets/images/CertificadoFondo.jpg);
			background:80% ;
			/*background-size:cover ;*/
			background-repeat: no-repeat;
			
		}
		.cont_inter{
			width: 90%;
			height: 90%;
			/*border: 10px solid #f4bc00;*/
			/*border-bottom: 1px solid rgb(101, 106, 109);
			border-top: 1px solid rgb(101, 106, 109);
			border-right: 1px solid rgb(101, 106, 109);
			border-left: 1px solid rgb(101, 106, 109);*/
		}
		table{
			border-collapse: collapse;
		}
		.imgLogo{
			width: 160px;
		}
		.imgCert{
			width: 260px;
		}
		.certificado{
			text-align: center;
			font-family: LouisRegular;
			font-size: 30px;
			color: #f4bc00;
		}
		.borde{
			border: 10px solid #f4bc00;
		}
		.gmaca{
			text-align: center;
			font-size: 15px;
			font-family: DurantItalici;
			color: rgb(101, 106, 109);
			height: 25px;
		}
		.persona{
			text-align: center;
			font-family: LouisRegular;
			font-size: 45px;
			font-weight: bold;
			color: #013C9E;
			width: 90%;
			margin-left: 5%;
			margin-right: 5%;
			border-bottom: 1px solid rgb(101, 106, 109);
		}
		.cedula{
			text-align: center;
			font-size: 30px;
			font-family: LouisRegular;
			color: rgb(101, 106, 109);
			height: 50px;
		}
		.leyenda{
			text-align: center;
			font-size: 15px;
			font-family: DurantItalici;
			color: rgb(101, 106, 109);
			width: 90%;
			margin-left: 5%;
			margin-right: 5%;
		}
		.imgVamos{
			width: 180px;
		}
		.cargo{
			text-align: center;
			font-size: 10px;
			font-family: DurantItalici;
			color: rgb(101, 106, 109);
		}
		.linea_sep{
			border-bottom: 1px solid #000000;
			width: 85%;
			margin-left: 10px;
		}
		.TextFirma{
			text-align: center;
			font-family: LouisItalici;
			vertical-align: top;
			font-size: 14px;
    	margin-top: 10px;

		}
		.imgFirma{
			width: 160px;
		}
-->
	</style>
	<div class="">
	<table width= "100%;"  >
		<tr>
			<td class="cont_principal" style="border: 2px solid #bd372f;">
				<table class="cont_inter" style="">
					<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<tr>
							<td colspan="5" style="text-transform: uppercase; font-size: 20px; height: 120px;">
									<table width="100%" style="border-collapse: collapse;">
											<tr>
													<!-- Imagen a la izquierda -->
													<td style="width: 150px; text-align: right; padding-left: 60px;">
															<?php $rutaImagen = '../assets/images/distinciones/' . $registroConfiguracionDetail['image']; ?>
															<img src="<?php echo $rutaImagen ?>" 
																	alt="Imagen del curso" 
																	style="width: 80px; height: 80px; object-fit: contain;">
													</td>

													<!-- Celda vacía como espaciador -->
													<td style="width: 130px;"></td>

													<!-- Contenido centrado -->
													<td style="text-align: center;">
															<img src="../assets/images/LogoAutoTrain.png" alt="Logo AutoTrain" style="height: 50px;"><br><br>
															Secretaría de Educación de Bogotá DC<br>
															resolución: 5603, 15 Dic 04
													</td>
											</tr>
									</table>
							</td>
					</tr>
					<tr>
						<td align="center" colspan="5" >
							<br>
							<p class="" style="text-transform: uppercase; font-size: 20px; color: #666666">certifica que:</p>
						</td>
					</tr>
					<br>
					<tr>
						<td align="center" colspan="5" style="height: 30px;" >
						</td>
					</tr>
					<tr>
						<td align="center" class="persona" colspan="5" style="color: #000000; font-size: 24px;">
							<?php echo strtoupper(strtolower($name_usr));?>
						</td>
					</tr>
					<tr>
						<td align="center" class="cedula" colspan="5" style="color: #000000; font-size: 15px;">
							<strong>C.C. <?php echo $identification_usr; ?></strong>
						</td>
					</tr>
					<br>
					<tr>
						<td align="center" class="" colspan="5" style="text-transform: uppercase; font-size: 20px; color: #666666; text-align: center;">
								HA PARTICIPADO EN EL CURSO CORRESPONDIENTE A:
								<strong>
										<h2 style="color: #bd272c;">
												"<?php echo mb_strtoupper(html_entity_decode($registroConfiguracionDetail['course'], ENT_QUOTES, 'UTF-8'), 'UTF-8'); ?>"
										</h2>
								</strong>
								<?php if($tipo == "presencial") { ?>
										CON UNA DURACIÓN DE <?php echo mb_strtoupper(html_entity_decode($duration, ENT_QUOTES, 'UTF-8'), 'UTF-8'); ?> HORAS 
								<?php } ?>
								EL DÍA <?php echo mb_strtoupper(html_entity_decode($miFecha, ENT_QUOTES, 'UTF-8'), 'UTF-8'); ?>
						</td>
					</tr>
					<?php if($tieneTID>0){?>
					<tr>
						<td width="50%" align="center" class="TextFirma">
							<img src="../assets/images/Firmas-04.png" class="imgFirma" style="display: block; margin: 0 auto; width: 150px; height: auto;"><br>
							<span class="linea_sep"></span><br>
							RIENZI RODRIGUEZ.<br>
							<span class="cargo"><br>PRESIDENTE</span>
						</td>
						
						<td width="50%" align="center" class="TextFirma">
						<br><br>
							<img src="../assets/images/Firmas-05.png" class="imgFirma" style="display: block; margin: 0 auto; width: 160px; height: auto;"><br>
							<span class="linea_sep"></span><br>
							RICARDO OSORIO.<br>
							<span class="cargo"><br>GERENTE GENERAL</span>
						</td>
					</tr>


					<br><br>
					<tr>
						<td align="center" colspan="2" class="cargo" style="vertical-align: middle; font-size: 17px; text-align: center;">
							Bogotá, Colombia <br>
							NIT: 8300132019-3
						</td>
					</tr>
					<?php }else{?>
					<tr>
						<td width="50%" align="center" class="TextFirma">
							<img src="../assets/images/Firmas-04.png" class="imgFirma" style="display: block; margin: 0 auto; width: 150px; height: auto;"><br>
							<span class="linea_sep"></span><br>
							RIENZI RODRIGUEZ.<br>
							<span class="cargo"><br>PRESIDENTE</span>
						</td>
						
						<td width="50%" align="center" class="TextFirma">
						<br><br>
							<img src="../assets/images/Firmas-05.png" class="imgFirma" style="display: block; margin: 0 auto; width: 160px; height: auto;"><br>
							<span class="linea_sep"></span><br>
							RICARDO OSORIO.<br>
							<span class="cargo"><br>GERENTE GENERAL</span>
						</td>
					</tr>					
					<tr>
							<td align="center" colspan="2" class="cargo" style="vertical-align: middle; font-size: 17px; text-align: center;">
								Bogotá, Colombia <br>
								NIT: 8300132019-3
							</td>
					</tr>
					<?php }?>
					<tr>
						<td align="right" colspan="5" style="height: 20px;" >
							&nbsp;
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
	</div>
</page>
