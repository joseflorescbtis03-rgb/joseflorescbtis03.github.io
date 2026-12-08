
<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: Registro.html");
    exit();
}

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$pais = trim($_POST["pais"] ?? "");
$mayorEdad = isset($_POST["mayorEdad"]) ? 1 : 0;
$edadTexto = trim($_POST["edad"] ?? "");
$password = $_POST["password"] ?? "";
$tipoUsuario = trim($_POST["tipoUsuario"] ?? "");
$sexoTexto = trim($_POST["sexo"] ?? "");

// Validar los datos recibidos
if (
    $nombre === "" ||
    mb_strlen($nombre) < 3 ||
    !preg_match('/^[\p{L}\s]+$/u', $nombre) ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    $pais === "" ||
    $mayorEdad !== 1 ||
    !ctype_digit($edadTexto) ||
    (int)$edadTexto < 18 ||
    (int)$edadTexto > 120 ||
    strlen($password) < 6 ||
    !in_array($tipoUsuario, ["administrador", "usuario"], true) ||
    !in_array($sexoTexto, ["masculino", "femenino"], true)
) {
    exit("Los datos no son válidos. Regresa al formulario y verifica la información.");
}

$edad = (int)$edadTexto;
$sexo = ($sexoTexto === "masculino") ? 1 : 0;

// Encriptar contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Comprobar si el correo ya existe
$stmt = $conexion->prepare(
    "SELECT idUsuario FROM Registro WHERE correo = ?"
);

$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    exit("Ese correo ya está registrado.");
}

$stmt->close();

// Insertar usuario
$sql = "INSERT INTO Registro
(nombreCompleto, correo, edad, sexo, pais, contraseña, mayorEdad, tipoUsuario)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    exit("Error al preparar el registro.");
}

$stmt->bind_param(
    "ssiissis",
    $nombre,
    $correo,
    $edad,
    $sexo,
    $pais,
    $passwordHash,
    $mayorEdad,
    $tipoUsuario
);

if ($stmt->execute()) {
    $stmt->close();
    $conexion->close();

    echo "<script>
        alert('¡Registro exitoso!');
        window.location.href = 'Inicio de sesion.html';
    </script>";
    exit();
} else {
    exit("Error al registrar el usuario: " . htmlspecialchars($stmt->error));
}
?>
