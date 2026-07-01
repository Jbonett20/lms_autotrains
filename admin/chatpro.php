<?php include('src/seguridad.php'); ?>
<?php include('controllers/chatpro.php');
$location = 'reporting';
$locData = true;
$Asist = true;
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!-->
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">
<!-- <![endif]-->

<head>
	<?php include('src/tittle.php'); ?>
	<?php include('src/header.php'); ?>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>

<style>
	.contedor {
		height: 100%;
		width: 100%;
		overflow: hidden;
		padding: 0;
		margin: 0;
		box-sizing: border-box;
	}

	body {
		background-size: cover;
	}

	.fa-2x {
		font-size: 1.5em;
	}

	.app {
		position: relative;
		overflow: hidden;
		top: 19px;
		height: calc(100% - 38px);
		margin: auto;
		padding: 0;
		box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .06), 0 2px 5px 0 rgba(0, 0, 0, .2);
	}

	.app-one {
		background-color: #f7f7f7;
		height: 100%;
		overflow: hidden;
		margin: 0;
		padding: 0;
		box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .06), 0 2px 5px 0 rgba(0, 0, 0, .2);
	}

	.side {
		padding: 0;
		margin: 0;
		height: 100%;
	}

	.side-one {
		padding: 0;
		margin: 0;
		height: 100%;
		width: 100%;
		z-index: 1;
		position: relative;
		display: block;
		top: 0;
	}

	.side-two {
		padding: 0;
		margin: 0;
		height: 100%;
		width: 100%;
		z-index: 2;
		position: relative;
		top: -100%;
		left: -100%;
		-webkit-transition: left 0.3s ease;
		transition: left 0.3s ease;

	}


	.heading {
		padding: 10px 16px 10px 15px;
		margin: 0;
		height: 60px;
		width: 100%;
		background-color: #eee;
		z-index: 1000;
	}

	.heading-avatar {
		padding: 0;
		cursor: pointer;

	}

	.heading-avatar-icon img {
		border-radius: 50%;
		height: 40px;
		width: 40px;
	}

	.heading-name {
		padding: 0 !important;
		cursor: pointer;
	}

	.heading-name-meta {
		font-weight: 700;
		font-size: 100%;
		padding: 5px;
		padding-bottom: 0;
		text-align: left;
		text-overflow: ellipsis;
		white-space: nowrap;
		color: #000;
		display: block;
	}

	.heading-online {
		display: none;
		padding: 0 5px;
		font-size: 12px;
		color: #93918f;
	}

	.heading-compose {
		padding: 0;
	}

	.heading-compose i {
		text-align: center;
		padding: 5px;
		color: #93918f;
		cursor: pointer;
	}

	.heading-dot {
		padding: 0;
		margin-left: 10px;
	}

	.heading-dot i {
		text-align: right;
		padding: 5px;
		color: #93918f;
		cursor: pointer;
	}

	.searchBox {
		padding: 0 !important;
		margin: 0 !important;
		height: 60px;
		width: 100%;
	}

	.searchBox-inner {
		height: 100%;
		width: 100%;
		padding: 10px !important;
		background-color: #fbfbfb;
	}


	/*#searchBox-inner input {
  box-shadow: none;
}*/

	.searchBox-inner input:focus {
		outline: none;
		border: none;
		box-shadow: none;
	}

	.sideBar {
		padding: 0 !important;
		margin: 0 !important;
		background-color: #fff;
		overflow-y: auto;
		border: 1px solid #f7f7f7;
		height: calc(100% - 120px);
	}

	.sideBar-body {
		position: relative;
		padding: 10px !important;
		border-bottom: 1px solid #f7f7f7;
		height: 72px;
		margin: 0 !important;
		cursor: pointer;
	}

	.sideBar-body:hover {
		background-color: #f2f2f2;
	}

	.sideBar-avatar {
		text-align: center;
		padding: 0 !important;
	}

	.avatar-icon img {
		border-radius: 50%;
		height: 49px;
		width: 49px;
	}

	.sideBar-main {
		padding: 0 !important;
	}

	.sideBar-main .row {
		padding: 0 !important;
		margin: 0 !important;
	}

	.sideBar-name {
		padding: 10px !important;
	}

	.name-meta {
		font-size: 100%;
		padding: 1% !important;
		text-align: left;
		text-overflow: ellipsis;
		white-space: nowrap;
		color: #000;
	}

	.sideBar-time {
		padding: 10px !important;
	}

	.time-meta {
		text-align: right;
		font-size: 12px;
		padding: 1% !important;
		color: rgba(0, 0, 0, .4);
		vertical-align: baseline;
	}

	/*New Message*/

	.newMessage {
		padding: 0 !important;
		margin: 0 !important;
		height: 100%;
		position: relative;
		left: -100%;
	}

	.newMessage-heading {
		padding: 10px 16px 10px 15px !important;
		margin: 0 !important;
		height: 100px;
		width: 100%;
		background-color: #bd272c;
		z-index: 1001;
	}

	.newMessage-main {
		padding: 10px 16px 0 15px !important;
		margin: 0 !important;
		height: 60px;
		margin-top: 30px !important;
		width: 100%;
		z-index: 1001;
		color: #fff;
	}

	.newMessage-title {
		font-size: 18px;
		font-weight: 700;
		padding: 10px 5px !important;
	}

	.newMessage-back {
		text-align: center;
		vertical-align: baseline;
		padding: 12px 5px !important;
		display: block;
		cursor: pointer;
	}

	.newMessage-back i {
		margin: auto !important;
	}

	.composeBox {
		padding: 0 !important;
		margin: 0 !important;
		height: 60px;
		width: 100%;
	}

	.composeBox-inner {
		height: 100%;
		width: 100%;
		padding: 10px !important;
		background-color: #fbfbfb;
	}

	.composeBox-inner input:focus {
		outline: none;
		border: none;
		box-shadow: none;
	}

	.compose-sideBar {
		padding: 0 !important;
		margin: 0 !important;
		background-color: #fff;
		overflow-y: auto;
		border: 1px solid #f7f7f7;
		height: calc(100% - 160px);
	}

	/*Conversation*/

	.conversation {
		padding: 0 !important;
		margin: 0 !important;
		height: 100%;
		/*width: 100%;*/
		border-left: 1px solid rgba(0, 0, 0, .08);
		/*overflow-y: auto;*/
	}

	.message {
		padding: 0 !important;
		margin: 0 !important;
		background: url("w.jpg") no-repeat fixed center;
		background-size: cover;
		overflow-y: auto;
		border: 1px solid #f7f7f7;
		height: calc(100% - 120px);
	}

	.message-previous {
		margin: 0 !important;
		padding: 0 !important;
		height: auto;
		width: 100%;
	}

	.previous {
		font-size: 15px;
		text-align: center;
		padding: 10px !important;
		cursor: pointer;
	}

	.previous a {
		text-decoration: none;
		font-weight: 700;
	}

	.message-body {
		margin: 0 !important;
		padding: 0 !important;
		width: auto;
		height: auto;
	}

	.message-main-receiver {
		/*padding: 10px 20px;*/
		margin-top: 5px !important;
		max-width: 60%;
	}

	.message-main-sender {
		padding: 3px 20px !important;
		margin-left: 40% !important;
		max-width: 60%;
	}

	.message-text {
		margin: 0 !important;
		padding: 5px !important;
		word-wrap: break-word;
		font-weight: 200;
		font-size: 14px;
		padding-bottom: 0 !important;
	}

	.message-time {
		margin: 0 !important;
		margin-left: 50px !important;
		font-size: 12px;
		text-align: right;
		color: #9a9a9a;

	}

	.receiver {
		color: black;
		width: auto !important;
		padding: 4px 10px 7px !important;
		border-radius: 10px 10px 10px 0;
		background: #ffffff;
		font-size: 12px;
		word-wrap: break-word;
		display: inline-block;
	}

	.sender {
		color: white;
		float: right;
		width: auto !important;
		background: #bd272c;
		border-radius: 10px 10px 0 10px;
		padding: 4px 10px 7px !important;
		font-size: 12px;
		display: inline-block;
		word-wrap: break-word;
	}


	/*Reply*/

	.reply {
		height: 60px;
		width: 100%;
		background-color: #f5f1ee;
		padding: 10px 5px 10px 5px !important;
		margin: 0 !important;
		z-index: 1000;
	}

	.reply-emojis {
		padding: 5px !important;
	}

	.reply-emojis i {
		text-align: center;
		padding: 5px 5px 5px 5px !important;
		color: #93918f;
		cursor: pointer;
	}

	.reply-recording {
		padding: 5px !important;
	}

	.reply-recording i {
		text-align: center;
		padding: 5px !important;
		color: #93918f;
		cursor: pointer;
	}

	.reply-send {
		padding: 5px !important;
	}

	.reply-send i {
		text-align: center;
		padding: 5px !important;
		color: #93918f;
		cursor: pointer;
	}

	.reply-main {
		padding: 2px 5px !important;
	}

	.reply-main textarea {
		width: 100%;
		resize: none;
		overflow: hidden;
		padding: 5px !important;
		outline: none;
		border: none;
		text-indent: 5px;
		box-shadow: none;
		height: 100%;
		font-size: 16px;
	}

	.reply-main textarea:focus {
		outline: none;
		border: none;
		text-indent: 5px;
		box-shadow: none;
	}

	@media screen and (max-width: 700px) {
		.app {
			top: 0;
			height: 100%;
		}

		.heading {
			height: 70px;
			background-color: #009688;
		}

		.fa-2x {
			font-size: 2.3em !important;
		}

		.heading-avatar {
			padding: 0 !important;
		}

		.heading-avatar-icon img {
			height: 50px;
			width: 50px;
		}

		.heading-compose {
			padding: 5px !important;
		}

		.heading-compose i {
			color: #fff;
			cursor: pointer;
		}

		.heading-dot {
			padding: 5px !important;
			margin-left: 10px !important;
		}

		.heading-dot i {
			color: #fff;
			cursor: pointer;
		}

		.sideBar {
			height: calc(100% - 130px);
		}

		.sideBar-body {
			height: 80px;
		}

		.sideBar-avatar {
			text-align: left;
			padding: 0 8px !important;
		}

		.avatar-icon img {
			height: 55px;
			width: 55px;
		}

		.sideBar-main {
			padding: 0 !important;
		}

		.sideBar-main .row {
			padding: 0 !important;
			margin: 0 !important;
		}

		.sideBar-name {
			padding: 10px 5px !important;
		}

		.name-meta {
			font-size: 16px;
			padding: 5% !important;
		}

		.sideBar-time {
			padding: 10px !important;
		}

		.time-meta {
			text-align: right;
			font-size: 14px;
			padding: 4% !important;
			color: rgba(0, 0, 0, .4);
			vertical-align: baseline;
		}

		/*Conversation*/
		.conversation {
			padding: 0 !important;
			margin: 0 !important;
			height: 100%;
			/*width: 100%;*/
			border-left: 1px solid rgba(0, 0, 0, .08);
			/*overflow-y: auto;*/
		}

		.message {
			height: calc(100% - 140px);
		}

		.reply {
			height: 70px;
		}

		.reply-emojis {
			padding: 5px 0 !important;
		}

		.reply-emojis i {
			padding: 5px 2px !important;
			font-size: 1.8em !important;
		}

		.reply-main {
			padding: 2px 8px !important;
		}

		.reply-main textarea {
			padding: 8px !important;
			font-size: 18px;
		}

		.reply-recording {
			padding: 5px 0 !important;
		}

		.reply-recording i {
			padding: 5px 0 !important;
			font-size: 1.8em !important;
		}

		.reply-send {
			padding: 5px 0 !important;
		}

		.reply-send i {
			padding: 5px 2px 5px 0 !important;
			font-size: 1.8em !important;
		}
	}
	
	.time-meta {
        padding: 3px !important;
        color: #bd272c;
        border-radius: 45px;
    }
    .zoom{
        /* Aumentamos la anchura y altura durante 2 segundos */
        transition: width 1s, height 1s, transform 1s;
        -moz-transition: width 1s, height 1s, -moz-transform 1s;
        -webkit-transition: width 1s, height 1s, -webkit-transform 1s;
        -o-transition: width 1s, height 1s,-o-transform 1s;
        z-index: 1000;
    }
