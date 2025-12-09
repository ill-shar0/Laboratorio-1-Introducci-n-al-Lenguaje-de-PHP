 <?php
$radio = '';
$area = '';
$perimetro = '';
$mostrar = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $radio = $_POST["radio"];
    $pi = 3.1416;
    
    if ($radio > 0) {
        $area = $pi * pow($radio, 2);
        $perimetro = 2 * $pi * $radio;
        $mostrar = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Radio de un circulo</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0aaff, #c77dff);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            max-width: 380px;
            width: 90%;
            text-align: center;
            transition: transform 0.2s ease-in-out;
        }

        .container:hover {
            transform: scale(1.02);
        }


        h2 {
            color: #6f2dbd;
            margin-bottom: 20px;
        }

        h3 {
            margin-top: 20px;
            color: #4c1a7b;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
            text-align: left;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 15px;
            outline: none;
            transition: border 0.3s;
            box-sizing: border-box;
        }

        input:focus {
            border: 1px solid #6f2dbd;
        }

        button {
            background-color: #6f2dbd;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #5a1b99;
        }

        .resultado {
            background: #f3e8ff;
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.1);
        }
    </style>    
</head>
<body>
    <div class="container">
        <h2>Calcular Área y Perímetro</h2>
        
        <form method="post">
            <label for="radio">Ingrese el radio:</label>
            <input type="number" name="radio" step="0.01" required value="<?php echo htmlspecialchars($radio); ?>">
            <button type="submit">Calcular</button>
        </form>

        <?php if ($mostrar): ?>
            <div class="resultado">
                <h3>Resultados:</h3>
                Radio: <?php echo number_format($radio, 2); ?> <br>
                Área: <?php echo number_format($area, 4); ?> <br>
                Perímetro: <?php echo number_format($perimetro, 4); ?> <br>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>