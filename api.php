<?php
include "config.php";

$acao = $_POST["acao"];

if ($acao == "salvar") {
    $dia = $_POST["dia"];
    $prato = $_POST["prato_id"];
    $bebida = $_POST["bebida_id"];
    $fruta = $_POST["fruta_id"];

    $dias = array("Segunda", "Terça", "Quarta", "Quinta", "Sexta");

    if (!in_array($dia, $dias)) {
        echo "Dia inválido";
        exit;
    }

    if ($prato == "") $prato = null;
    if ($bebida == "") $bebida = null;
    if ($fruta == "") $fruta = null;

    $consulta = $pdo->prepare("SELECT ID FROM CARDAPIO WHERE DIA = ?");
    $consulta->execute(array($dia));
    $registro = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($registro) {
        $sql = "UPDATE CARDAPIO SET PRATO_ID = ?, BEBIDA_ID = ?, FRUTA_ID = ? WHERE DIA = ?";
        $consulta = $pdo->prepare($sql);
        $consulta->execute(array($prato, $bebida, $fruta, $dia));
    } else {
        $sql = "INSERT INTO CARDAPIO (DIA, PRATO_ID, BEBIDA_ID, FRUTA_ID) VALUES (?, ?, ?, ?)";
        $consulta = $pdo->prepare($sql);
        $consulta->execute(array($dia, $prato, $bebida, $fruta));
    }

    echo "Cardápio salvo com sucesso!";
}

if ($acao == "excluir") {
    $dia = $_POST["dia"];
    $consulta = $pdo->prepare("DELETE FROM CARDAPIO WHERE DIA = ?");
    $consulta->execute(array($dia));
    echo "Cardápio excluído!";
}

if ($acao == "consultar") {
    $sql = "SELECT CARDAPIO.DIA, PRATO_PRINCIPAL.NOME AS PRATO, BEBIDA.NOME AS BEBIDA, FRUTA.NOME AS FRUTA
            FROM CARDAPIO
            LEFT JOIN PRATO_PRINCIPAL ON CARDAPIO.PRATO_ID = PRATO_PRINCIPAL.ID
            LEFT JOIN BEBIDA ON CARDAPIO.BEBIDA_ID = BEBIDA.ID
            LEFT JOIN FRUTA ON CARDAPIO.FRUTA_ID = FRUTA.ID";
    $resultado = $pdo->query($sql);
    $dados = array();

    while ($linha = $resultado->fetch(PDO::FETCH_ASSOC)) {
        $dados[$linha["DIA"]] = $linha;
    }

    echo json_encode($dados);
}
?>
