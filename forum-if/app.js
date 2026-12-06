$(document).ready(function() {

    $("#identificacao").change(function() {

        let escolha = $("#identificacao").val();

        if (escolha == "nome") {
            $("#campoNome").show();
        } else {
            $("#campoNome").hide();
        }

    });

    $("#formulario").on("submit", function(evento) {

        evento.preventDefault();

        let identificacao = $("#identificacao").val();
        let nome = $("#nome").val();
        let categoria = $("#categoria").val();
        let nota = $("#nota").val();
        let texto = $("#texto").val();

        if (identificacao == "nome" && nome == "") {
            $("#mensagem").text("Digite seu nome.");
            return;
        }

        if (categoria == "") {
            $("#mensagem").text("Escolha uma categoria.");
            return;
        }

        if (nota == "") {
            $("#mensagem").text("Escolha uma nota.");
            return;
        }

        if (texto == "") {
            $("#mensagem").text("Escreva sua reclamação.");
            return;
        }

        $.ajax({

            url: "enviar.php",
            method: "POST",
            data: $("#formulario").serialize(),
            dataType: "text"

        }).done(function(resposta) {

            $("#mensagem").text(resposta);
            $("#texto").val("");
            $("#nome").val("");

        }).fail(function(resposta) {

            $("#mensagem").text(resposta.responseText);

        });

    });

});
