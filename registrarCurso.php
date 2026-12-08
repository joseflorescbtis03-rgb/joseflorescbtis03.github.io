
<?php

session_start();

require_once "conexion.php";

// =====================================
// VERIFICAR SESION
// =====================================

if (!isset($_SESSION["idUsuario"])) {

    header("Location: Inicio de sesion.html");
    exit();

}

// =====================================
// VERIFICAR METODO POST
// =====================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: formulario.html");
    exit();

}

// =====================================
// RECIBIR DATOS
// =====================================

$nombre = trim($_POST["nombreCompleto"] ?? "");
$correo = trim($_POST["correoElectronico"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$edadTexto = trim($_POST["edad"] ?? "");

$curso = $_POST["curso"] ?? "";
$nivel = $_POST["nivel"] ?? "";

// =====================================
// VALIDAR DATOS PERSONALES
// =====================================

if (
    $nombre === "" ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10,15}$/', $telefono) ||
    !ctype_digit($edadTexto) ||
    (int)$edadTexto < 1 ||
    (int)$edadTexto > 120
) {

    exit("Error: verifica los datos del formulario.");

}

// =====================================
// CONVERTIR CURSOS A NUMEROS
// =====================================

$cursos = [

    "Uso de celular" => 1,
    "WhatsApp" => 2,
    "Banco en línea" => 3,
    "Redes sociales" => 4,
    "Seguridad digital" => 5

];

// =====================================
// CONVERTIR NIVELES A NUMEROS
// =====================================

$niveles = [

    "Principiante" => 1,
    "Intermedio" => 2,
    "Avanzado" => 3

];

// =====================================
// VALIDAR CURSO Y NIVEL
// =====================================

if (!isset($cursos[$curso]) || !isset($niveles[$nivel])) {

    exit("Error: selecciona un curso y nivel válidos.");

}

$cursoNumero = $cursos[$curso];
$nivelNumero = $niveles[$nivel];

$edad = (int)$edadTexto;

// =====================================
// RESPUESTAS CORRECTAS
// =====================================

$respuestasCorrectas = [

    "q1" => "b",
    "q2" => "b",
    "q3" => "a",
    "q4" => "b",
    "q5" => "c",
    "q6" => "a",
    "q7" => "b",
    "q8" => "c",
    "q9" => "b",
    "q10" => "a"

];

// =====================================
// CALCULAR ACIERTOS Y ERRORES
// =====================================

$aciertos = 0;
$totalPreguntas = count($respuestasCorrectas);

foreach ($respuestasCorrectas as $pregunta => $respuestaCorrecta) {

    $respuestaUsuario = $_POST[$pregunta] ?? "";

    // Verificar que la respuesta sea válida

    if (
        !in_array(
            $respuestaUsuario,
            ["a", "b", "c"],
            true
        )
    ) {

        exit("Error: debes responder todas las preguntas.");

    }

    // Comparar respuesta

    if ($respuestaUsuario === $respuestaCorrecta) {

        $aciertos++;

    }

}

// =====================================
// CALCULAR RESULTADOS
// =====================================

$errores = $totalPreguntas - $aciertos;

$promedio = round(
    ($aciertos / $totalPreguntas) * 100,
    2
);

// =====================================
// OBTENER USUARIO
// =====================================

$idUsuario = (int)$_SESSION["idUsuario"];

// =====================================
// INSERTAR EN TABLA CURSOS
// =====================================

$sql = "INSERT INTO Cursos
(
    nombreCompleto,
    correoElectronico,
    telefono,
    edad,
    cursos,
    nivelConocimiento,
    idUsuario,
    promedio
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {

    exit(
        "Error al preparar el registro: " .
        htmlspecialchars($conexion->error)
    );

}

// =====================================
// RELACIONAR LOS DATOS
// =====================================

$stmt->bind_param(
    "sssiiiid",
    $nombre,
    $correo,
    $telefono,
    $edad,
    $cursoNumero,
    $nivelNumero,
    $idUsuario,
    $promedio
);

// =====================================
// GUARDAR REGISTRO
// =====================================

if ($stmt->execute()) {

    $stmt->close();
    $conexion->close();

    // Mostrar resultados

    echo "<script>

        alert(
            '¡Registro de curso guardado correctamente!\\n\\n' +
            'Aciertos: {$aciertos}\\n' +
            'Errores: {$errores}\\n' +
            'Promedio: {$promedio}%'
        );

        window.location.href = 'catalogo.html';

    </script>";

    exit();

} else {

    echo "Error al guardar el registro: " .
         htmlspecialchars($stmt->error);

}

$stmt->close();
$conexion->close();

?>
