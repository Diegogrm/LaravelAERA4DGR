
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del videojuego</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 30px;
        }

        .caja {
            background: white;
            padding: 25px;
            max-width: 500px;
            margin: auto;
            border-radius: 8px;
        }

        h1 {
            text-align: center;
        }

        p {
            font-size: 18px;
        }

        a {
            color: blue;
        }
    </style>
</head>
<body>

    <div class="caja">
        <h1>{{ $videojuego['nombre'] }}</h1>

        <p><strong>ID:</strong> {{ $videojuego['id'] }}</p>

        <p><strong>Plataforma:</strong> {{ $videojuego['plataforma'] }}</p>

        <p><strong>Precio:</strong> {{ $videojuego['precio'] }} €</p>

        <a href="/videojuegos">Volver al catálogo</a>
    </div>

</body>
</html>
