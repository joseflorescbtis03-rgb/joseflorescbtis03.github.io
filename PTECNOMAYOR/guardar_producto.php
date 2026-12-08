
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

// Verificar método POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "exito" => false,
        "mensaje" => "Método no permitido."
    ]);
    exit;
}

// Recibir los datos
$datos = json_decode(file_get_contents("php://input"), true);

$producto = trim($datos["producto"] ?? "");
$precio = filter_var($datos["precio"] ?? null, FILTER_VALIDATE_INT);
$cantidad = filter_var($datos["cantidad"] ?? null, FILTER_VALIDATE_INT);

// Validar información
if (
    $producto === "" ||
    strlen($producto) > 100 ||
    $precio === false || $precio === null || $precio < 0 ||
    $cantidad === false || $cantidad === null || $cantidad < 1
) {
    http_response_code(400);
    echo json_encode([
        "exito" => false,
        "mensaje" => "Verifica los datos del producto."
    ]);
    exit;
}

// Calcular subtotal
$subtotal = $precio * $cantidad;
$idUsuario = $_SESSION["idUsuario"];

// Insertar en Carrito
$sql = "INSERT INTO Carrito
        (producto, precio, cantidad, subtotal, idUsuario)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "siiii",
    $producto,
    $precio,
    $cantidad,
    $subtotal,
    $idUsuario
);

if ($stmt->execute()) {

    $idCarrito = $conexion->insert_id;

    echo json_encode([
        "exito" => true,
        "mensaje" => "Producto guardado correctamente.",
        "idCarrito" => $idCarrito
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Error al guardar el producto."
    ]);

}

$stmt->close();
$conexion->close();
?>
