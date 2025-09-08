<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Reservar Sala</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Reservar Sala de Reunião</h2>
        <form action="processar_reserva.php" method="POST">
            <label>Nome do Solicitante:</label>
            <input type="text" name="nome" required>

            <label>Data da Reunião:</label>
            <input type="date" name="data" required>

            <label>Horário:</label>
            <input type="time" name="horario" required>

            <button type="submit">Reservar</button>
        </form>
        <a href="index.php">Ver Reservas</a>
    </div>
</body>
</html>
