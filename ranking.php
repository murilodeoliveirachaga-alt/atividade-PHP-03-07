<?php
$arquivo = 'ranking.txt';
$ranking = [];

if (file_exists($arquivo)) {
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES);

    foreach ($linhas as $linha) {
        $dados = explode(';', $linha);

        if (count($dados) == 2) {
            $ranking[] = [
                'nome' => $dados[0],
                'pontuacao' => (int)$dados[1]
            ];
        }
    }
}

usort($ranking, function($a, $b) {
    return $b['pontuacao'] - $a['pontuacao'];
});

$ranking = array_slice($ranking, 0, 10);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ranking</title>
</head>
<body>

<h1>Ranking - Top 10</h1>

<?php if (count($ranking) > 0): ?>

    <ol>
        <?php foreach ($ranking as $jogador): ?>
            <li>
                <?php echo $jogador['nome']; ?> -
                <?php echo $jogador['pontuacao']; ?> pontos
            </li>
        <?php endforeach; ?>
    </ol>

<?php else: ?>

    <p>Nenhum jogador no ranking ainda.</p>

<?php endif; ?>

<br>

<a href="reiniciar.php">Novo Jogador</a>

</body>
</html>