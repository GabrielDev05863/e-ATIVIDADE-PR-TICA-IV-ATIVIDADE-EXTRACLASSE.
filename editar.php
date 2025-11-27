<?php
session_start();
require "../config/conexao.php";



$id = $_GET["id"];
$sql = $pdo->prepare("SELECT * FROM tarefas WHERE id = ?");
$sql->execute([$id]);
$tarefa = $sql->fetch();
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>



<!DOCTYPE html>
<html>
<head>
    <title>Editar Tarefa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <h2 class="title">Editar Tarefa</h2>

    <form method="POST" action="atualizar.php" class="form">

        <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">

        <div class="form-group">
            <label for="titulo">Título</label>
            <input class="input" type="text" id="titulo" name="titulo" value="<?= $tarefa['titulo'] ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea class="textarea" id="descricao" name="descricao" rows="4"><?= $tarefa['descricao'] ?></textarea>
        </div>

        <button class="btn btn-primary">Salvar</button>

    </form>

</div>

</body>
</html>
