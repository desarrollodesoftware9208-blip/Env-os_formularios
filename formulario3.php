<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de IMC - Índice de Quetelet</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e9ecef; display: flex; justify-content: center; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 450px; }
        h2 { color: #2c3e50; text-align: center; margin-bottom: 20px; }
        .input-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
        input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; box-sizing: border-box; transition: 0.3s; }
        input:focus { border-color: #3498db; outline: none; }
        button { width: 100%; padding: 15px; background-color: #3498db; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 1.1em; font-weight: bold; }
        button:hover { background-color: #2980b9; }
        .resultado { margin-top: 25px; padding: 20px; border-radius: 8px; text-align: center; }
        /* Clases para los estados */
        .bajo_peso { background-color: #d1ecf1; color: #0c5460; }
        .normal { background-color: #d4edda; color: #155724; }
        .sobrepeso { background-color: #fff3cd; color: #856404; }
        .obesidad { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="card">
    <h2>Calculadora de IMC</h2>
    <form method="POST">
        <div class="input-group">
            <label>Peso (kilogramos):</label>
            <input type="number" step="0.1" name="peso" placeholder="Ej: 75.5" required>
        </div>
        <div class="input-group">
            <label>Estatura (metros):</label>
            <input type="number" step="0.01" name="estatura" placeholder="Ej: 1.70" required>
        </div>
        <button type="submit" name="calcular">Calcular IMC</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $peso = (float)$_POST['peso'];
        $estatura = (float)$_POST['estatura'];

        // Evitar división por cero
        if ($estatura > 0) {
            // Cálculo del IMC (Peso / Estatura al cuadrado)
            $imc = $peso / ($estatura * $estatura);
            $imc_formateado = number_format($imc, 2);

            // Lógica para determinar la categoría (según la OMS)
            if ($imc < 18.5) {
                $categoria = "Bajo peso";
                $clase = "bajo_peso";
            } elseif ($imc >= 18.5 && $imc <= 24.9) {
                $categoria = "Peso Normal (Saludable)";
                $clase = "normal";
            } elseif ($imc >= 25 && $imc <= 29.9) {
                $categoria = "Sobrepeso";
                $clase = "sobrepeso";
            } else {
                $categoria = "Obesidad";
                $clase = "obesidad";
            }

            echo "<div class='resultado $clase'>";
            echo "Tu IMC es: <strong>$imc_formateado</strong><br>";
            echo "Categoría: <strong>$categoria</strong>";
            echo "</div>";
        } else {
            echo "<div class='resultado obesidad'>Error: La estatura debe ser mayor a 0.</div>";
        }
    }
    ?>
</div>

</body>
</html>