
<?php

session_start();

require_once "conexion.php";

header("Content-Type: application/json; charset=utf-8");

// =====================================
// FUNCION PARA RESPONDER
// =====================================

function responder($codigo, $datos) {

    http_response_code($codigo);

    echo json_encode(
        $datos,
        JSON_UNESCAPED_UNICODE
    );

    exit();

}

// =====================================
// VERIFICAR SESION
// =====================================

if (!isset($_SESSION["idUsuario"])) {

    responder(401, [
        "exito" => false,
        "mensaje" => "Debes iniciar sesión."
    ]);

}

$idUsuario = (int)$_SESSION["idUsuario"];

// =====================================
// CONSULTAR CARRITO - GET
// SOLO CURSOS PENDIENTES
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $sql = "SELECT
                idCarrito,
                idCatalogo,
                producto,
                precio,
                cantidad,
                subtotal,
                duracion
            FROM Carrito
            WHERE idUsuario = ?
            AND estado = 'pendiente'
            ORDER BY idCarrito DESC";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        responder(500, [
            "exito" => false,
            "mensaje" => "Error al consultar el carrito."
        ]);
    }

    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $carrito = [];
    $totalUnidades = 0;
    $totalPagar = 0;

    while ($item = $resultado->fetch_assoc()) {

        $item["idCarrito"] = (int)$item["idCarrito"];

        $item["idCatalogo"] = $item["idCatalogo"] === null
            ? null
            : (int)$item["idCatalogo"];

        $item["precio"] = (float)$item["precio"];
        $item["cantidad"] = (int)$item["cantidad"];
        $item["subtotal"] = (float)$item["subtotal"];

        $carrito[] = $item;

        $totalUnidades += $item["cantidad"];
        $totalPagar += $item["subtotal"];

    }

    $stmt->close();
    $conexion->close();

    responder(200, [
        "exito" => true,
        "items" => $carrito,
        "total" => $totalUnidades,
        "cantidadCursos" => count($carrito),
        "subtotalTotal" => $totalPagar
    ]);

}

// =====================================
// VERIFICAR METODO POST
// =====================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    responder(405, [
        "exito" => false,
        "mensaje" => "Método no permitido."
    ]);

}

// =====================================
// RECIBIR DATOS JSON
// =====================================

$datos = json_decode(
    file_get_contents("php://input"),
    true
);

if (!is_array($datos)) {

    responder(400, [
        "exito" => false,
        "mensaje" => "Los datos enviados no son válidos."
    ]);

}

$accion = $datos["accion"] ?? "";

// =====================================
// ACCION 1: CONFIRMAR INSCRIPCION
// =====================================

if ($accion === "confirmar") {

    $conexion->begin_transaction();

    try {

        // Comprobar que existan cursos pendientes

        $sql = "SELECT COUNT(*) AS cantidad
                FROM Carrito
                WHERE idUsuario = ?
                AND estado = 'pendiente'";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();

        $resultado = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ((int)$resultado["cantidad"] === 0) {

            $conexion->rollback();

            responder(400, [
                "exito" => false,
                "mensaje" => "No tienes cursos pendientes de inscripción."
            ]);

        }

        // Cambiar el estado de los cursos

        $sql = "UPDATE Carrito
                SET estado = 'confirmado'
                WHERE idUsuario = ?
                AND estado = 'pendiente'";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();
        $stmt->close();

        // Crear un registro de progreso por cada curso confirmado

        $sql = "INSERT IGNORE INTO Progreso (idCarrito)
                SELECT idCarrito
                FROM Carrito
                WHERE idUsuario = ?
                AND estado = 'confirmado'";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();
        $stmt->close();

        $conexion->commit();

        $conexion->close();

        responder(200, [
            "exito" => true,
            "mensaje" => "¡Tu inscripción se confirmó correctamente! Ya puedes consultar tus cursos en Mi progreso."
        ]);

    } catch (Exception $e) {

        $conexion->rollback();

        responder(500, [
            "exito" => false,
            "mensaje" => "Ocurrió un error al confirmar tu inscripción."
        ]);

    }

}

// =====================================
// ACCION 2: AGREGAR CURSO
// =====================================

