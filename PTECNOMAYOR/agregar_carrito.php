
<?php

session_start();

require_once "conexion.php";

header("Content-Type: application/json; charset=utf-8");

// =====================================
// VERIFICAR SESION
// =====================================

if (!isset($_SESSION["idUsuario"])) {

    http_response_code(401);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Debes iniciar sesión para agregar cursos."
    ]);

    exit();

}

// =====================================
// VERIFICAR METODO POST
// =====================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Método no permitido."
    ]);

    exit();

}

// =====================================
// RECIBIR ID DEL CURSO
// =====================================

$datos = json_decode(file_get_contents("php://input"), true);

$idCatalogo = filter_var(
    $datos["idCatalogo"] ?? null,
    FILTER_VALIDATE_INT
);

if ($idCatalogo === false || $idCatalogo === null || $idCatalogo < 1) {

    http_response_code(400);

    echo json_encode([
        "exito" => false,
        "mensaje" => "ID de curso no válido."
    ]);

    exit();

}

// =====================================
// OBTENER CURSO DEL CATALOGO
// =====================================

$sql = "SELECT idCatalogo, producto, costo, duracion
        FROM catalogo
        WHERE idCatalogo = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Error al consultar el catálogo."
    ]);

    exit();

}

$stmt->bind_param("i", $idCatalogo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows !== 1) {

    http_response_code(404);

    echo json_encode([
        "exito" => false,
        "mensaje" => "El curso seleccionado no existe."
    ]);

    $stmt->close();
    $conexion->close();

    exit();

}

$curso = $resultado->fetch_assoc();

$stmt->close();

// =====================================
// OBTENER DATOS DEL CURSO
// =====================================

$producto = $curso["producto"];
$precio = (float)$curso["costo"];
$duracion = $curso["duracion"];

$idUsuario = (int)$_SESSION["idUsuario"];

$cantidad = 1;
$subtotal = $precio;

// =====================================
// EVITAR CURSOS DUPLICADOS
// =====================================

$sql = "SELECT idCarrito
        FROM Carrito
        WHERE idUsuario = ? AND idCatalogo = ?
        LIMIT 1";

$stmt = $conexion->prepare($sql);

if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Error al verificar el carrito."
    ]);

    $conexion->close();

    exit();

}

$stmt->bind_param("ii", $idUsuario, $idCatalogo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    http_response_code(409);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Este curso ya se encuentra en tu carrito."
    ]);

    $stmt->close();
    $conexion->close();

    exit();

}

$stmt->close();

// =====================================
// INSERTAR EN CARRITO
// =====================================

$sql = "INSERT INTO Carrito
        (idCatalogo, producto, precio, cantidad,
         subtotal, duracion, idUsuario)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "exito" => false,
        "mensaje" => "Error al preparar el registro."
    ]);

    $conexion->close();

    exit();

}

$stmt->bind_param(
    "isdisdi",
    $idCatalogo,
    $producto,
    $precio,
    $cantidad,
    $subtotal,
    $duracion,
    $idUsuario
);

// =====================================
// GUARDAR Y RESPONDER
// =====================================

if ($stmt->execute()) {

    $idCarrito = $conexion->insert_id;

    // Contar cursos del usuario

    $consulta = $conexion->prepare(
        "SELECT COUNT(*) AS total
         FROM Carrito
         WHERE idUsuario = ?"
    );

    $consulta->bind_param("i", $idUsuario);
    $consulta->execute();

    $datosTotal = $consulta->get_result()->fetch_assoc();

    echo json_encode([
        "exito" => true,
        "mensaje" => "Curso agregado correctamente.",
        "idCarrito" => $idCarrito,
        "producto" => $producto,
        "precio" => $precio,
        "duracion" => $duracion,
        "total" => (int)$datosTotal["total"]
    ]);

    $consulta->close();

} else {

    http_response_code(500);

    echo json_encode([
        "exito" => false,
        "mensaje" => "No se pudo guardar el curso."
    ]);

}

$stmt->close();
$conexion->close();

?>
