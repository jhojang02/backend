<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include("conexion.php");

// Recibir datos desde React (JSON)
$input = json_decode(file_get_contents("php://input"), true);

$correo     = $input["correo"]      ?? null;
$contrasena = $input["contrasena"]  ?? null;

if (!$correo || !$contrasena) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Debes enviar correo y contraseña."
    ]);
    exit;
}

// Buscar usuario por correo
$stmt = $conexion->prepare("SELECT ID_CL, MAIL_CL, CONTR_CL, NOM_CL FROM CLIENTE WHERE MAIL_CL = ?");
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

$usuario = $resultado->fetch_assoc();

// Verificar contraseña (hash)
if (!password_verify($contrasena, $usuario["CONTR_CL"])) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Contraseña incorrecta."
    ]);
    exit;
}

// Login exitoso
echo json_encode([
    "ok" => true,
    "mensaje" => "Inicio de sesión exitoso.",
    "id_cliente" => $usuario["ID_CL"],
    "nombre" => $usuario["NOM_CL"]
]);
exit;
