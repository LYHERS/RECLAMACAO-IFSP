<?php

session_start();

include "conectar.php";

$erro = "";

if (isset($_POST['bv'])) {

    $bv = strtoupper(trim($_POST['bv']));
    $senhaDigitada = $_POST['senha'] ?? '';

    $sql = "SELECT * FROM alunos WHERE bv = ? AND senha = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$bv, $senhaDigitada]);

    $aluno = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($aluno != false) {

        $_SESSION['bv'] = $bv;
        header("Location: index.php");
        exit();

    } else {

        $erro = "BV ou senha incorreta!";

    }

}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Fórum do IF</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Fórum do IF</h1>
    <p><a href="admin.php">Área das autoridades</a></p>

    <h2>Login do aluno</h2>

    <form method="POST">

        <label>BV</label>
        <input type="text" name="bv" placeholder="Ex: BV23497" required>

        <label>Senha</label>
        <input type="password" name="senha" required>

        <button type="submit">Entrar</button>

        <p><?php echo $erro; ?></p>

    </form>

</body>
</html>
