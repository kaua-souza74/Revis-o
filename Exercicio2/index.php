<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 450px;
            width: 100%;
        }
        h1 {
            margin-bottom: 20px;
            color: #333;
        }
        p {
            color: #555;
            margin-bottom: 30px;
        }
        .btn {
            display: block;
            margin: 10px 0;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-feedback {
            background: #333
;
            color: white;
        }
        .btn-feedback:hover { background: #333; }

        .btn-lista {
            background: #cda30eff;
            color: white;
        }
        .btn-lista:hover { background: #cda30eff; }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sistema de Feedback</h1>
        <p>Bem-vindo! Escolha uma das opções abaixo:</p>

        <a href="feedback.php" class="btn btn-feedback">Dar um Feedback</a>
        <a href="listar_feedbacks.php" class="btn btn-lista">Ver Feedbacks</a>
    </div>
</body>
</html>
