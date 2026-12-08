<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $edad = (int) $_POST["edad"];
    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];
    $pais = $_POST["pais"];
    $sexo = $_POST["sexo"];
    
    $rol = "usuario"; 

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios
    (nombre, edad, correo, password_hash, pais, sexo, rol)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
    die("Error al preparar consulta: " . $conexion->error);
  }
    $stmt->bind_param(
        "sisssss",
        $nombre,
        $edad,
        $correo,
        $password_hash,
        $pais,
        $sexo,
        $rol,
    );

   if ($stmt->execute()) {
     echo "REGISTRO EXITOSO<br>";
     echo "ID generado: " . $stmt->insert_id . "<br>";
     echo "Base de datos: " . $conexion->query("SELECT DATABASE()")->fetch_row()[0];
 } else {
    echo "ERROR: " . $stmt->error;
 }

    $stmt->close();
}

$conexion->close();
?>