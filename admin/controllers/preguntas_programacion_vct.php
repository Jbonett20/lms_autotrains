
<?php

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST':
        include_once('../models/preguntas_programacion_vct.php');
        switch ($_POST['opcn']) {
            case 'buscarPregunta':
                $question_id  = $_POST['question_id'];
                $userId   = $_POST['userId'];
                $schedule_id = $_POST['schedule_id'];
                $res = Preguntasvct::getPregunta($question_id, $userId, $schedule_id);
                echo json_encode($res);
                break;
            case 'addPreguntaVct':
                $userId   = $_POST['userId2'];
                $schedule_id = $_POST['schedule_id2'];
                $question_id  = $_POST['question_id2'];
                $res = Preguntasvct::addPregunta($question_id, $userId, $schedule_id);
                echo json_encode($res);
                return;
            case 'updatePreguntaVct':
                $userId   = $_POST['userId3'];
                $schedule_id = $_POST['schedule_id3'];
                $question_id  = $_POST['question_id3'];
               
                $res = Preguntasvct::updatePregunta($question_id, $userId, $schedule_id);
                echo json_encode($res);
                return;
               
                
        }
}
