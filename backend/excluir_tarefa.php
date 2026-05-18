<?php

include 'conexao.php';

$id = $_GET['id'];

$sql = "DELETE FROM tarefas
WHERE id_tarefa = '$id'";

$conexao->query($sql);

header("Location: ../gerenciamento.php");

?>