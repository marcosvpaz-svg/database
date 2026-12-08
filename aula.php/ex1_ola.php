<?php
$produto = "Teclado";
$preco = 250.00;
$quantidade = 2;
$desconto = 10;

$total = $preco * $quantidade;
$valorDesconto = $total * ($desconto / 100);
$final = $total - $valorDesconto;

echo "<h2>Compra de Produto</h2>";
echo "Produto: $produto <br>";
echo "Preço unitário: R$ " . number_format($preco, 2, ',', '.') . "<br>";
echo "Quantidade: $quantidade <br>";
echo "Total bruto: R$ " . number_format($total, 2, ',', '.') . "<br>";
echo "Desconto: $desconto% <br>";
echo "<strong>Valor do desconto: R$ " . number_format($valorDesconto, 2, ',', '.') . "</strong><br>";
echo "<h2>Valor final: R$ " . number_format($final, 2, ',', '.') . "</h2>";
?>
