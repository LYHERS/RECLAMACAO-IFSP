<?php

include "conectar.php";

$categoria = $_GET['categoria'] ?? '';
$status = $_GET['status'] ?? '';

if ($categoria == '' && $status == '') {

    $stmt = $pdo->prepare("SELECT * FROM reclamacoes ORDER BY id DESC");
    $stmt->execute();

} else if ($categoria != '' && $status == '') {

    $stmt = $pdo->prepare("SELECT * FROM reclamacoes WHERE categoria = ? ORDER BY id DESC");
    $stmt->execute([$categoria]);

} else if ($categoria == '' && $status != '') {

    $stmt = $pdo->prepare("SELECT * FROM reclamacoes WHERE status = ? ORDER BY id DESC");
    $stmt->execute([$status]);

} else {

    $stmt = $pdo->prepare("SELECT * FROM reclamacoes WHERE categoria = ? AND status = ? ORDER BY id DESC");
    $stmt->execute([$categoria, $status]);

}

$dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($dados) == 0) {
    echo "<tr><td colspan='6'>Nenhuma reclamação encontrada.</td></tr>";
    exit();
}

foreach ($dados as $linha) {

    $id = $linha['id'];

    if ($linha['nome'] == '') {
        $quem = "Anônimo";
    } else {
        $quem = $linha['nome'];
    }

    if ($linha['status'] == "Pendente") {
        $cor = "pendente";
        $simbolo = "";
    } else if ($linha['status'] == "Em andamento") {
        $cor = "andamento";
        $simbolo = "";
    } else {
        $cor = "concluida";
        $simbolo = "✓ ";
    }

    $marca1 = "";
    $marca2 = "";
    $marca3 = "";

    if ($linha['status'] == "Pendente") {
        $marca1 = "selected";
    }
    if ($linha['status'] == "Em andamento") {
        $marca2 = "selected";
    }
    if ($linha['status'] == "Concluída") {
        $marca3 = "selected";
    }

    $quem = htmlspecialchars($quem);
    $categoriaLinha = htmlspecialchars($linha['categoria']);
    $texto = htmlspecialchars($linha['texto']);

    echo "<tr>";
    echo "<td>" . $quem . "</td>";
    echo "<td>" . $categoriaLinha . "</td>";
    echo "<td>" . $linha['nota'] . "</td>";
    echo "<td>" . $texto . "</td>";

    echo "<td>";
    echo "<span class='status " . $cor . "'>" . $simbolo . $linha['status'] . "</span><br>";
    echo "<select onchange='mudarStatus(" . $id . ", this.value)'>";
    echo "<option " . $marca1 . ">Pendente</option>";
    echo "<option " . $marca2 . ">Em andamento</option>";
    echo "<option " . $marca3 . ">Concluída</option>";
    echo "</select>";
    echo "</td>";

    echo "<td><button onclick='excluir(" . $id . ")'>Excluir</button></td>";
    echo "</tr>";

}

?>
