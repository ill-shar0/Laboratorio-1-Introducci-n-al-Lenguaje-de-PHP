<?php
$pulgadas = '';
$cm = '';
$mostrarResultado = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pulgadas = $_POST["pulgadas"];
    $cm = $pulgadas * 2.54;
    $mostrarResultado = true;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulgadas a Centímetros</title>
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
        }