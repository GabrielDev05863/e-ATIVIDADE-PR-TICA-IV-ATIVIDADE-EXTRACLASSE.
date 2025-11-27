<?php
require_once __DIR__ . "/../config/conexao.php";

session_start();

$erro = "";

require "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = filter_input(INPUT_POST, "nome", FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

    $sql = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    $sql->execute([$nome, $email, $senha]);

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrar</title>
</head>
<body>
    <h2>Criar Conta</h2>

    <?php if ($erro): ?>
        <p style="color:red;"><?= $erro ?></p>
    <?php endif; ?>

    <form method="POST">
        Nome: <br>
        <input type="text" name="nome"><br><br>

        Email: <br>
        <input type="email" name="email"><br><br>

        Senha: <br>
        <input type="password" name="senha"><br><br>

        <button type="submit">Registrar</button>
    </form>

    <a href="login.php">Já tem conta? Fazer login</a>
</body>
</html>

