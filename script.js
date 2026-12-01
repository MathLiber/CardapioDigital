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
            $("#prato").val("");
            $("#bebida").val("");
            $("#fruta").val("");
        }
    }

    $("#dia").change(carregarDia);
    carregarDia();

    $("#formulario").submit(function(evento) {
        evento.preventDefault();

        $.post("api.php", $(this).serialize() + "&acao=salvar", function(resposta) {
            $("#mensagem").text(resposta);
            atualizarTabela();
            carregarDia();
        });
    });

    $("#limpar").click(function() {
        var dia = $("#dia").val();

        if (confirm("Deseja excluir o cardápio de " + dia + "?")) {
            $.post("api.php", { acao: "excluir", dia: dia }, function(resposta) {
                $("#mensagem").text(resposta);
                $("#prato").val("");
                $("#bebida").val("");
                $("#fruta").val("");
                delete cardapios[dia];
                atualizarTabela();
            });
        }
    });

    function atualizarTabela() {
        $.post("api.php", { acao: "consultar" }, function(dados) {
            var dias = ["Segunda", "Terça", "Quarta", "Quinta", "Sexta"];

            for (var i = 0; i < dias.length; i++) {
                var dia = dias[i];
                var prato = "A definir";
                var bebida = "A definir";
                var fruta = "A definir";

                if (dados[dia]) {
                    if (dados[dia].PRATO) prato = dados[dia].PRATO;
                    if (dados[dia].BEBIDA) bebida = dados[dia].BEBIDA;
                    if (dados[dia].FRUTA) fruta = dados[dia].FRUTA;
                }

                $("#prato-" + dia).text(prato);
                $("#bebida-" + dia).text(bebida);
                $("#fruta-" + dia).text(fruta);
            }
        }, "json");
    }
});
