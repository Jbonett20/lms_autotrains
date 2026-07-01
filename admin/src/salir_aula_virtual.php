<?php

@session_start();
unset($_SESSION['NameUsuario']);
unset($_SESSION['idUsuario']);
unset($_SESSION['id_rol']);
unset($_SESSION['rol']);
unset($_SESSION['imagen']);
unset($_SESSION['eMailUsuario']);
unset($_SESSION['id_evaluacion']);
unset($_SESSION['name_evaluacion']);
unset($_SESSION['dealer_id']);
unset($_SESSION['dealer']);

unset($_SESSION['_EncSat_ResultId']);
unset($_SESSION['_EncSat_Name']);
unset($_SESSION['_EncSat_Date']);
unset($_SESSION['_EncSat_Score']);
unset($_SESSION['_EncSat_Teach']);
unset($_SESSION['_EncSat_FecSt']);
unset($_SESSION['_EncSat_Type']);

unset($_SESSION['_EvalCour_id_evaluacion']);
unset($_SESSION['_EvalCour_ResultId']);
unset($_SESSION['_EvalCour_Name']);
unset($_SESSION['_EvalCour_Date']);
unset($_SESSION['_EvalCour_Score']);

unset($_SESSION['_EnCarg_ReviewId']);
unset($_SESSION['_EnCarg_Name']);
unset($_SESSION['_EnCarg_Date']);
unset($_SESSION['_EnCarg_Desc']);
//aula virtual
unset($_SESSION['user_id_av']);
unset($_SESSION['idUsuario']);
unset($_SESSION['imagen_av']);
unset($_SESSION['NameUsuario_av']);
unset($_SESSION['time_sesion_av']);
session_destroy();
header("location: ../login");