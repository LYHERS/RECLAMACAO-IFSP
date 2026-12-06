<?php

include "conectar.php";

$id = $_POST['id'] ?? '';

if ($id == '') {
    http_response_code(400);
    exit('ID inválido.');
}

$sql = "DELETE FROM reclamacoes WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

echo "Reclamação excluída!";

?>
