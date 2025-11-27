<?php
require "../config/conexao.php";

$id = $_POST["id"];
$titulo = $_POST["titulo"];
$descricao = $_POST["descricao"];

$sql = $pdo->prepare("UPDATE tarefas SET titulo=?, descricao=? WHERE id=?");
$sql->execute([$titulo, $descricao, $id]);

header("Location: ../public/index.php");
