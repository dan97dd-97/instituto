<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 320px;
            text-align: center;
        }

        h2 {
            color: #4e73df;
            margin-bottom: 15px;
        }

        hr {
            margin: 15px 0;
        }

        fieldset {
            border: none;
            margin-top: 15px;
        }

        legend {
            font-weight: bold;
            color: #555;
            margin-bottom: 10px;
        }

        /* BOTONES IGUALES A LA OTRA PÁGINA */
        .menu a {
            display: inline-block;
            margin: 10px;
            text-decoration: none;
            background-color: #4e73df;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: bold;
        }

        .menu a:hover {
            background-color: #2e59d9;
            transform: scale(1.05);
        }

    </style>
</head>

<body>

<div class="container">

    <div class="box">
        <h2>📋 Los enlaces</h2>
    </div>

    <div class="box">
        <h2>📊 Inicio</h2>
        <hr>

        <fieldset>


            <div class="menu">
                <a href="/nosotros">Sobre nosotros</a>
                <a href="/notas">Notas</a>
                <a href="/alumnos">Alumnos</a>
                <x-boton>Profesores</x-boton>
            </div>

        </fieldset>

    </div>

</div>

</body>
</html>
