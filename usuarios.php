<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuários</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1>Cadastro de Usuários</h1>

    <form action="backend/cadastrar_usuario.php" method="POST">

        <input type="text" name="nome" placeholder="Nome" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="text" name="setor" placeholder="Setor" required>

        <button type="submit">Cadastrar Usuário</button>

    </form>

</div>

</body>
</html>