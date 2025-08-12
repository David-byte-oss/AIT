<?php

require 'config/conexion.php';
$db = new Database();
$con = $db->conectar();

if(isset($_POST['id_vacante'])){
    // Recibir el dato enviado por AJAX
    $id_vacante= $_POST['id_vacante'];

    // Realizar alguna operación con el dato recibido (en este caso, simplemente mostrarlo)
    // echo "Dato recibido: " . $id_vacante;
} else {
    // Si no se reciben datos por POST, enviar un mensaje de error
    echo "No se recibieron datos.";
}
// echo $id_vacante;

$query = $con->prepare("SELECT id_vacante, posicion, anos_experiencia, conocimientos, modalidad, zona_trabajo, horario, salario FROM vacantes WHERE id_vacante = :id ");
$query->execute(['id' => $id_vacante]);
$num = $query->rowCount();
if ($num > 0) {
    $row = $query->fetch(PDO::FETCH_ASSOC);
    // $array = json_decode(json_encode($row), true);
    // return json_encode($row)
    // echo json_encode($row);
    echo (json_encode($row));
} else {
    echo "fallo la consulta";
}

?>