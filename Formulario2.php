<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Nota Final</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; padding: 50px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 400px; }
        h2 { color: #333; text-align: center; }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 0.9em; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1em; }
        button:hover { background-color: #0056b3; }
        .resultado { margin-top: 20px; padding: 15px; border-radius: 5px; text-align: center; font-weight: bold; }
        .aprobado { background-color: #d4edda; color: #155724; }
        .reprobado { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="card">
    <h2>Calcular Nota Final</h2>
    <form method="POST">
        <div class="input-group">
            <label>Nota Parcial 1:</label>
            <input type="number" step="0.1" name="p1" min="0" max="5" required>
        </div>
        <div class="input-group">
            <label>Nota Parcial 2:</label>
            <input type="number" step="0.1" name="p2" min="0" max="5" required>
        </div>
        <div class="input-group">
            <label>Nota Parcial 3:</label>
            <input type="number" step="0.1" name="p3" min="0" max="5" required>
        </div>
        <div class="input-group">
            <label>Examen Final (35%):</label>
            <input type="number" step="0.1" name="examen" min="0" max="5" required>
        </div>
        <div class="input-group">
            <label>Trabajo Final (30%):</label>
            <input type="number" step="0.1" name="trabajo" min="0" max="5" required>
        </div>
        <button type="submit" name="calcular">Obtener Nota Final</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        // Recepción de datos
        $p1 = $_POST['p1'];
        $p2 = $_POST['p2'];
        $p3 = $_POST['p3'];
        $examen = $_POST['examen'];
        $trabajo = $_POST['trabajo'];

        // Lógica matemática
        // 1. Promedio de los 3 parciales y su 35%
        $promedio_parciales = ($p1 + $p2 + $p3) / 3;
        $porcentaje_parciales = $promedio_parciales * 0.35;

        // 2. 35% del examen final
        $porcentaje_examen = $examen * 0.35;

        // 3. 30% del trabajo final
        $porcentaje_trabajo = $trabajo * 0.30;

        // Nota Final Sumatoria
        $nota_final = $porcentaje_parciales + $porcentaje_examen + $porcentaje_trabajo;
        
        // Formatear a un decimal
        $nota_final_formateada = number_format($nota_final, 1);

        // Determinar si aprueba (asumiendo que se pasa con 3.0)
        $clase = ($nota_final >= 3.0) ? 'aprobado' : 'reprobado';
        $mensaje = ($nota_final >= 3.0) ? "¡Felicidades, aprobaste!" : "Lo siento, reprobaste.";

        echo "<div class='resultado $clase'>";
        echo "Nota Final: " . $nota_final_formateada . "<br>";
        echo "<small>$mensaje</small>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>