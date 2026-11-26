
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de videojuegos</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 30px;
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }
    </style>
</head>
<body>

    <h1>{{ $titulo }}</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Plataforma</th>
            <th>Precio</th>
        </tr>

        @foreach ($videojuegos as $videojuego)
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

</body>
</html>
