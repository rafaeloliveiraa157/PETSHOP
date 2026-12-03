<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: listar_servicos.php");
    exit;
}

$consulta = $conexao->prepare("SELECT * FROM servicos WHERE id=?");

$consulta->execute([$id]);

$servico = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$servico) {
    header("Location: listar_servicos.php");
    exit;
}
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Editar serviço | Bicho Bom</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>

<body>

<main class="container pagina-formulario">

    <header class="topo">
        <img src="logo.png" alt="">
        <h1>Editar serviço</h1>
    </header>

    <section class="formulario">

        <form action="atualizar_servico.php" method="post">

            <input type="hidden" name="id" value="<?= (int)$servico["id"] ?>">

            <label>Nome</label>
            <input name="nome" required value="<?= htmlspecialchars($servico["nome"],ENT_QUOTES,"UTF-8") ?>">

            <label>Descrição</label>
            <input name="descricao" required value="<?= htmlspecialchars($servico["descricao"],ENT_QUOTES,"UTF-8") ?>">

            <label>Preço</label>
            <input type="number" name="preco" min="0.01" step="0.01" required value="<?= htmlspecialchars($servico["preco"]) ?>">

            <label>Data</label>
            <input type="date" name="data" required value="<?= htmlspecialchars($servico["data"]) ?>">

            <label>Horário</label>
            <input type="time" name="horario" required value="<?= htmlspecialchars(substr($servico["horario"],0,5)) ?>">

            <button>Salvar alterações</button>

        </form>

        <a href="listar_servicos.php">Voltar</a>

    </section>

</main>

</body>
</html>