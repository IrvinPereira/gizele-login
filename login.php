<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    
</body>
</html><?php
session_start();
include "banco.php";

if (isset($_POST["entrar"])) {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

  if ($usuario && password_verify($senha, $usuario["senha"])) {

    $_SESSION["usuario"] = $usuario["nome"];

    header("Location: inicio.php");
    exit;

} else {
    echo "Email ou senha incorretos!";
}
exit;

    } else {
        echo "Email ou senha incorretos!";
    }

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body>

    <h2>Login</h2>

    <form method="POST">

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required>
        <br><br>

       <a href="image.png"> <button type="submit" name="entrar"></a>
            Entrar
        </button>

    </form>

    <br>

    <a href="index.php">Ainda não tenho cadastro</a>

</body>
</html>