<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$pesquisa = trim($_GET["pesquisa"] ?? "");

$consulta = $conexao->prepare("SELECT * FROM servicos WHERE nome LIKE ? ORDER BY data, horario");

$consulta->execute(["%$pesquisa%"]);

$resultado = $consulta;
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Serviços | Bicho Bom</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>

<body>

<main class="container">

    <header class="topo">
        <img src="logo.png" alt="">
        <h1>Serviços</h1>
    </header>

    <section class="painel">

        <form class="busca" method="get">

            <input name="pesquisa" value="<?= htmlspecialchars($pesquisa, ENT_QUOTES, "UTF-8") ?>" placeholder="Buscar pelo nome">

            <button>Buscar</button>

        </form>

        <p>
            <a class="botao" href="cadastrar_servico.html">+ Cadastrar serviço</a>
        </p>

        <div class="tabela-wrap">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while($servico=$resultado->fetch(PDO::FETCH_ASSOC)){ ?>

                    <tr>

                        <td><?= (int)$servico["id"] ?></td>

                        <td><?= htmlspecialchars($servico["nome"],ENT_QUOTES,"UTF-8") ?></td>

                        <td><?= htmlspecialchars($servico["descricao"],ENT_QUOTES,"UTF-8") ?></td>

                        <td>R$ <?= number_format((float)$servico["preco"],2,',','.') ?></td>

                        <td><?= date('d/m/Y',strtotime($servico["data"])) ?></td>

                        <td><?= htmlspecialchars(substr($servico["horario"],0,5)) ?></td>

                        <td>
                            <a class="acao editar" href="editar_servico.php?id=<?= (int)$servico["id"] ?>">Editar</a>

                            <a class="acao excluir" href="excluir_servico.php?id=<?= (int)$servico["id"] ?>" onclick="return confirm('Excluir este serviço?')">Excluir</a>
                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <a href="index.php">Voltar ao painel</a>

    </section>

    <footer class="rodape">Bicho Bom · Serviços</footer>

</main>

</body>
</html>