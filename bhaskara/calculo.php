<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Equação do 2º Grau</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url('meme6.jpg'); 
            background-size: 100% 100%;
            background-position: center; 
            background-repeat: no-repeat; 
            background-color: #f4f4f4; 
        }
        .container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 450px;
            text-align: center;
        }
        .instructions {
            margin-bottom: 20px;
            font-size: 18px;
        }
        .equation {
            font-size: 24px;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .equation input {
            width: 60px;
            padding: 8px;
            margin: 0 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-align: center;
        }
        input[type="submit"] {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            background-color: #28a745;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="instructions">
            Preencha os valores de <b>a</b>, <b>b</b> e <b>c</b> para calcular as raízes da equação do 2º grau:
        </div>
        <form action="" method="post">
            <div class="equation">
                <input type="number" id="a" name="a" step="any" placeholder="_" required>x<sup>2</sup> + 
                <input type="number" id="b" name="b" step="any" placeholder="_" required>x + 
                <input type="number" id="c" name="c" step="any" placeholder="_" required>
            </div>
            <input type="submit" value="Calcular">
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $a = $_POST['a'];
            $b = $_POST['b'];
            $c = $_POST['c'];

            if ($a == 0) {
                echo "<p>O valor de 'a' não pode ser zero.</p>";
                exit;
            }

            // Calcular o delta
            $delta = $b**2 - 4 * $a * $c;
            
            // Passo a passo
            echo "<h3>Passo a Passo do Cálculo:</h3>";
            echo "<p>Dados:</p>";
            echo "<ul>";
            echo "<li>a = $a</li>";
            echo "<li>b = $b</li>";
            echo "<li>c = $c</li>";
            echo "</ul>";

            echo "<p>Cálculo do Delta (Δ):</p>";
            echo "<p>Δ = b<sup>2</sup> - 4ac</p>";
            echo "<p>Δ = $b<sup>2</sup> - 4 × $a × $c</p>";
            echo "<p>Δ = " . ($b**2) . " - " . (4 * $a * $c) . "</p>";
            echo "<p>Δ = " . $delta . "</p>";

            if ($delta < 0) {
                echo "<p>Não há raízes reais porque o Δ é negativo.</p>";
            } else {
                // Calcular as raízes
                $raiz1 = (-$b + sqrt($delta)) / (2 * $a);
                $raiz2 = (-$b - sqrt($delta)) / (2 * $a);

                echo "<p>Cálculo das raízes:</p>";
                echo "<p>x<sub>1</sub> = (-b + √Δ) / (2a)</p>";
                echo "<p>x<sub>1</sub> = (-$b + √$delta) / (2 × $a)</p>";
                echo "<p>x<sub>1</sub> = (" . (-$b + sqrt($delta)) . ") / " . (2 * $a) . "</p>";
                echo "<p>x<sub>1</sub> = " . number_format($raiz1, 2) . "</p>";

                echo "<p>x<sub>2</sub> = (-b - √Δ) / (2a)</p>";
                echo "<p>x<sub>2</sub> = (-$b - √$delta) / (2 × $a)</p>";
                echo "<p>x<sub>2</sub> = (" . (-$b - sqrt($delta)) . ") / " . (2 * $a) . "</p>";
                echo "<p>x<sub>2</sub> = " . number_format($raiz2, 2) . "</p>";
            }
        }
        ?>
    </div>
</body>
</html>
