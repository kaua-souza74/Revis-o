<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];

    $sql = "INSERT INTO reservas (nome, data, horario) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $data, $horario);

    if ($stmt->execute()) {
        echo "<h2>Reserva feita com sucesso!</h2>";
        echo "<p><strong>Nome:</strong> $nome</p>";
        echo "<p><strong>Data:</strong> $data</p>";
        echo "<p><strong>Horário:</strong> $horario</p>";
        echo '<a href="index.php">Ver Lista de Reservas</a>';
    } else {
        echo "Erro ao fazer reserva: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
