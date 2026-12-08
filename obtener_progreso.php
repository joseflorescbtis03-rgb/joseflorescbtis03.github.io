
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
// CONSULTAR CURSOS CONFIRMADOS
// =====================================

$sql = "SELECT
            p.idProgreso,
            p.idCarrito,
            c.producto,
            c.duracion,
            c.cantidad,
            p.actividad1,
            p.actividad2,
            p.actividad3,
            p.actividad4,
            p.actividad5,
            p.porcentaje

        FROM Progreso p

        INNER JOIN Carrito c
        ON p.idCarrito = c.idCarrito

        WHERE c.idUsuario = ?
        AND c.estado = 'confirmado'

        ORDER BY p.idProgreso DESC";


$stmt = $conexion->prepare($sql);

if (!$stmt) {

    responder(500, [
        "exito" => false,
        "mensaje" => "Error al preparar la consulta."
    ]);

}

$stmt->bind_param("i", $idUsuario);

if (!$stmt->execute()) {

    responder(500, [
        "exito" => false,
        "mensaje" => "No se pudieron consultar los cursos."
    ]);

}

$resultado = $stmt->get_result();

$cursos = [];

while ($fila = $resultado->fetch_assoc()) {

    $fila["cantidad"] = (int)$fila["cantidad"];

    $fila["actividad1"] = (int)$fila["actividad1"];
    $fila["actividad2"] = (int)$fila["actividad2"];
    $fila["actividad3"] = (int)$fila["actividad3"];
    $fila["actividad4"] = (int)$fila["actividad4"];
    $fila["actividad5"] = (int)$fila["actividad5"];

    $fila["porcentaje"] = (float)$fila["porcentaje"];

    $cursos[] = $fila;

}

$stmt->close();


// =====================================
// RESPUESTA
// =====================================

responder(200, [

    "exito" => true,

    "total" => count($cursos),

    "cursos" => $cursos

]);

?>
