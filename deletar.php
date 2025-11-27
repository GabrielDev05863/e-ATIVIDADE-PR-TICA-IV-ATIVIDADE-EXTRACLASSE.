<?php
require "../config/conexao.php";

$id = $_GET["id"];
$sql = $pdo->prepare("DELETE FROM tarefas WHERE id=?");
$sql->execute([$id]);
header("Location: ../public/index.php");
