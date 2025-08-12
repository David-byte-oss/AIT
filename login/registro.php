<?php
 require 'config/conexion.php';
 // Establecer la conexión a la base de datos
 $db = new Database();
 $con = $db->conectar();
    try {
        //recibe los datos del formulario de registro via POST
        $nombre = $_POST['usuario'];
        $correo= $_POST['correo'];
        $pass = $_POST['password'];
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

        // Preparar la consulta para insertar un nuevo usuario
        $query = $con->prepare("INSERT INTO usuarios (usuario, correo, contrasena) VALUES (:usuario, :correo, :con)");

        // Asignar los valores a los parámetros de la consulta
        $resultado = $query->execute(array('usuario' => $nombre, 'correo' => $correo, 'con' => $hashed_password));

        // Ejecutar la consulta
        if ($resultado) {
            $correcto = true;
            echo "Usuario registrado exitosamente";
            echo $con->lastInsertId();
        }

    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
?>