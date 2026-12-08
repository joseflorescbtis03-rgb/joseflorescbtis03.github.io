
<?php
header("Content-Type: application/json; charset=utf-8");

include("conexion.php");

$datos = json_decode(file_get_contents("php://input"), true);

$idCatalogo = intval($datos["idCatalogo"] ?? 0);

if ($idCatalogo <= 0) {
    echo json_encode([
        "exito" => false,
        "mensaje" => "ID no válido."
    ]);
    exit;
}

$sql = "SELECT idCatalogo, producto, costo, duracion
        FROM Catalogo
        WHERE idCatalogo = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idCatalogo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $producto = $resultado->fetch_assoc();

    echo json_encode([
        "exito" => true,
        "idCatalogo" => $producto["idCatalogo"],
        "producto" => $producto["producto"],
        "costo" => $producto["costo"],
        "duracion" => $producto["duracion"]
    ]);

} else {

    echo json_encode([
        "exito" => false,
        "mensaje" => "No se encontró ningún curso con ese ID."
    ]);

}

$stmt->close();
$conexion->close();
?>
