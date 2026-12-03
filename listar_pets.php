<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$consulta = $conexao->prepare("SELECT * FROM pets ORDER BY nome");

$consulta->execute();

$resultado = $consulta;
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pets | Bicho Bom</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>

<body>

<main class="container">

    <header class="topo">
        <img src="logo.png" alt="">
        <h1>Pets cadastrados</h1>
    </header>

    <section class="painel">

        <p>
            <a class="botao" href="cadastrar_pet.html">+ Cadastrar pet</a>
        </p>

        <div class="tabela-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nome</th>
                        <th>Dono</th>
                        <th>Espécie</th>
                        <th>Raça</th>
                        <th>Sexo</th>
                        <th>Idade</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while($pet=$resultado->fetch(PDO::FETCH_ASSOC)){ ?>

                    <tr>

                        <td>
                            <?php if($pet["foto"]): ?>

                                <img class="foto-pet" src="uploads/<?= rawurlencode($pet["foto"]) ?>" alt="Foto de <?= htmlspecialchars($pet["nome"],ENT_QUOTES,"UTF-8") ?>">

                            <?php else: ?>

                                Sem foto

                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($pet["nome"],ENT_QUOTES,"UTF-8") ?></td>

                        <td><?= htmlspecialchars($pet["dono"],ENT_QUOTES,"UTF-8") ?></td>

                        <td><?= htmlspecialchars($pet["especie"],ENT_QUOTES,"UTF-8") ?></td>

                        <td><?= htmlspecialchars($pet["raca"],ENT_QUOTES,"UTF-8") ?></td>

                        <td><?= htmlspecialchars($pet["sexo"],ENT_QUOTES,"UTF-8") ?></td>

                        <td><?= (int)$pet["idade"] ?></td>

                        <td>
                            <a class="acao editar" href="editar_pet.php?id=<?= (int)$pet["id"] ?>">Editar</a>

                            <a class="acao excluir" href="excluir_pet.php?id=<?= (int)$pet["id"] ?>" onclick="return confirm('Excluir este pet?')">Excluir</a>
                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <a href="index.php">Voltar ao painel</a>

    </section>

</main>

</body>
</html>