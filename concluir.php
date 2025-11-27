<?php
require "../config/conexao.php";

$id = $_GET["id"];
$sql = $pdo->prepare("UPDATE tarefas SET concluida = 1 WHERE id=?");
$sql->execute([$id]);
header("Location: ../public/index.php");
