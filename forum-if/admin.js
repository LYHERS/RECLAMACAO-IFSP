function carregar() {

    let categoria = $("#filtroCategoria").val();
    let status = $("#filtroStatus").val();

    $.ajax({

        url: "listar.php",
        method: "GET",
        data: { categoria: categoria, status: status },
        dataType: "html"

    }).done(function(resposta) {

        $("#lista").html(resposta);

    }).fail(function() {

        $("#lista").html("<tr><td colspan='6'>Erro ao carregar.</td></tr>");

    });

}

function mudarStatus(id, novoStatus) {

    $.ajax({

        url: "atualizar.php",
        method: "POST",
        data: { id: id, status: novoStatus },
        dataType: "text"

    }).done(function() {

        carregar();

    }).fail(function(resposta) {

        alert(resposta.responseText);

    });

}

function excluir(id) {

    let certeza = confirm("Deseja excluir esta reclamação?");

    if (certeza == true) {

        $.ajax({

            url: "excluir.php",
            method: "POST",
            data: { id: id },
            dataType: "text"

        }).done(function() {

            carregar();

        }).fail(function(resposta) {

            alert(resposta.responseText);

        });

    }

}

$(document).ready(function() {

    carregar();

    $("#filtroCategoria").change(function() {
        carregar();
    });

    $("#filtroStatus").change(function() {
        carregar();
    });

});
