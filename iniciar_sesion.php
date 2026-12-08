<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT id, nombre, correo, password_hash, rol
            FROM usuarios
            WHERE correo = ?";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conexion->error);
    }

    $stmt->bind_param("s", $correo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {

        if (password_verify($password, $usuario["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["id"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["rol"] = $usuario["rol"];

            if ($usuario["rol"] === "admin") {
                header("Location: admin.php");
                exit;
            } else {
                header("Location: Portada.html");
                exit;
            }

        } else {
            echo "Contraseña incorrecta.";
        }

    } else {
        echo "El correo no está registrado.";
    }

    $stmt->close();
    $conexion->close();

} else {
    echo "Acceso no permitido.";
}
?>