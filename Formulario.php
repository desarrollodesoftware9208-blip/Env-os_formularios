<?php
error_reporting(0);
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $cantidad = (int) $_POST["cantidad"];
    $venta = (float) $_POST["venta"];

    $salario_basico = 737000;
    $comision_autos = 50000 * $cantidad;
    $comision_venta = $venta * 0.05;

    $salario_total = $salario_basico + $comision_autos + $comision_venta;

    $resultado = "
        <b>Vendedor:</b> $nombre <br>
        <b>Vendedor:</b> " . htmlspecialchars($nombre) . " <br>
        <b>Salario básico:</b> $" . number_format($salario_basico, 0, ',', '.') . "<br>
        <b>Comisión por autos:</b> $" . number_format($comision_autos, 0, ',', '.') . "<br>
        <b>Comisión por ventas (5%):</b> $" . number_format($comision_venta, 0, ',', '.') . "<br><br>
        <b>Salario total:</b> $" . number_format($salario_total, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Salario</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
        }
        .contenedor {
            width: 420px;
            margin: 60px auto;
            background-color: #1565c0;
            padding: 20px;
            border-radius: 10px;
            color: white;
        }
        input {
            width: 100%;
            padding: 6px;
            margin-top: 5px;
            border-radius: 4px;
            border: none;
        }
        button {
            margin-top: 15px;
            padding: 8px;
            width: 120px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .resultado {
            background: white;
            color: black;
            margin-top: 15px;
            padding: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h2>Salario Vendedor</h2>

    <form method="post">
        Nombre del vendedor:
        <input type="text" name="nombre" required>

        Cantidad de autos vendidos:
        <input type="number" name="cantidad" required>

        Valor total de la venta:
        <input type="number" name="venta" required>

        <button type="submit">Calcular</button>
    </form>

    <?php
        if (!empty($resultado)) {
            echo "<div class='resultado'>$resultado</div>";
        }
    ?>
</div>

</body>
</html>