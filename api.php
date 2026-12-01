<?php
include "config.php";

$acao = isset($_POST["acao"]) ? $_POST["acao"] : "";

if (in_array($acao, array("salvar", "excluir", "cadastrar_item", "alterar_item", "excluir_item"))) {
    if (!isset($_SESSION["usuario_id"])) {
        http_response_code(403);
        exit("Você precisa entrar para fazer alterações.");
    }
}

if ($acao == "salvar") {
    $dia = isset($_POST["dia"]) ? $_POST["dia"] : "";
    $prato = isset($_POST["prato_id"]) && $_POST["prato_id"] != "" ? $_POST["prato_id"] : null;
    $bebida = isset($_POST["bebida_id"]) && $_POST["bebida_id"] != "" ? $_POST["bebida_id"] : null;
    $fruta = isset($_POST["fruta_id"]) && $_POST["fruta_id"] != "" ? $_POST["fruta_id"] : null;
    $dias = array("Segunda", "Terça", "Quarta", "Quinta", "Sexta");

    if (!in_array($dia, $dias)) exit("Dia inválido.");

    $consulta = $pdo->prepare("SELECT ID FROM CARDAPIO WHERE DIA = ?");
    $consulta->execute(array($dia));
    if ($consulta->fetch()) {
        $consulta = $pdo->prepare("UPDATE CARDAPIO SET PRATO_ID = ?, BEBIDA_ID = ?, FRUTA_ID = ? WHERE DIA = ?");
        $consulta->execute(array($prato, $bebida, $fruta, $dia));
    } else {
        $consulta = $pdo->prepare("INSERT INTO CARDAPIO (DIA, PRATO_ID, BEBIDA_ID, FRUTA_ID) VALUES (?, ?, ?, ?)");
        $consulta->execute(array($dia, $prato, $bebida, $fruta));
    }
    echo "Cardápio salvo com sucesso!";
}

if ($acao == "excluir") {
    $dia = isset($_POST["dia"]) ? $_POST["dia"] : "";
    $consulta = $pdo->prepare("DELETE FROM CARDAPIO WHERE DIA = ?");
    $consulta->execute(array($dia));
    echo "Cardápio excluído!";
}

if ($acao == "consultar") {
    $sql = "SELECT CARDAPIO.DIA, CARDAPIO.PRATO_ID, CARDAPIO.BEBIDA_ID, CARDAPIO.FRUTA_ID,
            PRATO_PRINCIPAL.NOME AS PRATO, BEBIDA.NOME AS BEBIDA, FRUTA.NOME AS FRUTA
            FROM CARDAPIO
            LEFT JOIN PRATO_PRINCIPAL ON CARDAPIO.PRATO_ID = PRATO_PRINCIPAL.ID
            LEFT JOIN BEBIDA ON CARDAPIO.BEBIDA_ID = BEBIDA.ID
            LEFT JOIN FRUTA ON CARDAPIO.FRUTA_ID = FRUTA.ID";
    $resultado = $pdo->query($sql);
    $dados = array();
    while ($linha = $resultado->fetch(PDO::FETCH_ASSOC)) $dados[$linha["DIA"]] = $linha;
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
}

if ($acao == "listar_itens") {
    $tabelas = array("prato" => "PRATO_PRINCIPAL", "bebida" => "BEBIDA", "fruta" => "FRUTA");
    $tipo = isset($_POST["tipo"]) ? $_POST["tipo"] : "";
    if (!isset($tabelas[$tipo])) exit("Tipo inválido.");
    $resultado = $pdo->query("SELECT ID, NOME FROM " . $tabelas[$tipo] . " ORDER BY NOME");
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($resultado->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
}

if ($acao == "cadastrar_item" || $acao == "alterar_item" || $acao == "excluir_item") {
    $tabelas = array("prato" => "PRATO_PRINCIPAL", "bebida" => "BEBIDA", "fruta" => "FRUTA");
    $tipo = isset($_POST["tipo"]) ? $_POST["tipo"] : "";
    if (!isset($tabelas[$tipo])) exit("Tipo inválido.");
    $tabela = $tabelas[$tipo];

    if ($acao == "cadastrar_item") {
        $nome = trim($_POST["nome"]);
        if ($nome == "") exit("Informe o nome.");
        $consulta = $pdo->prepare("INSERT INTO $tabela (NOME) VALUES (?)");
        $consulta->execute(array($nome));
        echo "Item cadastrado!";
    }

    if ($acao == "alterar_item") {
        $id = $_POST["id"];
        $nome = trim($_POST["nome"]);
        if ($nome == "" || $id == "") exit("Preencha os dados.");
        $consulta = $pdo->prepare("UPDATE $tabela SET NOME = ? WHERE ID = ?");
        $consulta->execute(array($nome, $id));
        echo "Item alterado!";
    }

    if ($acao == "excluir_item") {
        $id = $_POST["id"];
        try {
            $consulta = $pdo->prepare("DELETE FROM $tabela WHERE ID = ?");
            $consulta->execute(array($id));
            echo "Item excluído!";
        } catch (PDOException $erro) {
            echo "Não é possível excluir: este item está sendo usado em um cardápio.";
        }
    }
}
?>
