<?php

include 'backend/conexao.php';

$usuarios = $conexao->query("SELECT * FROM usuarios");

$aFazer = $conexao->query("
SELECT tarefas.*, usuarios.nome
FROM tarefas
INNER JOIN usuarios
ON tarefas.id_usuario = usuarios.id_usuario
WHERE status = 'a fazer'
");

$fazendo = $conexao->query("
SELECT tarefas.*, usuarios.nome
FROM tarefas
INNER JOIN usuarios
ON tarefas.id_usuario = usuarios.id_usuario
WHERE status = 'fazendo'
");

$concluido = $conexao->query("
SELECT tarefas.*, usuarios.nome
FROM tarefas
INNER JOIN usuarios
ON tarefas.id_usuario = usuarios.id_usuario
WHERE status = 'concluido'
");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>TaskSync</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="topbar">

    <div class="logo">
        TaskSync
    </div>

    <div class="status-info">

        <div class="status-box">
            A Fazer
        </div>

        <div class="status-box">
            Fazendo
        </div>

        <div class="status-box">
            Concluído
        </div>

    </div>

</div>

<div class="dashboard-grid">

    

    <div class="painel-formulario">

        

        <div class="container">

            <h1>Cadastrar Usuário</h1>

            <form
            action="backend/cadastrar_usuario.php"
            method="POST">

                <input
                type="text"
                name="nome"
                placeholder="Nome"
                required>

                <input
                type="email"
                name="email"
                placeholder="Email"
                required>

                <button type="submit">
                    Cadastrar Usuário
                </button>

            </form>

        </div>

        

        <div class="container">

            <h1>Cadastrar Tarefa</h1>

            <form
            action="backend/cadastrar_tarefa.php"
            method="POST">

                <select
                name="id_usuario"
                required>

                    <option value="">
                        Selecione um usuário
                    </option>

                    <?php while($usuario = $usuarios->fetch_assoc()) { ?>

                        <option
                        value="<?= $usuario['id_usuario'] ?>">

                            <?= $usuario['nome'] ?>

                        </option>

                    <?php } ?>

                </select>

                <textarea
                name="descricao"
                placeholder="Descrição da tarefa"
                required></textarea>

                <input
                type="text"
                name="setor"
                placeholder="Setor"
                required>

                <select
                name="prioridade"
                required>

                    <option value="">
                        Prioridade
                    </option>

                    <option value="baixa">
                        Baixa
                    </option>

                    <option value="media">
                        Média
                    </option>

                    <option value="alta">
                        Alta
                    </option>

                </select>

                <button type="submit">
                    Cadastrar Tarefa
                </button>

            </form>

        </div>

    </div>

   

    <div class="painel-kanban">

        <div class="board">

          

            <div class="coluna">

                <h2>A Fazer</h2>

                <?php while($tarefa = $aFazer->fetch_assoc()) { ?>

                    <div class="card">

                        <h3>
                            <?= $tarefa['nome'] ?>
                        </h3>

                        <p>
                            <?= $tarefa['descricao'] ?>
                        </p>

                        <span
                        class="prioridade <?= $tarefa['prioridade'] ?>">

                            <?= ucfirst($tarefa['prioridade']) ?>

                        </span>

                        <div class="acoes">

                            <a
                            class="btn-status"
                            href="backend/atualizar_status.php?id=<?= $tarefa['id_tarefa'] ?>&status=fazendo">

                                Fazer

                            </a>

                            <a
                            class="btn-editar"
                            href="editar.php?id=<?= $tarefa['id_tarefa'] ?>">

                                Editar

                            </a>

                            <a
                            class="btn-excluir"
                            href="backend/excluir_tarefa.php?id=<?= $tarefa['id_tarefa'] ?>">

                                Excluir

                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

         

            <div class="coluna">

                <h2>Fazendo</h2>

                <?php while($tarefa = $fazendo->fetch_assoc()) { ?>

                    <div class="card">

                        <h3>
                            <?= $tarefa['nome'] ?>
                        </h3>

                        <p>
                            <?= $tarefa['descricao'] ?>
                        </p>

                        <span
                        class="prioridade <?= $tarefa['prioridade'] ?>">

                            <?= ucfirst($tarefa['prioridade']) ?>

                        </span>

                        <div class="acoes">

                            <a
                            class="btn-status"
                            href="backend/atualizar_status.php?id=<?= $tarefa['id_tarefa'] ?>&status=concluido">

                                Concluir

                            </a>

                            <a
                            class="btn-editar"
                            href="editar.php?id=<?= $tarefa['id_tarefa'] ?>">

                                Editar

                            </a>

                            <a
                            class="btn-excluir"
                            href="backend/excluir_tarefa.php?id=<?= $tarefa['id_tarefa'] ?>">

                                Excluir

                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

            

            <div class="coluna">

                <h2>Concluído</h2>

                <?php while($tarefa = $concluido->fetch_assoc()) { ?>

                    <div class="card">

                        <h3>
                            <?= $tarefa['nome'] ?>
                        </h3>

                        <p>
                            <?= $tarefa['descricao'] ?>
                        </p>

                        <span
                        class="prioridade <?= $tarefa['prioridade'] ?>">

                            <?= ucfirst($tarefa['prioridade']) ?>

                        </span>

                        <div class="acoes">

                            <a
                            class="btn-editar"
                            href="editar.php?id=<?= $tarefa['id_tarefa'] ?>">

                                Editar

                            </a>

                            <a
                            class="btn-excluir"
                            href="backend/excluir_tarefa.php?id=<?= $tarefa['id_tarefa'] ?>">

                                Excluir

                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<script src="js/script.js"></script>

</body>
</html>