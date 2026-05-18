<?php

include 'conexao.php';

$id = $_POST['id'];

$descricao = $_POST['descricao'];
$setor = $_POST['setor'];
$prioridade = $_POST['prioridade'];

$sql = "UPDATE tarefas
SET
descricao = '$descricao',
setor = '$setor',
prioridade = '$prioridade'
WHERE id_tarefa = '$id'";

if($conexao->query($sql)){

    header("Location: ../gerenciamento.php?sucesso=1");

}else{

    echo "Erro ao editar tarefa";

}

?>