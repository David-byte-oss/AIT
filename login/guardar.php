<?php

require 'config/conexion.php';

$db = new Database();
$con = $db->conectar();

// echo $_SERVER['REQUEST_METHOD'];
if (isset($_POST['id_vacante'])) {

    $id_vacante=$_POST['id_vacante'];
    
    $posicion = $_POST['posicion'];
    $anos_experiencia = $_POST['anos_experiencia'];
    $conocimientos= $_POST['conocimientos'];
    $modalidad = $_POST['modalidad'];
    $zona_trabajo = $_POST['zona_trabajo'];
    $horario = $_POST['horario'];
    $salario = $_POST['salario'];


    $query = $con->prepare("UPDATE vacantes SET posicion=?, anos_experiencia=?, conocimientos=?, modalidad=?, zona_trabajo=?, horario=?, salario=? WHERE id_vacante=?");
    $resultado = $query->execute(array($posicion, $anos_experiencia, $conocimientos, $modalidad, $zona_trabajo, $horario, $salario, $id_vacante));

    if ($resultado) {
        $correcto = true;
    }
} else {
        $posicion = $_POST['posicion'];
        $anos_experiencia = $_POST['anos_experiencia'];
        $conocimientos= $_POST['conocimientos'];
        $modalidad = $_POST['modalidad'];
        $zona_trabajo = $_POST['zona_trabajo'];
        $horario = $_POST['horario'];
        $salario = $_POST['salario'];

    $query = $con->prepare("INSERT INTO vacantes (posicion, anos_experiencia, conocimientos, modalidad, zona_trabajo, horario, salario) VALUES (:pos, :anos, :con, :mod, :zon, :hor, :sal)");
    $resultado = $query->execute(array('pos' => $posicion, 'anos' => $anos_experiencia, 'con' => $conocimientos, 'mod' => $modalidad, 'zon'=>$zona_trabajo, 'hor'=>$horario, 'sal'=>$salario));

    if ($resultado) {
        $correcto = true;
        echo $con->lastInsertId();
    }
}
?>