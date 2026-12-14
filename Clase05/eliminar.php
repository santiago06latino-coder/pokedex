<?php
session_start();

$id = (int) ($_POST["id"] ?? 0);

if (!isset($_SESSION["equipo"])) {
    $_SESSION["equipo"] = [];
}

$nuevoEquipo = [];
foreach ($_SESSION["equipo"] as $miembro) {
    if ($miembro["id"] !== $id) {
        $nuevoEquipo[] = $miembro;
    }
}

$_SESSION["equipo"] = $nuevoEquipo;

header("Location: equipo.php");
exit;
?>
