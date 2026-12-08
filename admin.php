<?php
session_start();

// Comprobar que inició sesión
if (!isset($_SESSION["id"])) {
    header("Location: Inicio%20de%20sesion.html");
    exit;
}

// Comprobar que sea administrador
if ($_SESSION["rol"] !== "admin") {
    header("Location: Portada.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administración | Tecno Mayor</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f1f5f9;
    color: #263445;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

header {
    background: #087db5;
    color: white;
    padding: 22px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

header h1 {
    font-size: 25px;
}

header a {
    background: white;
    color: #087db5;
    padding: 11px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

.contenedor {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.en-construccion h2 {
    font-size: 42px;
    color: #087db5;
    text-align: center;
}

footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
}

@media(max-width: 600px) {
    header {
        padding: 20px;
    }

    .en-construccion h2 {
        font-size: 28px;
    }
}
</style>
</head>

<body>

<header>
    <h1>TECNO MAYOR | Administración</h1>
    <a href="cerrar_sesion.php">Cerrar sesión</a>
</header>

<div class="contenedor">
    <div class="en-construccion">
        <h2>Página en Construcción</h2>
    </div>
</div>

<footer>
    Tecno Mayor © 2026 | Panel de administración
</footer>

</body>
</html>                      