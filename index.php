<?php
session_start(); if (!isset($_SESSION["usuario"])) { header("Location: login.html"); exit; }
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Painel | Bicho Bom</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>
<body>
    <div class="container pagina-menu">
        <header class="topo">
            <img src="logo.png" alt="Logo Bicho Bom">
            <h1>Bicho Bom</h1>
        </header>
        <h2>Bem-vindo, <?= htmlspecialchars($_SESSION["usuario"], ENT_QUOTES, "UTF-8") ?>!</h2>
        <nav class="menu">
            <a class="botao" href="cadastrar_servico.html">Cadastrar serviço</a>
            <a class="botao" href="listar_servicos.php">Listar serviços</a>
            <a class="botao" href="cadastrar_pet.html">Cadastrar pet</a>
            <a class="botao" href="listar_pets.php">Listar pets</a>
            <a class="botao" href="sobre.html">Sobre</a>
            <a class="botao sair" href="logout.php">Sair</a>
        </nav>
        <footer class="rodape">Bicho Bom · Cuidado e carinho para seu pet</footer>
    </div>
</body>
</html>






