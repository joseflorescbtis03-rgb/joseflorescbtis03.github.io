
<?php
session_start();

require_once "conexion.php";

header("Content-Type: application/json; charset=utf-8");

// Verificar que sea administrador
if (
    !isset($_SESSION["idUsuario"]) ||
    !isset($_SESSION["tipoUsuario"]) ||
    $_SESSION["tipoUsuario"] !== "administrador"
) {
    http_response_code(403);
    echo json_encode([
        "exito" => false,
        "mensaje" => "No tienes permiso para realizar esta acción."
    ]);
    exit;
}

// Recibir ID
$datos = json_decode(file_get_contents("php://input"), true);

$idCarrito = filter_var(
    $datos["idCarrito"] ?? null,
    FILTER_VALIDATE_INT
);

// Validar ID
if ($idCarrito === false || $idCarrito === null || $idCarrito < 1) {
    http_response_code(400);
    echo json_encode([
        "exito" => false,
        "mensaje" => "El ID del producto no es válido."
    ]);
    exit;
}

// Eliminar registro
$sql = "DELETE FROM Carrito WHERE idCarrito = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idCarrito);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {

        echo json_encode([
            "exito" => true,
            "mensaje" => "Producto eliminado correctamente."
        ]);

    } else {

        http_response_code(404);

        echo json_encode([
            "exito" => false,
            "mensaje" => "No se encontró el producto para eliminar."
        ]);

    }

} else {

    http_response_code(500);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Ocurrió un error al eliminar el producto."
    ]);

}

$stmt->close();
$conexion->close();
?>
