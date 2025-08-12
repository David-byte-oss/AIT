<?php 
session_start(); 
include "config/conexion.php";

$db = new Database();
$con = $db->conectar();

try {
    $nombre = $_POST['usuario'];
    $pass = $_POST['password'];

    if (empty($nombre) || empty($pass)) {
        echo "Todos los campos son requeridos";
        exit;
    }

    $query = $con->prepare("SELECT * FROM usuarios WHERE usuario = :usuario ");
    $query->execute(['usuario' => $nombre]);
    $row = $query->fetch(PDO::FETCH_ASSOC); 

    if ($row && password_verify($pass, $row['contrasena'])) {
        $_SESSION["usuario"] = $nombre;
        header("Location: home.php");
        exit;
    } else {
        header("Location: index.html");
        exit;
    }

} catch(PDOException $error) {
    // Muestra mensaje de error para depuración (puedes comentar esto en producción)
    echo "Error en el servidor: " . $error->getMessage();
    exit;
}
?>
