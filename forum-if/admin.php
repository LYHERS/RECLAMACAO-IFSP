<?php

$bv_certo = "BV00001";
$senha_certa = "diretoria2026";

$liberado = false;
$erro = "";

if (isset($_POST['bv'])) {

    $bv_digitado = strtoupper(trim($_POST['bv']));
    $senha_digitada = $_POST['senha'] ?? '';

    if ($bv_digitado == $bv_certo && $senha_digitada == $senha_certa) {
        $liberado = true;
    } else {
        $erro = "BV ou senha incorreta!";
    }

}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel - Fórum do IF</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Fórum do IF - Autoridades</h1>
    <p><a href="index.php">Voltar para o fórum</a></p>

<?php if ($liberado == false) { ?>

    <form method="POST">
        <label>BV</label>
        <input type="text" name="bv" placeholder="Ex: BV00001">

        <label>Senha</label>
        <input type="password" name="senha">

        <button type="submit">Entrar</button>
        <p><?php echo $erro; ?></p>
    </form>

<?php } else { ?>

    <h2>Reclamações recebidas</h2>

    <label>Filtrar por categoria</label>
    <select id="filtroCategoria">
        <option value="">Todas</option>
        <option>Professores</option>
        <option>Disciplinas/matérias</option>
        <option>Cantina</option>
        <option>Infraestrutura</option>
        <option>Atendimento</option>
        <option>Outros</option>
    </select>

    <label>Filtrar por status</label>
    <select id="filtroStatus">
        <option value="">Todos</option>
        <option>Pendente</option>
        <option>Em andamento</option>
        <option>Concluída</option>
    </select>

    <table>
        <thead>
            <tr>
                <th>Quem</th>
                <th>Categoria</th>
                <th>Nota</th>
                <th>Reclamação</th>
                <th>Status</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody id="lista">
        </tbody>
    </table>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="admin.js"></script>

<?php } ?>

</body>
</html>
