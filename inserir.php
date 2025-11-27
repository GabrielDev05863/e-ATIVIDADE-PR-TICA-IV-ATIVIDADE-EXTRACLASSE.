<?php
session_start();
require "../config/conexao.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = filter_input(INPUT_POST, "titulo", FILTER_SANITIZE_SPECIAL_CHARS);
    $descricao = filter_input(INPUT_POST, "descricao", FILTER_SANITIZE_SPECIAL_CHARS);

    $sql = $pdo->prepare("INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)");
    $sql->execute([$_SESSION["usuario_id"], $titulo, $descricao]);

    header("Location: ../public/index.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Tarefa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
      
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <a href="../public/index.php">Dashboard</a>
        <a href="inserir.php">Nova Tarefa</a>
        <a href="../public/logout.php">Sair</a>
    </div>

    <!-- CONTEÚDO -->
    <div class="container">
        <h2>Criar Nova Tarefa</h2>

        <form method="POST">
            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" name="titulo" id="titulo" required>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea name="descricao" id="descricao" rows="4"></textarea>
            </div>

            <button type="submit" class="btn">Salvar Tarefa</button>
        </form>
    </div>

</body>
</html>
