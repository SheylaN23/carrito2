<?php
session_start();

if (isset($_GET["vaciar"])) {

    unset($_SESSION["carrito"]);

    header("Location: carrito.php");

    exit;
}

$carrito = $_SESSION["carrito"] ?? [];

$total = 0;
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Carrito de Compras</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #dbeafe;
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

        .volver {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #343a40;
            color: white;
            padding: 12px;
        }

        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        .total {
            text-align: right;
            font-size: 22px;
            font-weight: bold;
            margin-top: 20px;
        }

        .vaciar {
            display: inline-block;
            background-color: #dc3545;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        .vacio {
            text-align: center;
            font-size: 20px;
            padding: 30px;
        }

    </style>

</head>

<body>

<div class="contenedor">

    <h1>Carrito de Compras</h1>

    <a href="index.php" class="volver">
        ← Regresar al Catálogo
    </a>

    <?php if (empty($carrito)): ?>

        <div class="vacio">

            <p>El carrito está vacío.</p>

        </div>

    <?php else: ?>

        <table>

            <tr>

                <th>Producto</th>

                <th>Precio Unitario</th>

                <th>Cantidad</th>

                <th>Subtotal</th>

            </tr>

            <?php foreach ($carrito as $producto): ?>

                <?php

                $subtotal =
                    $producto["precio"] * $producto["cantidad"];

                $total += $subtotal;

                ?>

                <tr>

                    <td>
                        <?php echo $producto["nombre"]; ?>
                    </td>

                    <td>
                        $<?php echo number_format(
                            $producto["precio"],
                            2
                        ); ?>
                    </td>

                    <td>
                        <?php echo $producto["cantidad"]; ?>
                    </td>

                    <td>
                        $<?php echo number_format(
                            $subtotal,
                            2
                        ); ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

        <div class="total">

            Total a pagar:

            $<?php echo number_format($total, 2); ?>

        </div>

        <a
            href="carrito.php?vaciar=1"
            class="vaciar"
        >
            Vaciar Carrito
        </a>

    <?php endif; ?>

</div>

</body>

</html>