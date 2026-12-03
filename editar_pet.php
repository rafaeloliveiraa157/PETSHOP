<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: listar_pets.php");
    exit;
}

$consulta = $conexao->prepare("SELECT * FROM pets WHERE id=?");

$consulta->execute([$id]);

$pet = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$pet) {
    header("Location: listar_pets.php");
    exit;
}

$especies = ["Cachorro", "Gato", "Ave", "Roedor", "Outro"];
$sexos = ["Macho", "Fêmea"];
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Editar pet | Bicho Bom</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>

<body>

<main class="container pagina-formulario">

    <header class="topo">
        <img src="logo.png" alt="">
        <h1>Editar pet</h1>
    </header>

    <section class="formulario">

        <form action="atualizar_pet.php" method="post" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= (int)$pet["id"] ?>">

            <input type="hidden" name="foto_atual" value="<?= htmlspecialchars($pet["foto"]??"",ENT_QUOTES,"UTF-8") ?>">

            <label>Nome</label>
            <input name="nome" required value="<?= htmlspecialchars($pet["nome"],ENT_QUOTES,"UTF-8") ?>">

            <label>Dono</label>
            <input name="dono" required value="<?= htmlspecialchars($pet["dono"],ENT_QUOTES,"UTF-8") ?>">

            <label>Espécie</label>

            <select name="especie" required>

                <?php foreach($especies as $opcao){ ?>

                    <option value="<?= $opcao ?>" <?= $pet["especie"]===$opcao?"selected":"" ?>>
                        <?= $opcao ?>
                    </option>

                <?php } ?>

            </select>

            <label>Raça</label>
            <input name="raca" required value="<?= htmlspecialchars($pet["raca"],ENT_QUOTES,"UTF-8") ?>">

            <label>Sexo</label>

            <select name="sexo" required>

                <?php foreach($sexos as $opcao){ ?>

                    <option value="<?= $opcao ?>" <?= $pet["sexo"]===$opcao?"selected":"" ?>>
                        <?= $opcao ?>
                    </option>

                <?php } ?>

            </select>

            <label>Idade</label>
            <input type="number" name="idade" min="0" required value="<?= (int)$pet["idade"] ?>">

            <label>Trocar foto (opcional; até 2 MB)</label>
            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,.gif">

            <button>Salvar alterações</button>

        </form>

        <a href="listar_pets.php">Voltar</a>

    </section>

</main>

</body>
</html>