<?php

include 'conexao.php';

$id_usuario = $_POST['id_usuario'];
$descricao = $_POST['descricao'];
$setor = $_POST['setor'];
$prioridade = $_POST['prioridade'];

$sql = "INSERT INTO tarefas(
    id_usuario,
    descricao,
    setor,
    prioridade
)
VALUES(
    '$id_usuario',
    '$descricao',
    '$setor',
    '$prioridade'
)";

if($conexao->query($sql)){

    header("Location: ../gerenciamento.php?sucesso=1");

}else{

    echo "Erro ao cadastrar tarefa";

}

?>