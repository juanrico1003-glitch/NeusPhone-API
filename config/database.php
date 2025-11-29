<?php
// Conexión a MySQL usando mysql
$host = "localhost";
$user = "root";
$pass = "";
$db   = "neusphone";

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode([
        "status" => "error",
        "message" => "Error al conectar con la base de datos"
    ]));
}

return $conn;
?>
