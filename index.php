<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <?php
include "banco.php";

if(isset($_POST["cadastrar"])){
    $sql="INSERT INTO usuarios(nome,nascimento,endereco,sexo,email,senha)
          VALUES(?,?,?,?,?,?)";
    $s=$conn->prepare($sql);
    $senha=password_hash($_POST["senha"],PASSWORD_DEFAULT);
    $s->bind_param("ssssss",$_POST["nome"],$_POST["nascimento"],
        $_POST["endereco"],$_POST["sexo"],$_POST["email"],$senha);
    $s->execute();
}

if(isset($_GET["excluir"]))
    $conn->query("DELETE FROM usuarios WHERE id=".$_GET["excluir"]);

$r=$conn->query("SELECT * FROM usuarios");
?>

<h2>Cadastro</h2>

<form method="POST">
<input name="nome" placeholder="Nome" required>
<input type="date" name="nascimento" required>
<input name="endereco" placeholder="Endereço" required>
<input name="sexo" placeholder="Sexo" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="senha" placeholder="Senha" required>
<button name="cadastrar">Cadastrar</button>
</form>

<h2>Usuários cadastrados</h2>

<div class="usuarios">

<?php while ($u = $r->fetch_assoc()): ?>

    <div class="usuario">
        <strong><?= $u["nome"] ?></strong><br>
        <?= $u["email"] ?><br>

        <a href="?excluir=<?= $u["id"] ?>">
            Excluir
        </a>
    </div>

<?php endwhile; ?>

</div>

<a class="login" href="login.php">Ir para Login</a>

<a href="login.php">Login</a>
    
</body>
</html>