<?php
session_start();

if (!isset($_SESSION['quiz'])) {
    echo "Quiz não iniciado. Vá para o menu e inicie o quiz.";
    exit;
}

$pos = $_SESSION['pos'];
$perg = $_SESSION['quiz'][$pos];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Pergunta</title></head>
<body>
    <h3><?php echo ($pos+1) . " - " . htmlspecialchars($perg['pergunta']); ?></h3>

    <form action="responder.php" method="POST">
        <input type="radio" name="resp" value="A" required> A) <?php echo htmlspecialchars($perg['a']); ?><br>
        <input type="radio" name="resp" value="B"> B) <?php echo htmlspecialchars($perg['b']); ?><br>
        <input type="radio" name="resp" value="C"> C) <?php echo htmlspecialchars($perg['c']); ?><br>
        <input type="radio" name="resp" value="D"> D) <?php echo htmlspecialchars($perg['d']); ?><br>
        <input type="radio" name="resp" value="E"> E) <?php echo htmlspecialchars($perg['e']); ?><br>
        <br>
        <button type="submit">Confirmar</button>
    </form>
</body>
</html>
