
<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Início</title>
    <link rel="stylesheet" href="inicio.css">
</head>

<body>

    <h2>Login realizado com sucesso!</h2>

    <p>Bem-vindo, <?= $_SESSION["usuario"] ?>!</p>


</body>
</html>