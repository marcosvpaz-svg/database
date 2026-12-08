<?php
$alunos = [
    "Ana" => 8.5,
    "Lucas" => 6.0,
    "Pedro" => 7.5,
    "Maria" => 9.0,
    "João" => 5.5
];

$soma = 0;

echo "<h2>Notas dos Alunos</h2>";

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Nome</th><th>Nota</th><th>Situação</th></tr>";

foreach ($alunos as $nome => $nota) {
    $soma += $nota;

    if ($nota >= 7) {
        $situacao = "Aprovado";
    } else {
        $situacao = "Reprovado";
    }

    echo "<tr>";
    echo "<td>$nome</td>";
    echo "<td>$nota</td>";
    echo "<td>$situacao</td>";
    echo "</tr>";
}

echo "</table>";

$media = $soma / count($alunos);

echo "<h3>Média geral da turma: " . number_format($media, 2, ',', '.') . "</h3>";
?>
