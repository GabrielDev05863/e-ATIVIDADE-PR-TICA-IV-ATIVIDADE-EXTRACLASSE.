<?php
session_start();
require "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $senha = $_POST["senha"];

    $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $sql->execute([$email]);

    if ($sql->rowCount() === 1) {
        $usuario = $sql->fetch();

        if (password_verify($senha, $usuario["senha"])) {
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];
            header("Location: index.php");
            exit();
        }
    }

    $erro = "Email ou senha incorretos!";
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
<h2>Login</h2>



<form method="POST" class="form-login">
    <div class="form-group">
        <label for="email">Email</label>
        <input class="input" type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="senha">Senha</label>
        <input class="input" type="password" id="senha" name="senha" required>
    </div>

    <button type="submit" class="btn btn-primary">Entrar</button>

    <p class="erro"><?= $erro ?? "" ?></p>

    <p>Não tem uma conta? <a href="registrar.php">Registre-se</a></p>
</form>



</body>