if ($accion === "agregar") {

    $idCatalogo = filter_var(
        $datos["idCatalogo"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $idCatalogo === false ||
        $idCatalogo === null ||
        $idCatalogo < 1
    ) {

        responder(400, [
            "exito" => false,
            "mensaje" => "ID del curso no válido."
        ]);

    }

    // Comprobar si el usuario ya está inscrito

    $sql = "SELECT idCarrito
            FROM Carrito
            WHERE idUsuario = ?
            AND idCatalogo = ?
            AND estado = 'confirmado'";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ii", $idUsuario, $idCatalogo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $stmt->close();

        responder(400, [
            "exito" => false,
            "mensaje" => "Ya estás inscrito en este curso."
        ]);

    }

    $stmt->close();

    // Buscar el curso en catalogo

    $sql = "SELECT producto, costo, duracion
            FROM catalogo
            WHERE idCatalogo = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $idCatalogo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {

        responder(404, [
            "exito" => false,
            "mensaje" => "El curso no existe en el catálogo."
        ]);

    }

    $curso = $resultado->fetch_assoc();

    $stmt->close();

    $producto = $curso["producto"];
    $precio = (int)$curso["costo"];
    $duracion = $curso["duracion"];

    $subtotalInicial = $precio;

    // Insertar o incrementar cantidad

    $sql = "INSERT INTO Carrito
            (
                idCatalogo,
                producto,
                precio,
                cantidad,
                subtotal,
                duracion,
                idUsuario
            )
            VALUES (?, ?, ?, 1, ?, ?, ?)

            ON DUPLICATE KEY UPDATE
                producto = VALUES(producto),
                precio = VALUES(precio),
                duracion = VALUES(duracion),
                cantidad = cantidad + 1,
                subtotal = precio * cantidad";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {

        responder(500, [
            "exito" => false,
            "mensaje" => "Error al preparar el registro."
        ]);

    }

    $stmt->bind_param(
        "isiisi",
        $idCatalogo,
        $producto,
        $precio,
        $subtotalInicial,
        $duracion,
        $idUsuario
    );

    if (!$stmt->execute()) {

        responder(500, [
            "exito" => false,
            "mensaje" => "No se pudo agregar el curso."
        ]);

    }

    $stmt->close();

    // Consultar cantidad y subtotal actuales

    $sql = "SELECT idCarrito, cantidad, subtotal
            FROM Carrito
            WHERE idUsuario = ?
            AND idCatalogo = ?
            AND estado = 'pendiente'";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ii", $idUsuario, $idCatalogo);
    $stmt->execute();

    $registro = $stmt->get_result()->fetch_assoc();

    $stmt->close();
    $conexion->close();

    responder(200, [
        "exito" => true,
        "mensaje" => "Curso agregado correctamente.",
        "idCarrito" => (int)$registro["idCarrito"],
        "producto" => $producto,
        "cantidad" => (int)$registro["cantidad"],
        "subtotal" => (float)$registro["subtotal"]
    ]);

}

// =====================================
// ACCION 3: ACTUALIZAR CANTIDAD
// =====================================

if ($accion === "actualizar") {

    $idCarrito = filter_var(
        $datos["idCarrito"] ?? null,
        FILTER_VALIDATE_INT
    );

    $cantidad = filter_var(
        $datos["cantidad"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $idCarrito === false ||
        $idCarrito === null ||
        $idCarrito < 1 ||
        $cantidad === false ||
        $cantidad === null ||
        $cantidad < 1 ||
        $cantidad > 99
    ) {

        responder(400, [
            "exito" => false,
            "mensaje" => "Cantidad o identificador incorrecto."
        ]);

    }

    $sql = "UPDATE Carrito
            SET cantidad = ?,
                subtotal = precio * ?
            WHERE idCarrito = ?
            AND idUsuario = ?
            AND estado = 'pendiente'";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "iiii",
        $cantidad,
        $cantidad,
        $idCarrito,
        $idUsuario
    );

    $stmt->execute();

    if ($stmt->affected_rows === 0) {

        $stmt->close();

        responder(404, [
            "exito" => false,
            "mensaje" => "No se encontró el producto pendiente o la cantidad no cambió."
        ]);

    }

    $stmt->close();
    $conexion->close();

    responder(200, [
        "exito" => true,
        "mensaje" => "Cantidad actualizada correctamente."
    ]);

}

// =====================================
// ACCION 4: ELIMINAR PRODUCTO
// =====================================

if ($accion === "eliminar") {

    $idCarrito = filter_var(
        $datos["idCarrito"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $idCarrito === false ||
        $idCarrito === null ||
        $idCarrito < 1
    ) {

        responder(400, [
            "exito" => false,
            "mensaje" => "ID de carrito no válido."
        ]);

    }

    $sql = "DELETE FROM Carrito
            WHERE idCarrito = ?
            AND idUsuario = ?
            AND estado = 'pendiente'";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ii",
        $idCarrito,
        $idUsuario
    );

    $stmt->execute();

    if ($stmt->affected_rows === 0) {

        $stmt->close();

        responder(404, [
            "exito" => false,
            "mensaje" => "No se encontró el producto pendiente."
        ]);

    }

    $stmt->close();
    $conexion->close();

    responder(200, [
        "exito" => true,
        "mensaje" => "Producto eliminado correctamente."
    ]);

}

// =====================================
// ACCION NO RECONOCIDA
// =====================================

responder(400, [
    "exito" => false,
    "mensaje" => "La acción solicitada no existe."
]);

?>
