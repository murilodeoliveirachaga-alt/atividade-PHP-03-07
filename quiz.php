<?php
session_start();
include 'perguntas.php';

if (!isset($_SESSION['nome'])) {
    header('Location: index.php');
    exit;
}

if (isset($_POST['responder'])) {
    $resposta = $_POST['resposta'];
    $questaoAtual = $_SESSION['questao_atual'];

    if ($resposta == $perguntas[$questaoAtual]['correta']) {
        $_SESSION['pontuacao']++;
    }

    $_SESSION['questao_atual']++;

    if ($_SESSION['questao_atual'] >= count($perguntas)) {
        header('Location: resultado.php');
        exit;
    }
}

$questaoAtual = $_SESSION['questao_atual'];
$questao = $perguntas[$questaoAtual];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quiz</title>
</head>
<body>

<h1>Quiz de Mecânica</h1>

<p>Jogador: <?php echo $_SESSION['nome']; ?></p>
<p>Questão <?php echo $questaoAtual + 1; ?> de <?php echo count($perguntas); ?></p>

<h2><?php echo $questao['pergunta']; ?></h2>

<form method="post">
    <?php foreach ($questao['alternativas'] as $indice => $alternativa): ?>
        <input type="radio" name="resposta" value="<?php echo $indice; ?>" required>
        <?php echo $alternativa; ?>
        <br><br>
    <?php endforeach; ?>

    <button type="submit" name="responder">Responder</button>
</form>

<br>

<a href="reiniciar.php">Encerrar Quiz</a>

</body>
</html>