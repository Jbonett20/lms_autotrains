<?php

$menu = true;
include('controllers/trayectoria.php');
$invitado = Fcn_TieneRolValue(15);
include('controllers/menu.php'); ?>

<ul class="topnav pull-left" style="margin-left: 40px;">
	<?php foreach ($mostrar as $key => $value) { ?>
		<li class="dropdown dd-1 " style="z-index: 2000;">
			<a data-toggle="dropdown" class="dropdown-toggle <?php echo $value['icono']; ?> ">
				<i></i><?php echo $value['menu']; ?> <span class="<?php if (!empty($value['subMenu'])) ?>"></span></a>
			<?php if (!empty($value['subMenu'])) { ?>
				<ul class="dropdown-menu pull-left" style="z-index: 9999;">
					<?php foreach ($value['subMenu'] as $key2 => $value2) { ?>

						<li class="dropdown <?php if ($value2['menu_id'] == 153) { ?>repositorio<?php } ?> <?php if (!empty($value2['subMenu'])) {
																																																	echo 'submenu';
																																																} ?> <?php if ($location == 'home') { ?><?php } ?>">
							<a href="<?php echo ($value2['menu_id'] == 153) ? '#' : $value2['target']; ?>"
								class="<?php echo $value2['icono']; ?>"
								<?php
								if (
									$value2['target'] === 'https://autotrain.com/Formatos/FormatoAutoTrain/admin/login.php' ||
									$value2['target'] === 'https://autotrain.com/Formatos/adminFormatos/admin/login.php'
								) {
								?>
								target="_blank" rel="noopener noreferrer"
								<?php } ?>>
								<i></i><?php echo $value2['menu']; ?>
							</a>
							<ul class="dropdown-menu submenu-show submenu-hide pull-right">
								<?php if (!empty($value2['subMenu'])) {
									foreach ($value2['subMenu'] as $key3 => $value3) { ?>
										<li class=""><a href="<?php echo $value3['target']; ?>" class="<?php echo $value3['icono']; ?>"><i></i><?php echo $value3['menu']; ?></a></li>
								<?php }
								} ?>

							</ul>
						</li>
					<?php } ?>
				</ul>
			<?php } ?>
		</li>
	<?php } ?>
	<?php
	$valida = false;
	$opciones = [
		'cost' => 12,
	];
	$nombre 		= $_SESSION["NameUsuario"];
	$identificacion = $_SESSION["identification"];
	$img 			= $_SESSION["imagen"];
	$email			= @$_SESSION["email"];
	$hash 			= "C0ntr0lS9l9s/202o*Auto_7ra1n" . $identificacion . "" . date("Y-m-d");
	$token 			= password_hash($hash, PASSWORD_BCRYPT, $opciones);
	?>

	<?php foreach ($_SESSION['id_rol'] as $key => $value) { ?>
		<?php
		if ($value['rol_id'] == 7 or $value['rol_id'] == 14 or $value['rol_id'] == 1) {
			$valida = true;
		}
		?>

	<?php } ?>

	<?php

	$roles_usuario = array_column($_SESSION['id_rol'] ?? [], 'rol_id');
	$roles_permitidos = [1, 2, 7];
	$tiene_acceso = !empty(array_intersect($roles_usuario, $roles_permitidos));
	$INVENTARIO_SECRET_KEY = '$2a$12$G7n1BCXqScbnCcRn7NYz0esnyPkCvjI5bI2V6btkrVKHx3THu3YES';
	$INVENTARIO_URL = 'https://autotrainacademy.com/inventario-autotrain/public/auth-external.php';

	if ($tiene_acceso && !empty($INVENTARIO_SECRET_KEY) && !empty($INVENTARIO_URL)) {
		$inv_email = $_SESSION['eMailUsuario'] ?? '';
		$nombre = $_SESSION['NameUsuario'] ?? '';
		$inv_nombre = trim(explode(' ', $nombre)[0] ?? '');
		$inv_apellido = trim(str_replace($inv_nombre, '', $nombre));
		$inv_rol = 'Usuario';

		$inv_token = hash_hmac('sha256', $inv_email, $INVENTARIO_SECRET_KEY);

		$inventario_url_completa = $INVENTARIO_URL . '?' . http_build_query([
			'token' => $inv_token,
			'email' => $inv_email,
			'nombre' => $inv_nombre,
			'apellido' => $inv_apellido,
			'rol' => $inv_rol
		]);
	?>
		<li class="" style="z-index: 2000;">
			<a href="<?php echo $inventario_url_completa; ?>" target="_blank" rel="noopener noreferrer" class="glyphicons shopping_cart">
				<i></i>Inventario
			</a>
		</li>
	<?php } ?>

</ul>