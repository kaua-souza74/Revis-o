<?php
$servername = "localhost";
$username = "root"; // ajuste se necessário
$password = ""; // senha do MySQL
$dbname = "loja";

// Conexão com o banco
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Buscar feedbacks
$sql = "SELECT produto, nota, comentario, data_envio FROM feedbacks ORDER BY data_envio DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Feedbacks</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; margin-bottom: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th { background: #333; color: white; }
        tr:hover { background: #f1f1f1; }
        .nota {
            font-weight: bold;
            color: #ffbf00ff;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
        .btn:hover { background: #333; }
        @media (max-width: 600px) {
            table, th, td {
                display: block;
                width: 100%;
            }
            th {
                display: none;
            }
            td {
                border: none;
                padding: 10px;
                border-bottom: 1px solid #ddd;
            }
            td:before {
                content: attr(data-label);
                font-weight: bold;
                display: block;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Feedbacks Recebidos</h2>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Produto</th>
                    <th>Nota</th>
                    <th>Comentário</th>
                    <th>Data</th>
                </tr>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td data-label="Produto"><?= htmlspecialchars($row['produto']) ?></td>
                        <td data-label="Nota" class="nota"><?= $row['nota'] ?>/5</td>
                        <td data-label="Comentário"><?= htmlspecialchars($row['comentario']) ?></td>
                        <td data-label="Data"><?= date("d/m/Y H:i", strtotime($row['data_envio'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="text-align:center;">Nenhum feedback enviado ainda.</p>
        <?php endif; ?>

        <div style="text-align:center;">
            <a href="feedback.php" class="btn">Dar um Feedback</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
