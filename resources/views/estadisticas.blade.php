
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas del catálogo</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 30px;
        }

        h1 {
            text-align: center;
        }

        .contenedor {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }

        .caja {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 8px;
            width: 200px;
        }

        h2 {
            color: #333;
        }

        .numero {
            font-size: 30px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>Estadísticas del catálogo</h1>

    <div class="contenedor">

        <div class="caja">
            <h2>Videojuegos</h2>
            <p class="numero">{{ $total }}</p>
        </div>

        <div class="caja">
            <h2>Plataformas</h2>
            <p class="numero">{{ $plataformas }}</p>
        </div>

        <div class="caja">
            <h2>Precio medio</h2>
            <p class="numero">{{ number_format($media, 2) }} €</p>
        </div>

    </div>

</body>
</html>
