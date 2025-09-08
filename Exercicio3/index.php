<?php
include 'db.php';
$result = $conn->query("SELECT * FROM reservas ORDER BY data, horario");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Reservas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Reservas de Sala</h2>
        <a href="reserva.php">Fazer Nova Reserva</a>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Registrado em</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= htmlspecialchars($row['data']) ?></td>
                    <td><?= htmlspecialchars($row['horario']) ?></td>
                    <td><?= htmlspecialchars($row['criado_em']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
