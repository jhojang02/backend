<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "OPTIONS") {
    http_response_code(200);
    exit();
}

include("conexion.php");


$input = json_decode(file_get_contents("php://input"), true);

$id_cliente = $input["id_cliente"] ?? null;
$productos = $input["productos"] ?? [];

if (!$id_cliente || empty($productos)) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Faltan datos: id_cliente o productos."
    ]);
    exit;
}

$del = $conexion->prepare("DELETE FROM CARRITO_COMPRA WHERE ID_CL = ?");
$del->bind_param("i", $id_cliente);
$del->execute();

$stmt = $conexion->prepare(
  "INSERT INTO CARRITO_COMPRA (COD_PRODCT, NOM_PRODCT, CANTIDAD, ID_CL)
   VALUES (?, ?, ?, ?)"
);

foreach ($productos as $prod) {
    $codigo = $prod["COD_PRODCT"];
    $nombre = $prod["NOM_PRODCT"];
    $cantidad = $prod["CANTIDAD"];

    $stmt->bind_param("isii", $codigo, $nombre, $cantidad, $id_cliente);
    $stmt->execute();
}

echo json_encode([
    "ok" => true,
    "mensaje" => "Carrito guardado correctamente."
]);
exit;
?>
