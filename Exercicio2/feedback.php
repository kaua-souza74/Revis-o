<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback de Produtos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
        h2 { text-align: center; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea, button, a {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover { background: #2b2b2bff; }
        .btn-link {
            text-align: center;
            display: block;
            background: #ffbf00ff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            padding: 10px;
            transition: 0.3s;
        }
        .btn-link:hover { background: #ffbf00ff; }
        @media (max-width: 600px) {
            .container { padding: 15px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Feedback de Produto</h2>
        <form action="processar_feedback.php" method="POST">
            <label for="produto">Nome do Produto:</label>
            <input type="text" id="produto" name="produto" required>

            <label for="nota">Nota (1 a 5):</label>
            <select id="nota" name="nota" required>
                <option value="">Selecione</option>
                <option value="1">1 - Péssimo</option>
                <option value="2">2 - Ruim</option>
                <option value="3">3 - Regular</option>
                <option value="4">4 - Bom</option>
                <option value="5">5 - Excelente</option>
            </select>

            <label for="comentario">Comentário:</label>
            <textarea id="comentario" name="comentario" rows="4" required></textarea>

            <button type="submit">Enviar Feedback</button>
        </form>

        <!-- Botão extra para ir à lista -->
        <a href="listar_feedbacks.php" class="btn-link">Ver Feedbacks</a>
    </div>
</body>
</html>
