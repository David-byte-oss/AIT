<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Allow: GET, POST, OPTIONS, PUT, DELETE");

require 'config/conexion.php';

$db = new Database();
$con = $db->conectar();

$zona = $_POST['zona'];
$pattern = '%' . $zona . '%';

$sql = 'SELECT id_vacante, posicion, anos_experiencia, conocimientos,modalidad,zona_trabajo,horario,salario FROM vacantes WHERE zona_trabajo LIKE :pattern';
$statement = $con->prepare($sql);
$statement->execute([':pattern' => $pattern]);
$resultado = $statement->fetchAll(PDO::FETCH_ASSOC);
print_r (json_encode($resultado));
// print_r ($zona);
// $comando = $con->prepare("SELECT id_vacante, posicion, anos_experiencia, conocimientos,modalidad,zona_trabajo,horario,salario FROM vacantes WHERE zona_trabajo LIKE '%:zona%' " );
// $comando->execute(['zona' => $zona]);
// $resultado = $comando->fetchAll(PDO::FETCH_ASSOC);
// print_r (json_encode($resultado));
?>