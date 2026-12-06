<?php

session_start();

if (!isset($_SESSION['bv'])) {
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fórum do IF</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Fórum do IF</h1>
    <p>
        Logado como: <b><?php echo $_SESSION['bv']; ?></b> |
        <a href="logout.php">Sair</a> |
        <a href="admin.php">Área das autoridades</a>
    </p>

    <h2>Registrar reclamação</h2>

    <p>Reclamação anônima: cada BV pode enviar apenas 1 a cada 24 horas.</p>

    <form id="formulario">

        <label>Identificação</label>
        <select name="identificacao" id="identificacao">
            <option value="anonimo">Anônimo</option>
            <option value="nome">Informar meu nome</option>
        </select>

        <div id="campoNome" style="display: none;">
            <label>Nome</label>
            <input type="text" name="nome" id="nome">
        </div>

        <label>Categoria</label>
        <select name="categoria" id="categoria">
            <option value="">Selecione...</option>
            <option>Professores</option>
            <option>Disciplinas/matérias</option>
            <option>Cantina</option>
            <option>Infraestrutura</option>
            <option>Atendimento</option>
            <option>Outros</option>
        </select>

        <label>Nota de insatisfação (0 a 5)</label>
        <select name="nota" id="nota">
            <option value="">Selecione...</option>
            <option>0</option>
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
            <option>5</option>
        </select>

        <label>Sua reclamação</label>
        <textarea name="texto" id="texto" rows="5"></textarea>

        <button type="submit">Enviar</button>

        <p id="mensagem"></p>

    </form>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="app.js"></script>
</body>
</html>
