<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$database = "revisao";

$conexao = mysqli_connect($host, $usuario, $senha, $database);

if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}



?>