.zoom:hover{
        /* tranformamos el elemento al pasar el mouse por encima al doble de
           su tama帽o con scale(2). */
        transform : scale(2.5);
        -moz-transform : scale(2.5);      /* Firefox */
        -webkit-transform : scale(2.5);   /* Chrome - Safari */
        -o-transform : scale(2.5);        /* Opera */
        position: relative;
        z-index: 1000;
    }
img{
	cursor: pointer;
}
input:focus {
  border: 1px solid #ab2b3e !important;
  
}
.ptext{
	text-align: initial;
	font-size: 17px;
	font-weight: 400;
	color: #202124;
	font-family: -webkit-body;
}
textarea{
	width: 390px !important;
    height: 110px !important;
	border: aliceblue;
	width:88% !important;
}

label {
    font-family: Poppins-Regular;
    font-size: 18px;
    color: #515255;
    line-height: 1.5;
    padding-left: 5px;
    text-transform: uppercase;
    font-weight: normal;
}
textarea.input100 {
    min-height: 110px;
    padding-top: 9px;
    padding-bottom: 13px;

}

.form-group{
	/*border-bottom: 2px solid;*/
	margin-bottom: 65px;
}
hr{
	border: 1px solid;
	width: 390px;
}
input.form-control2{
	display: block;
    width: 390px;
    background: transparent;
    font-family: Poppins-SemiBold;
    font-size: 20px;
    color: #353232;
    line-height: 1.2;
    padding: 0 5px;
    height: 40px;
    border: aliceblue;
    font-weight: 600 !important;
}
.widget-body{
	background-image: url(https://autotrain.com.co/Formatos/FormatoAutoTrain/admin/images/fondo.jpg)!important;
    background-repeat: no-repeat !important;
    background-size: cover !important;
}
.fondo{
	background:#dedadaf5;
	padding-top: 48px !important;
}
.input-100{
	display: block;
    width: 390px;
    background: transparent;
    font-family: Poppins-SemiBold;
    font-size: 20px;
    color: #353232;
    line-height: 1.2;
    padding: 0 5px;
    font-weight: 600 !important;
}

input:focus {
    border: aliceblue !important;
}

.form-control[readonly], fieldset[disabled] .form-control {
    cursor: not-allowed;
    background-color: initial;
}
.select2-container .select2-choice {
    border-color: #dedbdb;
    background: #dedbdb;
    -webkit-border-radius: 0 0 0 0;
    -moz-border-radius: 0 0 0 0;
    border-radius: 0 0 0 0;
}
.select2-default {
    color: #c30f0f !important;

}

/*input[type=text], input[type=password], select, textarea {
    border-color: #dedbdb;
    color: #020202;
    background: #dedbdb;
}*/
/*::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */
  color: #bd272c !important;
  opacity: 1; /* Firefox */
}

