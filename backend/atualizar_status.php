<?php

include 'conexao.php';

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE tarefas
SET status = '$status'
WHERE id_tarefa = '$id'";

$conexao->query($sql);

header("Location: ../gerenciamento.php");

?>