<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Videojuegos</title>
</head>
<body>

    <h1>Catálogo de videojuegos</h1>

    <a href="/videojuegos">Todos</a>
    <a href="/videojuegos/plataformas?plataforma=PC">PC</a>
    <a href="/videojuegos/plataformas?plataforma=PlayStation">PlayStation</a>
    <a href="/videojuegos/plataformas?plataforma=Xbox">Xbox</a>
    <a href="/videojuegos/plataformas?plataforma=Nintendo%20Switch">Nintendo Switch</a>
    <a href="/videojuegos/estadisticas">Estadísticas</a>

    <br><br>

    @if(count($videojuegos) > 0)

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Plataforma</th>
                <th>Precio</th>
            </tr>

            @foreach($videojuegos as $videojuego)
                <tr>
                    <td>{{ $videojuego['id'] }}</td>
                    <td>
                        <a href="/videojuegos/{{ $videojuego['id'] }}">
                            {{ $videojuego['nombre'] }}
                        </a>
                    </td>
                    <td>{{ $videojuego['plataforma'] }}</td>
                    <td>{{ $videojuego['precio'] }} €</td>
                </tr>
            @endforeach

        </table>

    @else

        <p>No hay videojuegos para mostrar. Selecciona una plataforma.</p>

    @endif

</body>
</html>