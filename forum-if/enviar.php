<?php

session_start();

include "conectar.php";

if (!isset($_SESSION['bv'])) {
    http_response_code(403);
    exit('Faça login para enviar.');
}

$bv = $_SESSION['bv'];

$identificacao = $_POST['identificacao'] ?? '';
$nome = trim($_POST['nome'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$nota = trim($_POST['nota'] ?? '');
$texto = trim($_POST['texto'] ?? '');

if ($categoria == '' || $nota == '' || $texto == '') {
    http_response_code(400);
    exit('Preencha todos os campos.');
}

if ($nota < 0 || $nota > 5) {
    http_response_code(400);
    exit('A nota deve ser de 0 a 5.');
}

$anonimo = 0;

if ($identificacao == 'anonimo') {
    $nome = '';
    $anonimo = 1;
}

if ($identificacao == 'nome' && $nome == '') {
    http_response_code(400);
    exit('Digite seu nome.');
}

if ($anonimo == 1) {

    $sql = "SELECT TIMESTAMPDIFF(MINUTE, data_envio, NOW()) AS minutos
            FROM reclamacoes
            WHERE bv = ? AND anonimo = 1
            ORDER BY id DESC
            LIMIT 1";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$bv]);

    $ultima = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($ultima != false) {

        $minutos = $ultima['minutos'];

        if ($minutos < 1440) {

            $faltam = 1440 - $minutos;
            $horas = floor($faltam / 60);
            $resto = $faltam % 60;

            http_response_code(400);
            exit("Você já enviou uma reclamação anônima. Aguarde mais " . $horas . "h e " . $resto . "min para enviar outra.");

        }

    }

}

$sql = "INSERT INTO reclamacoes (nome, bv, anonimo, categoria, nota, texto) VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([$nome, $bv, $anonimo, $categoria, $nota, $texto]);

echo "Reclamação enviada com sucesso!";

?>
