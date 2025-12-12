<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include("conexion.php");

// Recibir datos desde React
$input = json_decode(file_get_contents("php://input"), true);

$correo = $input["correo"] ?? null;
$nuevaContra = $input["contrasena"] ?? null;

if (!$correo || !$nuevaContra) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Faltan datos."
    ]);
    exit;
}

// Verificar que el usuario exista
$stmt = $conexion->prepare("SELECT ID_CL FROM CLIENTE WHERE MAIL_CL = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "El usuario no existe."
    ]);
    exit;
}

// Crear nuevo hash
$hash = password_hash($nuevaContra, PASSWORD_BCRYPT);

// Actualizar contraseña
$update = $conexion->prepare("UPDATE CLIENTE SET CONTR_CL = ? WHERE MAIL_CL = ?");
$update->bind_param("ss", $hash, $correo);

if ($update->execute()) {
    echo json_encode([
        "ok" => true,
        "mensaje" => "Contraseña actualizada correctamente."
    ]);
} else {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Error al actualizar la contraseña."
    ]);
}

exit;
?>
