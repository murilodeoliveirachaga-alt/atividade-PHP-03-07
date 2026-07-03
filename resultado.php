<?php
session_start();
require_once 'perguntas.php';

if (!isset($_SESSION['nome'])) {
    header('Location: index.php');
    exit;
}

$arquivo = 'ranking.txt';

if (!isset($_SESSION['salvou_ranking'])) {
    $nome = $_SESSION['nome'];
    $pontuacao = $_SESSION['pontuacao'];

    $linha = $nome . ';' . $pontuacao . PHP_EOL;
    file_put_contents($arquivo, $linha, FILE_APPEND);

    $_SESSION['salvou_ranking'] = true;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Resultado Final</h1>

    <p>Jogador: <?php echo htmlspecialchars($_SESSION['nome']); ?></p>
    <p>Pontuação: <?php echo $_SESSION['pontuacao']; ?> de <?php echo count($perguntas); ?></p>

    <a href="ranking.php">Ver Ranking</a><br><br>
    <a href="reiniciar.php">Novo Jogador</a>
</body>
</html>
