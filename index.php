<?php
include "config.php";

$dias = array("Segunda", "Terça", "Quarta", "Quinta", "Sexta");

$sql = "SELECT CARDAPIO.ID, CARDAPIO.DIA, CARDAPIO.PRATO_ID, CARDAPIO.BEBIDA_ID, CARDAPIO.FRUTA_ID,
        PRATO_PRINCIPAL.NOME AS PRATO, BEBIDA.NOME AS BEBIDA, FRUTA.NOME AS FRUTA
        FROM CARDAPIO
        LEFT JOIN PRATO_PRINCIPAL ON CARDAPIO.PRATO_ID = PRATO_PRINCIPAL.ID
        LEFT JOIN BEBIDA ON CARDAPIO.BEBIDA_ID = BEBIDA.ID
        LEFT JOIN FRUTA ON CARDAPIO.FRUTA_ID = FRUTA.ID";
$resultado = $pdo->query($sql);
$cardapios = array();

while ($linha = $resultado->fetch(PDO::FETCH_ASSOC)) {
    $cardapios[$linha["DIA"]] = $linha;
}

$pratos = $pdo->query("SELECT * FROM PRATO_PRINCIPAL ORDER BY NOME")->fetchAll(PDO::FETCH_ASSOC);
$bebidas = $pdo->query("SELECT * FROM BEBIDA ORDER BY NOME")->fetchAll(PDO::FETCH_ASSOC);
$frutas = $pdo->query("SELECT * FROM FRUTA ORDER BY NOME")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio Semanal</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <h1>Cardápio Semanal</h1>
    <div class="acesso"><p>
        <?php if (isset($_SESSION["usuario_id"])) { ?>
            Olá, <?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?>!
            <a href="sair.php">Sair</a>
        <?php } else { ?>
            Você está acessando como visitante.
            <a href="login.php">Entrar</a> | <a href="cadastro.php">Criar conta</a>
        <?php } ?>
    </p></div>

    <table id="tabela">
        <tr>
            <?php foreach ($dias as $dia) { ?>
                <th><?php echo $dia; ?></th>
            <?php } ?>
        </tr>
        <tr>
            <?php foreach ($dias as $dia) { ?>
                <td id="prato-<?php echo $dia; ?>"><?php echo isset($cardapios[$dia]["PRATO"]) ? $cardapios[$dia]["PRATO"] : "A definir"; ?></td>
            <?php } ?>
        </tr>
        <tr>
            <?php foreach ($dias as $dia) { ?>
                <td id="bebida-<?php echo $dia; ?>"><?php echo isset($cardapios[$dia]["BEBIDA"]) ? $cardapios[$dia]["BEBIDA"] : "A definir"; ?></td>
            <?php } ?>
        </tr>
        <tr>
            <?php foreach ($dias as $dia) { ?>
                <td id="fruta-<?php echo $dia; ?>"><?php echo isset($cardapios[$dia]["FRUTA"]) ? $cardapios[$dia]["FRUTA"] : "A definir"; ?></td>
            <?php } ?>
        </tr>
    </table>

    <?php if (isset($_SESSION["usuario_id"])) { ?>
    <button id="editar">Editar Cardápio</button>

    <form id="formulario" class="painel" style="display:none;">
        <h2>Editar cardápio</h2>

        <label>Dia:</label>
        <select name="dia" id="dia">
            <?php foreach ($dias as $dia) { ?>
                <option value="<?php echo $dia; ?>"><?php echo $dia; ?></option>
            <?php } ?>
        </select>

        <label>Prato principal:</label>
        <select name="prato_id" id="prato">
            <option value="">A definir</option>
            <?php foreach ($pratos as $item) { ?>
                <option value="<?php echo $item["ID"]; ?>"><?php echo htmlspecialchars($item["NOME"]); ?></option>
            <?php } ?>
        </select>

        <label>Bebida:</label>
        <select name="bebida_id" id="bebida">
            <option value="">A definir</option>
            <?php foreach ($bebidas as $item) { ?>
                <option value="<?php echo $item["ID"]; ?>"><?php echo htmlspecialchars($item["NOME"]); ?></option>
            <?php } ?>
        </select>

        <label>Fruta:</label>
        <select name="fruta_id" id="fruta">
            <option value="">A definir</option>
            <?php foreach ($frutas as $item) { ?>
                <option value="<?php echo $item["ID"]; ?>"><?php echo htmlspecialchars($item["NOME"]); ?></option>
            <?php } ?>
        </select>

        <button type="submit">Salvar</button>
        <button type="button" id="limpar">Excluir cardápio do dia</button>
    </form>

    <hr>
    <div class="gerenciar">
    <h2>Gerenciar alimentos</h2>
    <p>Escolha o tipo de item para cadastrar, alterar ou excluir.</p>
    <label for="tipo_item">Tipo:</label>
    <select id="tipo_item">
        <option value="prato">Prato principal</option>
        <option value="bebida">Bebida</option>
        <option value="fruta">Fruta</option>
    </select>
    <form id="form_item">
        <label>Itens cadastrados:</label>
        <select id="item_id" name="id"></select><br>
        <label>Nome:</label>
        <input type="text" id="item_nome" name="nome" required>
        <button type="submit" id="salvar_item">Cadastrar</button>
        <button type="button" id="alterar_item">Alterar</button>
        <button type="button" id="excluir_item">Excluir</button>
    </form>
    </div>
    <?php } ?>

    <p id="mensagem"></p>
    <script>
        var cardapios = <?php echo json_encode($cardapios, JSON_UNESCAPED_UNICODE); ?>;
    </script>
</body>
</html>
