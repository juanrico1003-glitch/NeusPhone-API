<?php
header("Content-Type: application/json");

// Importar conexion
$conn = include("../config/database.php");

// Intentar recibir JSON
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    $data = $_POST;
}

// Recibir datos
$username = $data["usuario"] ?? null;
$password = $data["password"] ?? null;

// Validar datos
if (!$username || !$password) {
    echo json_encode([
        "status" => "error",
        "message" => "Faltan datos"
    ]);
    exit;
}

// Buscar usuario en la base de datos
$stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Validar existencia
if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Error en la autenticacion"
    ]);
    exit;
}

$user = $result->fetch_assoc();

// Verificar contraseña
if (password_verify($password, $user["password"])) {
    echo json_encode([
        "status" => "Todo salio bien",
        "message" => "Autenticacion satisfactoria"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Error en la autenticacion"
    ]);
}
?>
