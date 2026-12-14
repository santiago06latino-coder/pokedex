<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pokédex CBA</title>
</head>
<body>
    <h1>Pokédex CBA</h1>
    
    <form action="pokemon.php" method="GET">
        <label>Nombre o ID del Pokémon:</label><br>
        <input type="text" name="pokemon" placeholder="Ej: pikachu o 25" required>
        <button type="submit">Buscar</button>
    </form>
    
    <br>
    <a href="equipo.php">Ver mi equipo</a>
</body>
</html>
