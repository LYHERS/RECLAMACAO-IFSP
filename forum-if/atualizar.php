<?php

include "conectar.php";

$id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? '';

if ($status != "Pendente" && $status != "Em andamento" && $status != "Concluída") {
    http_response_code(400);
    exit('Status inválido.');
}

if ($id == '') {
    http_response_code(400);
    exit('ID inválido.');
}

$sql = "UPDATE reclamacoes SET status = ? WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$status, $id]);

echo "Status atualizado!";

?>
