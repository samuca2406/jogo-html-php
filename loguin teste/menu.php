<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: loguin.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Menu</title></head>
<body>
    <h2>Bem vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></h2>

    <a href="quiz.php">Iniciar Quiz</a><br>
    <a href="placar.php">Ver Placar</a><br>
    <a href="logout.php">Sair</a><br>
</body>
</html>