:-ms-input-placeholder { /* Internet Explorer 10-11 */
  color: #bd272c !important;
}

::-ms-input-placeholder { /* Microsoft Edge */
  color: #bd272c !important;
}*/


</style>

<body class="document-body ">
	<!-- Main Container Fluid -->
	<div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
		<!-- Sidebar menu & content wrapper -->
		<div id="">
			<?php include('src/menu.php'); ?>
			<!-- Contenido proyectos -->
			<div id="content"style="margin: 0px; background-image: url(../assets/images/cat/fondo.png); background-size: cover;padding-bottom: 357px;">
				<?php include('src/top_nav_bar.php'); ?>
				<ul class="breadcrumb">
					<li>Usted está en: </li>
					<li><a href="../admin/" class="glyphicons address_book"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/rep_encuesta.php">Reporte de Encuestas</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">

					<!-- contenido interno -->
					<div class="contenedor widget widget-heading-simple widget-body-gray">
						<!-- Contenido interno -->
						<?php if (isset($_GET['id_sala'])) { ?>
							<!-- chat cat pro -->
							<div id="app">
								<div class="row app-one">
									<div class="col-sm-4 side" style="padding: 0px;">
										<div class="side-one">
											<div class="row heading" style="border-left: 3px solid #bd272c;margin: 0px !important;">
												<div class="col-sm-3 col-xs-3 heading-avatar">
													<div class="heading-avatar-icon">
														<img src="../assets/images/usuarios/<?php echo $_SESSION['imagen'] ?>">
													</div>
												</div>
												<span>
													<?php echo $_SESSION['NameUsuario'] ?>
												</span>
												<div class="col-sm-1 col-xs-1  heading-dot  pull-right">
												    <button id="update_list" style="border: 0px; display:none;" type="submit">
												        <i style="color: #bd272c !important;" class="fa fa-refresh" aria-hidden="true"></i>
												    </button>
											    </div>
											    <div class="col-sm-2 col-xs-2 heading-compose  pull-right">
											    </div>
											</div>

											<div class="row searchBox">
												<div class="col-sm-12 searchBox-inner">
													<div class="form-group has-feedback">
														<input id="searchText" type="text" class="form-control" name="searchText" placeholder="Buscar Usuario">
													</div>
												</div>
											</div>

											<div class="row sideBar" id="list_user">
												<!-- jquery ajax -->
											</div>
										</div>
									</div>

									<div class="col-sm-8 conversation" style="padding: 0px;">
										<div class="row heading" style="margin: 0px !important;">
											<div class="col-sm-2 col-md-1 col-xs-3 heading-avatar">
												<div class="heading-avatar-icon">
													<img id="img_user_chat" alt="user" src="">
												</div>
											</div>
											<div class="col-sm-8 col-xs-7 heading-name">
												<a class="heading-name-meta" id="name_user_chat">
												</a>
												<span class="heading-online">Online</span>
											</div>
											<div class="col-sm-1 col-xs-1  heading-dot pull-right">
												<button class="btn btn-danger" type="button" id="finalizar">Finalizar</button>
											</div>
										</div>

										<div class="row message" id="conversation" style="margin-top: 5px !important;">

										</div>
										<div class="col-md-12 previsualizar_img" style="position: absolute;overflow-y: scroll;height: 540px;margin-top: -530px; background: repeating-radial-gradient(#030303, transparent 100px); display: none">
												<div class="modal-footer" style="background: currentColor;">
										            <button type="button" class="btn btn-danger pull-right cancelar_arch" data-dismiss="modal">cancelar</button>
										        </div>

							    			    <img id="photo" style="width:100%;" />
							    		    </div>

										<form id="frm_enviar">
											<div class="row reply">
												<!-- <div class="col-sm-1 col-xs-1 reply-emojis">
											<i class="fa fa-smile-o fa-2x"></i>
											</div> -->
											<!-- previsualizar imagen -->
											

												<div class="col-sm-10 col-xs-10 reply-main">
													<input class="form-control" type="text" name="comment" id="comment" placeholder="Escribe tu mensaje" autocomplete="off" required>
												</div>
									<!-- btn de adjuntar archivo freddy mendoza jue 11/feb/2021 -->
												<div class="col-md-1 reply-send btn">
													<i id="btn_archivo" class="fa fa-paperclip" aria-hidden="true" style="font-size: 24px;"></i>

													<input accept="image/*" name="file-photo" id="file-photo" type="file" style="display:none" />

												</div>
												<div class="col-sm-1 col-xs-1 reply-send btn" style="width:70px">
													
													<button id="enviar_msj" style="border: 0px;" type="submit"><i class="fa fa-send fa-2x" aria-hidden="true"></i></button>

												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
						<?php } else { ?>
							<div class="row">
								<class class="col-md-6" style="text-align: right; margin-top: 267px;" >
									<a href="chatpro.php?token=<?php echo md5(time());?>&sesion=<?php echo md5(time()+1);?>&id_sala=1"><img src="../assets/images/cat/asistencia_tecnica.png" id="asistecnica"></a>
								</class>
								<class class="col-md-6" style=" margin-top: 267px;" >
									<a href="chatpro.php?token=<?php echo md5(time());?>&sesion=<?php echo md5(time()+1);?>&id_sala=2" id="asisventa"><img src="../assets/images/cat/asistencia_comercial.png" alt=""></a>
								</class>
							</div>
						<?php } ?>
						<!-- chat cat pro -->

						<!-- /Contenido interno -->
					</div>
					<div id="modal01" class="w3-modal" onclick="this.style.display='none'">
					  <span class="w3-button w3-hover-red w3-xlarge w3-display-topright">&times;</span>
					  <div class="w3-modal-content w3-animate-zoom">
					    <img id="img01" style="width:100%">
					  </div>
					</div>
					<!-- // END Nuevo ROW-->
					<div class="separator bottom"></div>
					<div class="separator bottom"></div>
					<!-- // END contenido interno -->
				</div>
				<!-- // END inner -->
				<div id="formulario" style="display: none">
						
							<form id="frm_catpro" accept-charset="utf-8">
									
								<div class="row">
									<div class="col-md-2"></div>
									<div class="col-md-9 fondo" style=" overflow-y: scroll; height: 900px;" >
										<div class="col-md-1"></div>
										<div class="col-md-5" >
											<div class="form-group">
												<div class="" >
													<label >NOMBRE</label>
													<input class="form-control2" type="text" name="nombre" id="nombre"  value="<?php echo $_SESSION['NameUsuario'] ?>" autocomplete="off" readonly>
													  <hr>
												</div>
											</div>
											<div class="form-group">
												<label for="">MODELO:</label>
												<input class="form-control2" type="text" name="modelo" id="modelo"  autocomplete="off" placeholder="ESCRIBA MODELO DEL AUTOMOVIL" >
												 <!-- <textarea class="input-100" name=""></textarea> -->
												 <hr>
											</div>	
											<div class="form-group">
												<label for="">VERSIÓN:</label>
												 <input class="form-control2" type="text" name="version" id="version"  autocomplete="off" placeholder="ESCRIBA VERSIÓN DEL AUTOMOVIL" >
												 <hr>
											</div>	
											
										</div>

										<div class="col-md-5" >
											<div class="form-group">
												<label for="">FECHA DE REQUERIMIENTO:</label>
												<input class="form-control2" type="text" name="fecha" id="fecha"  value="<?php echo date("m/d/y");  ?>" autocomplete="off" readonly>
												  <hr>
											</div>	

											<div class="form-group">
												<label for="">MOTOR:</label>
												<!--  <textarea class="input-100" name=""></textarea> -->
												<input class="form-control2" type="text" name="motor" id="motor"  autocomplete="off" placeholder="ESCRIBA EL MOTOR" >
												  <hr>
											</div>	
											<div class="form-group">
												<label style="width: 390px;">TRANSMISIÓN:</label>
												 <select name="transmision" id="transmision" class="form-control2" style="width:390px" required="">
                                                        <option></option>
                                                        <option value="Automatica">Automática</option>
                                                        <option value="Mecanica">Mecánica</option>
                                                    </select>
												  <hr>
											</div>	

										</div>
										<div class="form-group col-md-12">
										    	<div class="col-md-1"></div>
										    	<div class="col-md-10">
										    		<label for="">DESCRIPCION DEL PROBLEMA:</label>
												    <textarea class="input-100" name="descripcion" id="descripcion" ></textarea>
												     <hr style="width:88%">
										    	</div>
												  <div class="col-md-1"></div>
											</div>	

											 <div class="form-group col-md-12">
										    	<div class="col-md-1"></div>
										    	<div class="col-md-10" style="text-align: center;top: -50px">
										    		<button class="btn btn-danger" type="submit">ENVIAR</button>
										    	</div>
												  <div class="col-md-1"></div>
											</div>

									<div class="col-md-1"></div>


										    
											
									
								</div>
									</div>
									<div class="col-md-2"></div>
									
								
							</form>
				</div>
			</div>
			<!-- // END Contenido proyectos -->
		</div>
		<div class="clearfix"></div>
		<!-- // Sidebar menu & content wrapper END -->
		<?php include('src/footer.php'); ?>
	</div>
	<!-- // Main Container Fluid END -->
	<?php include('src/global.php'); ?>
	<script src="js/chatpro.js?version=<?php echo md5(time()); ?> "></script>
	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js" type="text/javascript" ></script>
	<script>
		$(document).ready(function() {
			var height = $(window).height();
			$('#app').height(height - 150);
		});
	</script>

</body>
</html>