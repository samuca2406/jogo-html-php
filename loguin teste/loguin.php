<?php
session_start();
include_once("conexao.php");

if (!isset($_POST['nome']) || !isset($_POST['senha'])) {
    echo "Preencha os campos!";
    exit;
}

$nome = mysqli_real_escape_string($conexao, $_POST['nome']);
$senha = mysqli_real_escape_string($conexao, $_POST['senha']);

$sql = "SELECT * FROM usuarios WHERE nome='$nome' LIMIT 1";
$result = mysqli_query($conexao, $sql);
$usuario = mysqli_fetch_assoc($result);

if (!$usuario) {
    echo "Usuário não encontrado!";
    exit;
}

// checar bloqueio por tempo (se tiver)
if (!empty($usuario['bloqueado_until']) && strtotime($usuario['bloqueado_until']) > time()) {
    echo "Conta bloqueada até: " . $usuario['bloqueado_until'];
    exit;
}

if ($usuario['senha'] == $senha) {
    // login OK
    $_SESSION['id'] = $usuario['id'];
    $_SESSION['nome'] = $usuario['nome'];

    // resetar tentativas e desbloquear
    mysqli_query($conexao, "UPDATE usuarios SET tentativas=0, bloqueado_until=NULL WHERE id=" . $usuario['id']);

    header("Location: menu.php");
    exit;
} else {
    // senha errada
    $t = $usuario['tentativas'] + 1;

    if ($t >= 3) {
        // bloqueia por 1 minuto (simples)
        $bloqueio = date("Y-m-d H:i:s", strtotime("+1 minute"));
        mysqli_query($conexao, "UPDATE usuarios SET tentativas=3, bloqueado_until='$bloqueio' WHERE id=" . $usuario['id']);
        echo "Senha errada! Conta bloqueada por 1 minuto.";
    } else {
        mysqli_query($conexao, "UPDATE usuarios SET tentativas=$t WHERE id=" . $usuario['id']);
        echo "Senha errada! Tentativa: $t de 3";
    }
}
?>
