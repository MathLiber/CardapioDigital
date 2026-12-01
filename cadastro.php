<?php
include "config.php";
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if ($nome == "" || $email == "" || $senha == "") {
        $mensagem = "Preencha todos os campos.";
    } else {
        $consulta = $pdo->prepare("SELECT ID FROM USUARIOS WHERE EMAIL = ?");
        $consulta->execute(array($email));

        if ($consulta->fetch()) {
            $mensagem = "Este e-mail já está cadastrado.";
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $consulta = $pdo->prepare("INSERT INTO USUARIOS (NOME, EMAIL, SENHA) VALUES (?, ?, ?)");
            $consulta->execute(array($nome, $email, $senha_hash));
            $mensagem = "Cadastro realizado! Agora você pode entrar.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Criar conta</title><link rel="stylesheet" href="style.css"></head>
<body>
    <main class="pagina-conta">
    <h1>Criar conta</h1>
    <form method="post" class="painel conta-form">
        <label>Nome:</label> <br>
        <input type="text" name="nome" required> <br>
        <label>E-mail:</label> <br>
        <input type="email" name="email" required><br>
        <label>Senha:</label><br><input type="password" name="senha" required>
        <br><br>
        <button type="submit">Cadastrar</button>
    </form>
    <p><?php echo htmlspecialchars($mensagem); ?></p>
    <a href="login.php">Já tenho uma conta</a> | <a href="index.php">Voltar ao cardápio</a>
    </main>
</body>
</html>
