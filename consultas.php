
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

// Recibir búsqueda
$datos = json_decode(file_get_contents("php://input"), true);

$busqueda = trim($datos["busqueda"] ?? "");

// Validar búsqueda
if ($busqueda === "") {
    http_response_code(400);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Escribe algo para realizar la búsqueda."
    ]);

    exit;
}

// Preparar búsqueda por producto y duración
$texto = "%" . $busqueda . "%";

if (ctype_digit($busqueda)) {

    // Si es numérico, también buscar por ID de usuario
    $idUsuario = (int)$busqueda;

    $sql = "SELECT *
            FROM Carrito
            WHERE producto LIKE ?
            OR duracion LIKE ?
            OR idUsuario = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssi", $texto, $texto, $idUsuario);

} else {

    // Buscar por nombre de producto o duración
    $sql = "SELECT *
            FROM Carrito
            WHERE producto LIKE ?
            OR duracion LIKE ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $texto, $texto);

}

// Ejecutar consulta
$stmt->execute();

$resultado = $stmt->get_result();

$registros = [];

while ($fila = $resultado->fetch_assoc()) {
    $registros[] = $fila;
}

// Responder resultados
echo json_encode([
    "exito" => true,
    "mensaje" => "Consulta realizada correctamente.",
    "registros" => $registros
], JSON_UNESCAPED_UNICODE);

$stmt->close();
$conexion->close();

?>
