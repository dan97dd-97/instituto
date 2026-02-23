<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>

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

        .contenedor {
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            width: 400px;
        }

        h1 {
            color: #4e73df;
        }

        ul {
            list-style: none;
            padding: 0;
            color: #555;
        }

        li {
            margin: 8px 0;
        }

        a {
            display: inline-block;
            margin: 10px;
            text-decoration: none;
            background-color: #1cc88a;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: bold;
        }

        a:hover {
            background-color: #17a673;
            transform: scale(1.05);
        }

        .menu a {
            background-color: #4e73df;
        }

        .menu a:hover {
            background-color: #2e59d9;
        }
    </style>
</head>

<body>

<div class="contenedor">
    <h1>👨‍🎓 Alumnos</h1>

    <ul>
        <li>Juan Pérez</li>
        <li>María López</li>
        <li>Carlos García</li>
        <li>Ana Martínez</li>
    </ul>

    <a href="https://cpilosenlaces.com/" target="_blank">Ver Notas</a>

    <div class="menu">
        <a href="/saludar">Inicio</a>
        <a href="/nosotros">Sobre Nosotros</a>
    </div>
</div>

</body>
</html>
