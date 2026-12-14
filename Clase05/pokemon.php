<?php
require_once "funciones.php";

$busqueda = trim($_GET["pokemon"] ?? "");

if ($busqueda === "") {
    die("Debe escribir un nombre o ID");
}

$pokemon = consultarPokemon($busqueda);

if ($pokemon === null) {
    die("Pokémon no encontrado");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Pokémon</title>
</head>
<body>
    <h1><?= nombreBonito($pokemon["name"]) ?></h1>
    <p>ID: <?= $pokemon["id"] ?></p>
    <p>Altura: <?= $pokemon["height"] / 10 ?> m</p>
    <p>Peso: <?= $pokemon["weight"] / 10 ?> kg</p>

    <?php
    $imagen = $pokemon["sprites"]["other"]["official-artwork"]["front_default"]
        ?? $pokemon["sprites"]["front_default"]
        ?? "";
    ?>
    
    <?php if ($imagen !== ""): ?>
        <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($pokemon["name"]) ?>" width="250">
    <?php endif; ?>

    <h2>Tipos</h2>
    <ul>
        <?php foreach ($pokemon["types"] as $tipo): ?>
            <li><?= nombreBonito($tipo["type"]["name"]) ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Habilidades</h2>
    <ul>
        <?php foreach ($pokemon["abilities"] as $item): ?>
            <li><?= nombreBonito($item["ability"]["name"]) ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Estadísticas</h2>
    <?php foreach ($pokemon["stats"] as $estadistica): ?>
        <p>
            <?= nombreBonito($estadistica["stat"]["name"]) ?>:
            <?= $estadistica["base_stat"] ?>
        </p>
    <?php endforeach; ?>

    <br>
    <form action="agregar.php" method="POST">
        <input type="hidden" name="id" value="<?= $pokemon["id"] ?>">
        <input type="hidden" name="nombre" value="<?= htmlspecialchars($pokemon["name"]) ?>">
        <input type="hidden" name="imagen" value="<?= htmlspecialchars($imagen) ?>">
        <button type="submit">Agregar a mi equipo</button>
    </form>

    <br>
    <a href="index.php">Volver a buscar</a>
</body>
</html>
