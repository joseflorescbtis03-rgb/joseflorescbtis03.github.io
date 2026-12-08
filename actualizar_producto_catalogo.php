
<?php
header("Content-Type: application/json; charset=utf-8");

include("conexion.php");

$datos = json_decode(file_get_contents("php://input"), true);

$idCatalogo = intval($datos["idCatalogo"] ?? 0);
$producto = trim($datos["producto"] ?? "");
$costo = $datos["costo"] ?? "";
$duracion = trim($datos["duracion"] ?? "");

if (
    $idCatalogo <= 0 ||
    $producto === "" ||
    !is_numeric($costo) ||
    $costo < 0 ||
    $duracion === ""
) {
    echo json_encode([
        "exito" => false,
        "mensaje" => "Verifica que todos los campos sean correctos."
    ]);
    exit;
}

// Comprobar que el curso exista
$buscar = $conexion->prepare(
    "SELECT idCatalogo FROM Catalogo WHERE idCatalogo = ?"
);

$buscar->bind_param("i", $idCatalogo);
$buscar->execute();

$resultado = $buscar->get_result();

if ($resultado->num_rows === 0) {

    echo json_encode([
        "exito" => false,
        "mensaje" => "El curso que intentas actualizar no existe."
    ]);

    $buscar->close();
    $conexion->close();
    exit;
}

$buscar->close();

// Actualizar información
$sql = "UPDATE Catalogo
        SET producto = ?, costo = ?, duracion = ?
        WHERE idCatalogo = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "sdsi",
    $producto,
    $costo,
    $duracion,
    $idCatalogo
);

if ($stmt->execute()) {

    echo json_encode([
        "exito" => true,
        "mensaje" => "¡Curso actualizado correctamente!"
    ]);

} else {

    echo json_encode([
        "exito" => false,
        "mensaje" => "Error al actualizar el curso."
    ]);

}

$stmt->close();
$conexion->close();
?>
