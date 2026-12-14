<?php
session_start();

$id = (int) ($_POST["id"] ?? 0);
$nombre = trim($_POST["nombre"] ?? "");
$imagen = trim($_POST["imagen"] ?? "");

if ($id <= 0 || $nombre === "") {
    die("Datos inválidos");
}

$equipo = $_SESSION["equipo"] ?? [];

if (count($equipo) >= 6) {
    die("El equipo ya tiene 6 Pokémon");
}

foreach ($equipo as $miembro) {
    if ($miembro["id"] === $id) {
        die("Ese Pokémon ya está en el equipo");
    }
}

$equipo[] = [
    "id" => $id,
    "nombre" => $nombre,
    "imagen" => $imagen
];

$_SESSION["equipo"] = $equipo;

header("Location: equipo.php");
exit;
?>
