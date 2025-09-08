<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "loja";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $produto = $conn->real_escape_string($_POST['produto']);
    $nota = (int)$_POST['nota'];
    $comentario = $conn->real_escape_string($_POST['comentario']);

    $sql = "INSERT INTO feedbacks (produto, nota, comentario) VALUES ('$produto', '$nota', '$comentario')";

    if ($conn->query($sql) === TRUE) {
        echo "<div style='font-family:Arial; max-width:600px; margin:50px auto; background:#f1f1f1; padding:20px; border-radius:10px; text-align:center;'>
                <h2>Obrigado pelo seu feedback!</h2>
                <p><b>Produto:</b> $produto</p>
                <p><b>Nota:</b> $nota</p>
                <p><b>Comentário:</b> $comentario</p>
                <a href='feedback.php' style='display:inline-block; margin-top:15px; padding:10px 20px; background:#007BFF; color:white; text-decoration:none; border-radius:5px;'>Enviar outro feedback</a>
              </div>";
    } else {
        echo "Erro: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
