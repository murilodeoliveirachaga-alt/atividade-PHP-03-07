<?php
session_start();

if (isset($_POST['comecar'])) {
    $_SESSION['nome'] = trim($_POST['nome']);
    $_SESSION['questao_atual'] = 0;
    $_SESSION['pontuacao'] = 0;

    if ($_SESSION['nome'] == '') {
        $_SESSION['nome'] = 'Jogador';
    }

    header('Location: quiz.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quiz com Session</title>
</head>
<body>

<h1>Quiz de Mecânica</h1>

<form method="post">
    <label>Digite seu nome:</label><br><br>
    <input type="text" name="nome" required><br><br>

    <button type="submit" name="comecar">Começar Quiz</button>
</form>

<br>

<a href="ranking.php">Ver Ranking</a>

</body>
</html>