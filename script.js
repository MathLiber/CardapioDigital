$(document).ready(function() {
    $("#editar").click(function() {
        $("#formulario").toggle();
    });

    function carregarDia() {
        var dia = $("#dia").val();
        if (cardapios[dia]) {
            $("#prato").val(cardapios[dia].PRATO_ID);
            $("#bebida").val(cardapios[dia].BEBIDA_ID);
            $("#fruta").val(cardapios[dia].FRUTA_ID);
        } else {
            $("#prato, #bebida, #fruta").val("");
        }
    }

    $("#dia").change(carregarDia);
    carregarDia();

    $("#formulario").submit(function(evento) {
        evento.preventDefault();
        $.post("api.php", $(this).serialize() + "&acao=salvar", function(resposta) {
            $("#mensagem").text(resposta);
            atualizarTabela();
        });
    });

    $("#limpar").click(function() {
        var dia = $("#dia").val();
        if (confirm("Deseja excluir o cardápio de " + dia + "?")) {
            $.post("api.php", { acao: "excluir", dia: dia }, function(resposta) {
                $("#mensagem").text(resposta);
                $("#prato, #bebida, #fruta").val("");
                atualizarTabela();
            });
        }
    });

    function atualizarTabela() {
        $.post("api.php", { acao: "consultar" }, function(dados) {
            cardapios = dados;
            var dias = ["Segunda", "Terça", "Quarta", "Quinta", "Sexta"];
            for (var i = 0; i < dias.length; i++) {
                var dia = dias[i];
                $("#prato-" + dia).text(dados[dia] && dados[dia].PRATO ? dados[dia].PRATO : "A definir");
                $("#bebida-" + dia).text(dados[dia] && dados[dia].BEBIDA ? dados[dia].BEBIDA : "A definir");
                $("#fruta-" + dia).text(dados[dia] && dados[dia].FRUTA ? dados[dia].FRUTA : "A definir");
            }
            carregarDia();
        }, "json");
    }

    // Cadastro e manutencao de pratos, bebidas e frutas
    function carregarItens() {
        var tipo = $("#tipo_item").val();
        $.post("api.php", { acao: "listar_itens", tipo: tipo }, function(itens) {
            $("#item_id").empty();
            for (var i = 0; i < itens.length; i++) {
                $("#item_id").append($('<option>', {
                    value: itens[i].ID,
                    text: itens[i].NOME
                }));
            }
            $("#item_nome").val("");
        }, "json");
    }

    $("#tipo_item").change(carregarItens);
    $("#item_id").change(function() {
        $("#item_nome").val($("#item_id option:selected").text());
    });

    $("#form_item").submit(function(evento) {
        evento.preventDefault();
        $.post("api.php", $(this).serialize() + "&acao=cadastrar_item&tipo=" + $("#tipo_item").val(), function(resposta) {
            $("#mensagem").text(resposta);
            carregarItens();
        });
    });

    $("#alterar_item").click(function() {
        $.post("api.php", {
            acao: "alterar_item",
            tipo: $("#tipo_item").val(),
            id: $("#item_id").val(),
            nome: $("#item_nome").val()
        }, function(resposta) {
            $("#mensagem").text(resposta);
            carregarItens();
        });
    });

    $("#excluir_item").click(function() {
        if (confirm("Deseja excluir este item?")) {
            $.post("api.php", {
                acao: "excluir_item",
                tipo: $("#tipo_item").val(),
                id: $("#item_id").val()
            }, function(resposta) {
                $("#mensagem").text(resposta);
                carregarItens();
            });
        }
    });

    if ($("#tipo_item").length) carregarItens();
});
