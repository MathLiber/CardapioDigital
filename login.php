<?php
include "config.php";
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    $consulta = $pdo->prepare("SELECT * FROM USUARIOS WHERE EMAIL = ?");
    $consulta->execute(array($email));
    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario["SENHA"])) {
        $_SESSION["usuario_id"] = $usuario["ID"];
        $_SESSION["usuario_nome"] = $usuario["NOME"];
        header("Location: index.php");
        exit;
    } else {
        $mensagem = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Entrar</title><link rel="stylesheet" href="style.css"></head>
<body>
    <main class="pagina-conta">
    <h1>Entrar</h1>
    <form method="post" class="painel conta-form">
        <label>E-mail:</label><br><input type="email" name="email" required><br>
        <label>Senha:</label><br><input type="password" name="senha" required><br><br>
        <button type="submit">Entrar</button>
    </form>
    <p><?php echo htmlspecialchars($mensagem); ?></p>
    <a href="cadastro.php">Criar uma conta</a> | <a href="index.php">Voltar ao cardápio</a>
    </main>
</body>
</html>
