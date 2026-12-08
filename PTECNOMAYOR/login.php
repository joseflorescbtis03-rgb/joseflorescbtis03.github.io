
<?php
session_start();

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: Inicio de sesion.html");
    exit();
}

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$password = $_POST["password"] ?? "";

if ($nombre === "" || $correo === "" || $password === "") {
    exit("Debes completar todos los campos.");
}

// Buscar al usuario en la base de datos
$sql = "SELECT idUsuario, nombreCompleto, contraseña, tipoUsuario
        FROM Registro
        WHERE nombreCompleto = ? AND correo = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $nombre, $correo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();

    if (password_verify($password, $usuario["contraseña"])) {

        // Guardar datos de sesión
        $_SESSION["idUsuario"] = $usuario["idUsuario"];
        $_SESSION["nombre"] = $usuario["nombreCompleto"];
        $_SESSION["tipoUsuario"] = $usuario["tipoUsuario"];

        // Guardar los datos en la tabla InicioSesion
        $sqlLogin = "INSERT INTO InicioSesion
                     (idUsuario, nombre, correo, contraseña)
                     VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE
                     nombre = VALUES(nombre),
                     correo = VALUES(correo),
                     contraseña = VALUES(contraseña)";

        $stmtLogin = $conexion->prepare($sqlLogin);

        if (!$stmtLogin) {
            die("Error al preparar el registro de inicio de sesión.");
        }

        $stmtLogin->bind_param(
            "isss",
            $usuario["idUsuario"],
            $usuario["nombreCompleto"],
            $correo,
            $usuario["contraseña"]
        );

        if (!$stmtLogin->execute()) {
            die("Error al guardar los datos en InicioSesion.");
        }

        $stmtLogin->close();
        $stmt->close();
        $conexion->close();

        // Redireccionar según el tipo de usuario
        if ($usuario["tipoUsuario"] === "administrador") {
            header("Location: construccion.html");
        } else {
            header("Location: formulario.html");
        }

        exit();
    }
}

// Si los datos son incorrectos
$stmt->close();
$conexion->close();

echo "<script>
    alert('Nombre, correo o contraseña incorrectos.');
    window.location.href = 'Inicio de sesion.html';
</script>";

exit();
?>
