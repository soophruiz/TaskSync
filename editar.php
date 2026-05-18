<?php

include 'backend/conexao.php';

$id = $_GET['id'];

$sql = "SELECT * FROM tarefas
WHERE id_tarefa = '$id'";

$resultado = $conexao->query($sql);

$tarefa = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Tarefa</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <h1>Editar Tarefa</h1>

    <form action="backend/editar_tarefa.php" method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= $tarefa['id_tarefa'] ?>"
        >

        <textarea
            name="descricao"
            required
        ><?= $tarefa['descricao'] ?></textarea>

        <input
            type="text"
            name="setor"
            value="<?= $tarefa['setor'] ?>"
            required
        >

        <select name="prioridade" required>

            <option value="baixa"
            <?= $tarefa['prioridade'] == 'baixa' ? 'selected' : '' ?>>
                Baixa
            </option>

            <option value="media"
            <?= $tarefa['prioridade'] == 'media' ? 'selected' : '' ?>>
                Média
            </option>

            <option value="alta"
            <?= $tarefa['prioridade'] == 'alta' ? 'selected' : '' ?>>
                Alta
            </option>

        </select>

        <button type="submit">
            Salvar Alterações
        </button>

    </form>

</div>

</body>
</html>