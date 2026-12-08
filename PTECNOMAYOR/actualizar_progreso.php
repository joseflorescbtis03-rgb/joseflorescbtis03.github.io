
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

$idUsuario = $_SESSION["idUsuario"];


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
// RECIBIR DATOS
// =====================================

$datos = json_decode(file_get_contents("php://input"), true);

if (!is_array($datos)) {

    responder(400, [
        "exito" => false,
        "mensaje" => "Datos incorrectos."
    ]);

}

$idCarrito = intval($datos["idCarrito"] ?? 0);

if ($idCarrito <= 0) {

    responder(400, [
        "exito" => false,
        "mensaje" => "Identificador de curso inválido."
    ]);

}


// =====================================
// RECIBIR LAS CINCO ACTIVIDADES
// =====================================

$actividades = [];

for ($i = 1; $i <= 5; $i++) {

    $valor = $datos["actividad" . $i] ?? null;

    if (!in_array($valor, [0, 1, "0", "1"], true)) {

        responder(400, [
            "exito" => false,
            "mensaje" => "Una actividad tiene un valor incorrecto."
        ]);

    }

    $actividades[] = intval($valor);

}


// =====================================
// CALCULAR PORCENTAJE
// =====================================

$completadas = array_sum($actividades);

$porcentaje = ($completadas / 5) * 100;


// =====================================
// VERIFICAR QUE EL CURSO PERTENEZCA
// AL USUARIO Y ESTE CONFIRMADO
// =====================================

$sql = "SELECT idCarrito
        FROM Carrito
        WHERE idCarrito = ?
        AND idUsuario = ?
        AND estado = 'confirmado'";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("ii", $idCarrito, $idUsuario);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {

    responder(404, [
        "exito" => false,
        "mensaje" => "No se encontró el curso confirmado."
    ]);

}

$stmt->close();


// =====================================
// ACTUALIZAR PROGRESO
// =====================================

$sql = "UPDATE Progreso
        SET actividad1 = ?,
            actividad2 = ?,
            actividad3 = ?,
            actividad4 = ?,
            actividad5 = ?,
            porcentaje = ?
        WHERE idCarrito = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "iiiiidi",
    $actividades[0],
    $actividades[1],
    $actividades[2],
    $actividades[3],
    $actividades[4],
    $porcentaje,
    $idCarrito
);

if (!$stmt->execute()) {

    responder(500, [
        "exito" => false,
        "mensaje" => "No se pudo actualizar el progreso."
    ]);

}

if ($stmt->affected_rows === 0) {

    // Comprobar que el registro exista aunque no haya cambiado.
    $stmt->close();

    $consulta = $conexion->prepare(
        "SELECT idProgreso FROM Progreso WHERE idCarrito = ?"
    );

    $consulta->bind_param("i", $idCarrito);
    $consulta->execute();

    $existe = $consulta->get_result()->num_rows > 0;

    $consulta->close();

    if (!$existe) {

        responder(404, [
            "exito" => false,
            "mensaje" => "No existe un registro de progreso para este curso."
        ]);

    }

} else {

    $stmt->close();

}


// =====================================
// RESPUESTA
// =====================================

responder(200, [

    "exito" => true,

    "mensaje" => "Progreso actualizado correctamente.",

    "porcentaje" => $porcentaje

]);

?>
