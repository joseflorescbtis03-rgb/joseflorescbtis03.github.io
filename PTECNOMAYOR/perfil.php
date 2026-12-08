
<?php
session_start();

require_once "conexion.php";

header("Content-Type: application/json; charset=utf-8");

// Verificar sesión
if (!isset($_SESSION["idUsuario"])) {
    http_response_code(401);
    echo json_encode(["error" => "No has iniciado sesión"]);
    exit();
}

$idUsuario = (int) $_SESSION["idUsuario"];

// Consultar información del usuario y sus cursos
$sql = "SELECT
            r.idUsuario,
            r.nombreCompleto,
            r.correo,
            c.telefono,
            c.edad,
            c.cursos,
            c.nivelConocimiento,
            c.promedio
        FROM Registro r
        LEFT JOIN Cursos c ON r.idUsuario = c.idUsuario
        WHERE r.idUsuario = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["error" => "Error en la consulta"]);
    exit();
}

$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$resultado = $stmt->get_result();

$datos = [];

while ($fila = $resultado->fetch_assoc()) {
    $datos[] = $fila;
}

echo json_encode([
    "exito" => true,
    "usuario" => [
        "idUsuario" => $datos[0]["idUsuario"],
        "nombreCompleto" => $datos[0]["nombreCompleto"],
        "correo" => $datos[0]["correo"]
    ],
    "cursos" => $datos
], JSON_UNESCAPED_UNICODE);

$stmt->close();
$conexion->close();
?>
