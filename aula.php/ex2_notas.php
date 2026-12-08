<?php
$peso = 70;
$altura = 1.75;

$imc = $peso / ($altura * $altura);

echo "<h2>Resultado do IMC</h2>";
echo "Peso: $peso kg <br>";
echo "Altura: $altura metros <br>";
echo "IMC: " . number_format($imc, 2, ',', '.') . "<br>";

if ($imc < 18.5) {
    echo "Classificação: Abaixo do peso";
} elseif ($imc < 25) {
    echo "Classificação: Peso normal";
} elseif ($imc < 30) {
    echo "Classificação: Sobrepeso";
} else {
    echo "Classificação: Obesidade";
}
?>
