<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Conectar a la base de datos
include("conexion.php");

// Recibir JSON desde React
$input = json_decode(file_get_contents("php://input"), true);

$correo     = $input["correo"]      ?? null;
$contrasena = $input["contrasena"]  ?? null;
$direccion  = $input["direccion"]   ?? null;
$cc         = $input["cc"]          ?? null;
$telefono   = $input["telefono"]    ?? null;
$nombre     = $input["nombre"]      ?? null;
$ciudad     = $input["ciudad"]      ?? null;

// Validación de campos obligatorios
if (!$correo || !$contrasena) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Correo y contraseña son obligatorios."
    ]);
    exit;
}

// Verificar si el correo ya existe
$stmt = $conexion->prepare("SELECT ID_CL FROM CLIENTE WHERE MAIL_CL = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "El correo ya está registrado."
    ]);
    exit;
}

// Encriptar contraseña
$hash = password_hash($contrasena, PASSWORD_DEFAULT);

// Insertar usuario
$stmt = $conexion->prepare("
    INSERT INTO CLIENTE (MAIL_CL, CONTR_CL, DIR_CL, CC_CL, TEL_CL, NOM_CL, CIU_CL)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssssss",
    $correo,
    $hash,
    $direccion,
    $cc,
    $telefono,
    $nombre,
    $ciudad
);

if ($stmt->execute()) {
    echo json_encode([
        "ok" => true,
        "mensaje" => "Usuario registrado correctamente.",
        "id_cliente" => $conexion->insert_id
    ]);
} else {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Error al registrar usuario: " . $stmt->error
    ]);
}

exit;
