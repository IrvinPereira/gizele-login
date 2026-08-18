<?php

$servidor = "localhost:3307";
$usuario = "root";
$senha = "";
$banco = "cadastro";

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro ao conectar com o banco de dados: " . $conn->connect_error);
}

?>