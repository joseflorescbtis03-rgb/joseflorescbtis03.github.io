<?php
session_start();
$_SESSION = [];
session_destroy();

header("Location: Inicio%20de%20sesion.html");
exit;
?>