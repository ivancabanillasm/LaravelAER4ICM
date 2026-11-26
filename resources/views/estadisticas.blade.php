<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas</title>
</head>
<body>

    <h1>Estadísticas de videojuegos</h1>

    <p>Total de videojuegos: {{ $totalVideojuegos }}</p>

    <p>Plataformas diferentes: {{ $totalPlataformas }}</p>

    <p>Precio medio: {{ number_format($precioMedio, 2) }} €</p>

</body>
</html>