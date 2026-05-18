<?php
include 'backend/conexao.php';

$usuarios = $conexao->query("SELECT * FROM usuarios");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Tarefas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1>Cadastro de Tarefas</h1>

    <form action="backend/cadastrar_tarefa.php" method="POST">

        <select name="id_usuario" required>
            <option value="">Selecione um usuário</option>

            <?php while($usuario = $usuarios->fetch_assoc()) { ?>
                <option value="<?= $usuario['id_usuario'] ?>">
                    <?= $usuario['nome'] ?>
                </option>
            <?php } ?>
        </select>

        <textarea name="descricao" placeholder="Descrição" required></textarea>

        <input type="text" name="setor" placeholder="Setor" required>

        <select name="prioridade" required>
            <option value="">Selecione</option>
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select>

        <button type="submit">Cadastrar Tarefa</button>

    </form>

</div>

</body>
</html>