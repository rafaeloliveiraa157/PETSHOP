<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($id) {
    $consulta = $conexao->prepare("DELETE FROM servicos WHERE id=?");
    $consulta->execute([$id]);
}

header("Location: listar_servicos.php");
exit;
?>