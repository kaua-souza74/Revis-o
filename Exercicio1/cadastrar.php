<!-- Essa página é a lista de clientes -->

<!-- Começo php -->
<?php

include 'conexao.php';

$result = $conexao->query("SELECT * FROM cliente");
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Lista de Clientess</h1>
        <a href="./form.php" class="btn">Cadastrar Novo</a>
        <a href="./index.php" class="btn">Voltar</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>


            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id_cliente'] ?></td>
                    <td><?= $row['nome_cliente'] ?></td>
                    <td><?= $row['email_cliente'] ?></td>
                    <td><?= $row['telefone_cliente'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>
