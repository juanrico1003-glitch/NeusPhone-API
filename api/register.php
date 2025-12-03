<?php
header("Content-Type: application/json");

// Conexion
$conn = include("../config/database.php");

// Intentar recibir JSON
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    $data = $_POST;
}

// Recibir datos
$username  = $data["usuario"]  ?? null;
$password  = $data["password"]  ?? null;
$nombre    = $data["nombre"]    ?? null;
$apellidos = $data["apellidos"] ?? null;
$celular   = $data["celular"]   ?? null;

// Validar datos
if (!$username || !$password || !$nombre || !$apellidos || !$celular) {
    echo json_encode([
        "status"  => "error",
        "message" => "Todos los campos son obligatorios"
    ]);
    exit;
}

// Encriptar contraseña
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insertar
$stmt = $conn->prepare("INSERT INTO users (username, password, nombre, apellidos, celular) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $username, $hashed, $nombre, $apellidos, $celular);

if ($stmt->execute()) {
    echo json_encode([
        "status"  => "Todo salio bien",
        "message" => "Usuario registrado correctamente"
    ]);
} else {
    echo json_encode([
        "status"  => "error",
        "message" => "El nombre de usuario ya esta en uso"
    ]);
}
?>
