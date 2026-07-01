<?php 
Class ChatPro {

	public function getUsuarios( $p ){
        extract($p);
        @session_start();
        $user_id = $_SESSION['idUsuario'];
        include_once('../../config/init_db.php');
        
        $res = array();
        $datos = $this->validar_usuario($user_id, $id_sala);
        
        if($datos['asistencia']){
            $query = "SELECT u.user_id, concat( u.first_name,' ',u.last_name) usuario, u.first_name, u.last_name, u.identification, u.image, max(chat.creacion) creacion
                            from ludus_chat_pro chat
                                    inner join ludus_users u
                                        on chat.id_usuario = u.user_id
                                            and u.status_id = 1
                                            and id_sala = $id_sala
                                where id_asesor = $user_id
                                group by chat.id_usuario;";
                            $res['asistencia'] = 'Asesor';
                            $res['usr'] = DB::query($query);
        }else{
            $rol = $datos['rol'] - 1;
            $query = "SELECT distinct(chat.id_asesor), u.user_id, concat( u.first_name,' ',u.last_name) usuario, u.first_name, u.last_name, u.identification, u.image, max(chat.creacion) creacion
                                    from ludus_chat_pro chat
                                            inner join ludus_users u
                                                on chat.id_asesor = u.user_id
                                                and chat.id_sala = $id_sala
                                            inner join ludus_roles_users rous
                                                on rous.user_id = u.user_id
                                                    and rous.rol_id = $rol
                                                    and u.status_id = 1
                                where chat.creador = $user_id or id_usuario = $user_id GROUP BY id_asesor";
                            $res['usr'] = DB::query($query);

                            if( count($res['usr']) == 0 ){
                                $query = "SELECT u.user_id, concat( u.first_name,' ',u.last_name) usuario, u.first_name, u.last_name, u.identification, u.image, '00-00-00 00:00:00' creacion
                                                from ludus_users u
                                                    inner JOIN ludus_roles_users rous
                                                        on rous.user_id = u.user_id
                                                        and rous.rol_id = $rol
                                                        ORDER BY RAND()
                                                        limit 1;";
                            $res['usr'] = DB::query($query);
                            }
        }
        
        
        // ordenar array por fecha
        foreach ($res['usr'] as $key => $row) {
            $aux[$key] = $row['creacion'];
        }
        //$res['usr'] = '';
        if (!empty($res['usr'])) {
            array_multisort($aux, SORT_DESC, $res['usr']);
        }
        
		return $res;
    }
    
    public function getUsuarioslike( $p ){
        extract($p);
        @session_start();
        $user_id = $_SESSION['idUsuario'];
        include_once('../../config/init_db.php');
        
        $res = array();
        $datos = $this->validar_usuario($user_id, $id_sala);

        if($datos['asistencia']){
            $rol_id = $datos['rol'] + 1;
        }else{
            return array();
        }
        
        $query = "SELECT u.user_id, concat( u.first_name,' ',u.last_name) usuario, u.first_name, u.last_name, u.identification, u.image 
                    from ludus_users u
				        INNER JOIN ludus_roles_users rous
                	    on u.user_id = rous.user_id
                        and rous.rol_id = $rol_id
                        where concat(u.first_name, ' ', u.last_name) like '%$like%' or u.identification like '%$like%' and u.user_id <> $user_id  limit 20;";
        
        $res['usr'] = DB::query($query);
		return $res;
    }

    public static function validar_usuario($user_id, $id_sala)
    {   
        include_once('../../config/init_db.php');
        
        if ($id_sala == 1) {
            $query1 = "SELECT * FROM ludus_roles_users where user_id = $user_id and rol_id = 9"; // 9 Asesor tecnico
            $Rows_config1 = DB::query($query1);
            if( count($Rows_config1) == 1 ){ 
                $res['asistencia'] = true;
                $res['rol'] = 9; // traer todos los usuarios cat asesor tecnico
            }else{
                $res['asistencia'] = false;
                $res['rol'] = 10;
            }
        }elseif($id_sala == 2){
            $query1 = "SELECT * FROM ludus_roles_users where user_id = $user_id and rol_id = 11"; // 11 Asesor comercial
            $Rows_config1 = DB::query($query1);
            if( count($Rows_config1) == 1 ){ 
                $res['asistencia'] = true;
                $res['rol'] = 11; // traer todos los usuarios cat asesor comercial
            }else{
                $res['asistencia'] = false;
                $res['rol'] = 12;
            }
        }
        return $res;
    }
    
    public static function nuevomsj( $p ){
        extract($p);
        @session_start();
        $creador = $_SESSION['idUsuario'];
        $datos = ChatPro::validar_usuario($user_id, $id_sala);
        if($datos['asistencia']){
            $id_asesor = $user_id;
            $id_usuario = $creador;
        }else{
            $id_asesor = $creador;
            $id_usuario = $user_id;
        }
        
        if( $creador == $id_asesor ){
            $visto = 1;
           
        }else{
            $visto = 0;
            
        }
        $creacion 	= date("Y-m-d")." ".date("H").":".date("i:s");
		include_once('../../config/init_db.php');
        $query = "INSERT INTO ludus_chat_pro
                        (
                        id_asesor,
                        id_usuario,
                        mensaje,
                        imagen,
                        creador,
                        creacion,
                        id_sala,
                        visto,
                        form_id
                        )
                        VALUES
                        (
                        $id_asesor,
                        $id_usuario,
                        '$msj',
                        '$Imagen_url',
                        $creador,
                        '$creacion',
                        '$id_sala',
                        $visto,
                        $form_id
                        );";
        $Rows_config = DB::query($query);

        $res = array();
        if($Rows_config){
            $res['error']   = false;
            $res['msj']     = 'mensaje guardado';
            $res['idmsj']   = $idmsj;
            $res['time']    = $creacion;
        }else{
            $res['error']   = false;
            $res['msj']     = 'mensaje no se pudo guardar';
        }
		return $res;
    }

    public static function getMensajes( $p ){
        extract($p);
        @session_start();
        $creador = $_SESSION['idUsuario'];
        if($user_id == ''){return array();}
        $datos = ChatPro::validar_usuario($user_id, $id_sala);
        
        if($datos['asistencia']){
            $id_asesor = $user_id;
            $id_usuario = $creador;
        }else{
            $id_asesor = $creador;
            $id_usuario = $user_id;
        }
        include_once('../../config/init_db.php');
        DB::$encoding = 'utf8';
        if(isset($id_chat)){
            $query_aux = " and id_chat > $id_chat and creador <> $creador ";
        }else{
            $query_aux = "";
        }
        
        if(isset($_GET['getMensajes'])){
            $query_up = "UPDATE ludus_chat_pro set visto = 1 where creador = $id_usuario and id_sala = $id_sala;";
            $Rows_up = DB::query($query_up);   
        }
        
        $query = "SELECT * FROM ludus_chat_pro where id_asesor = $id_asesor and id_usuario = $id_usuario and id_sala = $id_sala $query_aux order by creacion asc limit 100;";
        $Rows_config = DB::query($query);
        foreach ($Rows_config as $key => $value) {
            if( $creador == $value['creador'] ){
                $Rows_config[$key]['quien_chat'] = 'sender';
            }else{
                $Rows_config[$key]['quien_chat'] = 'receiver';
            }
        }
		return $Rows_config;
    }


    public function getPermiso( $sala_id ){
        @session_start();
        $user_id = $_SESSION['idUsuario'];

        $roles = $sala_id == 1 ? ' 9, 10' : ' 11, 12';
        $query = "SELECT * FROM ludus_roles_users WHERE user_id = $user_id and rol_id in($roles)";
        $Rows_config = DB::query($query);
        if (count($Rows_config) > 0) {
            $res = true;
        }else{
            $res = false;
        }
		return $res;
    }
    
    public function notificarMensaje( $p ){
        extract($p);
        include_once('../../config/init_db.php');
        @session_start();
        if($user_id == ''){return array();}
        $quien = $_SESSION['idUsuario'];
        $datos = $this->validar_usuario($quien, $id_sala);
        if($datos['asistencia']){
            $query = "SELECT id_usuario, id_sala, count(*) mensajes from ludus_chat_pro where visto = 0 and id_sala = $id_sala and creador <> $user_id GROUP BY creador";
            $Rows_config = DB::query($query);
        }else{
            $Rows_config = array();
        }
        
		return $Rows_config;
    }

   
    public static function consultar_formulario(){
        include('../../config/init_db.php');
        @session_start();
        $user_id = $_SESSION['idUsuario'];

        $result = DB::query("SELECT * FROM ludus_chat_pro_form WHERE user_id = $user_id");
        return $result;
    }

      public static function formulario($p){
        extract($p);
        include_once('../../config/init_db.php');
        @session_start();
        $user_id = $_SESSION['idUsuario'];
        // echo "<pre>";
        //$_SESSION['eMailUsuario'],
         


           $query =  ("INSERT INTO ludus_chat_pro_form(
                                                            modelo, 
                                                            motor, 
                                                            transmision, 
                                                            version, 
                                                            descripcion, 
                                                            user_id, 
                                                            status,
                                                            date_creation) 
                                                    VALUES (
                                                            '$modelo',
                                                            '$motor', 
                                                            '$transmision', 
                                                            '$version',
                                                            '$descripcion',
                                                            $user_id,
                                                            1,
                                                            NOW()
                                                            )");
        $resp= array();
        $result  = DB::query($query);
        $form_id = DB::insertId();
        DB::disconnect();
        
        if ($result) {
            $resp['error']= false;
            $resp['msj']='insertardo correctamente';
            ChatPro::enviar_email_autotrain($_SESSION['NameUsuario'],$modelo,$motor,$transmision,$version,$descripcion);
        }else{
            $resp['error']= true;
            $resp['msj']='error al guardar';
        }

        return $form_id;
    }

    public static function finalizar($form_id,$user_id){
        include('../../config/init_db.php');
         // ChatPro::enviar_email_cliente($form_id,$user_id);
         // return;
         $query = "UPDATE ludus_chat_pro_form 
                    SET status = 2, date_edition = NOW() 
                    WHERE form_id = $form_id";

         $result = DB::query($query);

        $mensaje = array();
        if ($result) {
            $mensaje['error'] = false;
            $mensaje['msj'] = "Se ha cerrado el caso, pero los mensajes se mantendrán visibles";
            ChatPro::enviar_email_cliente($form_id,$user_id);
            ChatPro::nuevomsj($_POST);
            
        }else{
            $mensaje['error'] = true;
            $mensaje['msj'] = "error";
        }

        return $mensaje;

    }

    public static function consult_form_id($id_cliente){
        include('../../config/init_db.php');
         @session_start();
         $asesor_id = $_SESSION['idUsuario'];

        $query = "SELECT MAX(form_id) AS form_id FROM ludus_chat_pro WHERE id_usuario = $id_cliente AND id_asesor = $asesor_id";
        $result = DB::query($query);
        return $result;
    }

    //email enviado al administrador de la plataforma
         public static function enviar_email_autotrain($nombre,$modelo,$motor,$transmision,$version,$descripcion){
             
                $to = "colombia@autotrain.com";
                $subject = "ChatPro AutoTrain Academy";
                $headers = "MIME-Version: 1.0" . "\r\n"; 
                $headers = "From: colombia@autotrain.com" . "\r\n" . "Content-type:text/html;charset=UTF-8";
                $message = "
                <html>
                <head>
                    <meta charset='utf-8'>
                    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
                    <title>AutoTrain</title>
                </head>
                <body>
                 
                    <div id='contenido' style='color: black;'>
                    <div id='imagen de cabecera' style='text-align: center;'><img src='https://autotrainacademy.com/assets/images/distinciones/Logo_AutoTrain_Academy_32.png' alt='' /></div>
                    <div id='contenedor'>
                    <h2>Bienvenido/a al mejor espacio de apendizaje de AutoTrain</h2>

                    <table style='height: 193px; width: 842px;'><caption><h3>
                      SE HA GENERADO UN NUEVO FOMULARIO EN CHATPRO
                      </h3></caption>
                    <thead>
                    <tr style='height: 18px;border: 2px solid'>
                    <th style='height: 18px; width: 64px;border: 2px solid'>Usuario</th>
                    <th style='height: 18px; width: 58px;border: 2px solid'>Modelo</th>
                    <th style='height: 18px; width: 48px;border: 2px solid'>Motor</th>
                    <th style='height: 18px; width: 59px;border: 2px solid'>Versión</th>
                    <th style='height: 18px; width: 94px;border: 2px solid'>Transmisión</th>
                    <th style='height: 18px; width: 479px;border: 2px solid'>Descripción del problema</th>
                    </tr>
                    </thead>
                    <tbody>

                    <tr style='height: 119px;'>
                    <td style='height: 138px; width: 64px;border: 2px solid'>$nombre</td>
                    <td style='height: 138px; width: 58px;border: 2px solid'>$modelo</td>
                    <td style='height: 138px; width: 48px;border: 2px solid'>$motor</td>
                    <td style='height: 138px; width: 59px;border: 2px solid'>$version</td>
                    <td style='height: 138px; width: 94px;border: 2px solid'>$transmision</td>
                    <td style='height: 138px; width: 479px; max-width: 200px !important;border: 2px solid'>$descripcion</td>
                    </tr>
                    </tbody>
                    </table>
                    </div>
                    </div>
                    <footer>
                    <div style='text-align: center;'>
                    <p>Por favor no responder a este correo.</p>
                    <a href='https://autotrainacademy.com/' target='_blank' rel='noopener'> Para m&aacute;s informaci&oacute;n ingresa a nuestra plataforma AutoTrain, Click Aqui!</a></div>
                    </footer>
                </body>
                </html> ";
                 //print_r($message);
                   mail($to, $subject, $message, $headers);
        }

        public static function reporte(){
            include('../../config/init_db.php');

            $query = ("SELECT frm.*,concat(u.first_name,' ', u.last_name)tecnico, chat.id_asesor, concat(us.first_name,' ', us.last_name) asesor FROM ludus_chat_pro_form frm INNER JOIN ludus_users u ON u.user_id = frm.user_id INNER JOIN ludus_chat_pro chat ON chat.form_id = frm.form_id INNER JOIN ludus_users us ON us.user_id = chat.id_asesor GROUP BY frm.form_id");
            $result = DB::query($query);
            return $result;
        }

        public static function consultar_asesor(){
            include('../../config/init_db.php');

            $result = DB::query("SELECT r.rol_id,r.rol, concat(u.first_name ,' ',u.last_name) nombre, u.user_id FROM ludus_roles_users ru
                                INNER JOIN ludus_users u on u.user_id = ru.user_id
                                INNER JOIN ludus_roles r on r.rol_id = ru.rol_id
                                WHERE r.rol_id = 9");
            return $result;
        }


        public static function asignar_asesor($p){
            extract($p);
            include('../../config/init_db.php');
            
            $result = DB::query("UPDATE ludus_chat_pro SET id_asesor = $user_id WHERE form_id = $form_id");
            return $result;
        }



       //email enviado al usuario
         public static function enviar_email_cliente($form_id,$user_id){
               
               
               //consultar chat del usuario
            $query = "SELECT pro.creacion, pro.mensaje,concat(u.first_name,' ', u.last_name) nombre, pro.imagen FROM ludus_chat_pro pro INNER JOIN ludus_users u ON u.user_id = pro.creador WHERE pro.form_id = $form_id";

                $result = DB::query($query);
                $concatenacion = '';

                foreach ($result as $key => $value) {
                      if (!empty($value['imagen'])) {
                            //$img = 'https://www.autotrainacademy.com/assets/file_chatpro/'.$value['imagen'];
                            $img = 'http://localhost/home/lms_autotrainacademy/assets/file_chatpro/'.$value['imagen'];

                        }else{
                            $img = ' ';
                        }
                   $concatenacion .= '<ul><li> ' .$value['nombre']. ': ' .$value['mensaje']. '</li><img src="'.$img.'" style="width:40%"><span>'.$value['creacion'].'</span></ul>';
                }
                 //print_r($img);
                //consultar email del usuario
                 $result_email = DB::query("SELECT email FROM ludus_users WHERE user_id = $user_id");
                    foreach ($result_email as $key => $value) {
                             $email = $value['email'];
                    }

                // print_r($concatenacion);
                // return;
                $to = "$email,colombia@autotrain.com";
                $subject = "ChatPro AutoTrain Academy";
                $headers = "MIME-Version: 1.0" . "\r\n"; 
                $headers = "From: colombia@autotrain.com" . "\r\n" . "Content-type:text/html;charset=UTF-8";
                $message = "
                <html>
                <head>
                    <meta charset='utf-8'>
                    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
                    <title>AutoTrain</title>
                </head>
                <body>
                    <div id='contenido' style='color: black;'>
                        <div id='imagen de cabecera' style='text-align: center;'><img src='https://autotrainacademy.com/assets/images/distinciones/Logo_AutoTrain_Academy_32.png' alt='' /></div>
                        <div id='contenedor'>
                        <h2 style='text-align: center;'>Bienvenido/a al mejor espacio de apendizaje de AutoTrain</h2>
                        <p>Ha finalizado la consulta del CatPro, a continuación el resumen.</p>
                        <h3> resumen de la consulta: </h3>
                        <div class='row'>
                            <div class='col-md-12'>
                                 <div style='overflow-y: scroll; height: 300px; width: auto; background-color: #ffffff82;border: 2px solid;' >
                                    $concatenacion
                                </div>
                            </div>
                        </div>

                        </div>
                        </div>
                        <footer>
                        <div style='text-align: center;'>
                        <p>Por favor no responder a este correo.</p>
                        <a href='https://autotrainacademy.com/' target='_blank' rel='noopener'> Para m&aacute;s informaci&oacute;n ingresa a nuestra plataforma AutoTrain, Click Aqui!</a></div>
                        </footer>
                </body>
                </html> ";
                // print_r($message);
                mail($to, $subject, $message, $headers);
        }

}
?> 