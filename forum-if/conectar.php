<?php

$servidor = "localhost";
$porta = "3306";
$banco = "forum_if";
$usuario = "root";
$senha = "";

try {

    $pdo = new PDO("mysql:host=$servidor;port=$porta;dbname=$banco", $usuario, $senha);

} catch (PDOException $e) {

    echo "Erro na conexão: " . $e->getMessage();
    exit();

}

?>
