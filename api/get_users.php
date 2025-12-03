<?php
header("Content-Type: application/json");

// Conexion a la BD
$conn = include("../config/database.php");

// Verificar metodo
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    echo json_encode([
        "status"  => "error",
        "message" => "Metodo no permitido. Usa GET."
    ]);
    exit;
}

// Consultar usuarios
$query = "SELECT id, username, nombre, apellidos, celular FROM users";
$result = $conn->query($query);

$usuarios = [];

while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}

// Respuesta
echo json_encode([
    "status" => "Todo salio bien",
    "data"   => $usuarios
]);
?>
