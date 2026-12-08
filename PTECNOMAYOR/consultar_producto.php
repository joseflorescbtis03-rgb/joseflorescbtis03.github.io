
<?php
session_start();

require_once "conexion.php";

header("Content-Type: application/json; charset=utf-8");

// Verificar administrador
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

// Consultar producto
$sql = "SELECT idCarrito, producto, precio, cantidad, subtotal
        FROM Carrito
        WHERE idCarrito = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idCarrito);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $producto = $resultado->fetch_assoc();

    echo json_encode([
        "exito" => true,
        "idCarrito" => $producto["idCarrito"],
        "producto" => $producto["producto"],
        "precio" => $producto["precio"],
        "cantidad" => $producto["cantidad"],
        "subtotal" => $producto["subtotal"]
    ]);

} else {

    http_response_code(404);

    echo json_encode([
        "exito" => false,
        "mensaje" => "No se encontró ningún producto con ese ID."
    ]);

}

$stmt->close();
$conexion->close();
?>
