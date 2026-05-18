<?php

include 'conexao.php';

$nome = $_POST['nome'];
$email = $_POST['email'];

$sql = "INSERT INTO usuarios(nome, email)
VALUES('$nome', '$email')";

if($conexao->query($sql)){

    header("Location: ../gerenciamento.php");

}else{

    echo "Erro ao cadastrar usuário";

}

?>