<?php 

session_start();
session_unset();
session_destroy();

// Opcional: borrar la cookie de sesión
if (ini_get("session.use_cookies")) {
    setcookie(session_name(), '', time() - 42000, '/');
}

header("Location: index.html");
exit;
?>