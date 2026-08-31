<?php
session_start();

$productos = [
    1 => [
        "nombre" => "Laptop",
        "precio" => 850.00
    ],
    2 => [
        "nombre" => "Mouse",
        "precio" => 20.00
    ],
    3 => [
        "nombre" => "Teclado",
        "precio" => 35.00
    ],
    4 => [
        "nombre" => "Audifonos",
        "precio" => 50.00
    ]
];

if (isset($_GET["agregar"])) {

    $id = $_GET["agregar"];

    if (isset($productos[$id])) {

        if (isset($_SESSION["carrito"][$id])) {

            $_SESSION["carrito"][$id]["cantidad"]++;

        } else {

            $_SESSION["carrito"][$id] = [
                "nombre" => $productos[$id]["nombre"],
                "precio" => $productos[$id]["precio"],
                "cantidad" => 1
            ];
        }
    }

    header("Location: index.php");
    exit;
}

$cantidadCarrito = 0;

if (isset($_SESSION["carrito"])) {

    foreach ($_SESSION["carrito"] as $producto) {

        $cantidadCarrito += $producto["cantidad"];
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catálogo</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        .contenedor {
    width: 900px;
    margin: auto;
    background-color: #e0f2fe;
    padding: 30px;
    border-radius: 10px;
    border: 2px solid #38bdf8;
    }
        h1 {
            text-align: center;
            color: #333;
        }

        .carrito {
            text-align: right;
            margin-bottom: 30px;
        }

        .carrito a {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .productos {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .producto {
            border: 1px solid #ddd;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
        }

        .producto h2 {
            color: #333;
        }

        .precio {
            font-size: 20px;
            font-weight: bold;
            color: #28a745;
        }

        .boton {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .boton:hover {
            background-color: #0056b3;
        }

    </style>

</head>

<body>

<div class="contenedor">

    <h1>Catálogo de Productos</h1>

    <div class="carrito">

        <a href="carrito.php">
            🛒 Ver Carrito
            (<?php echo $cantidadCarrito; ?>)
        </a>

    </div>


    <div class="productos">

        <?php foreach ($productos as $id => $producto): ?>

            <div class="producto">

                <h2>
                    <?php echo $producto["nombre"]; ?>
                </h2>

                <p class="precio">
                    $<?php echo number_format($producto["precio"], 2); ?>
                </p>

                <a
                    class="boton"
                    href="index.php?agregar=<?php echo $id; ?>"
                >
                    Agregar al Carrito
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>

</html>