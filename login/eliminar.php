<?php

require 'config/conexion.php';

$db = new Database();
$con = $db->conectar();

$id_vacante = $_POST['id_vacante'];
// echo $id_vacante;
$query = $con->prepare("DELETE FROM vacantes WHERE id_vacante=?");
$query->execute([$id_vacante]);
$numElimina = $query->rowCount();
if ($numElimina == 1) {
    echo "Registro eliminado con exito";
}

?>