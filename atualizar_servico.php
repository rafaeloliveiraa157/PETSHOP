<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: listar_servicos.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: listar_servicos.php");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");
$preco = $_POST["preco"] ?? "";
$data = $_POST["data"] ?? "";
$horario = $_POST["horario"] ?? "";

$consulta = $conexao->prepare("UPDATE servicos SET nome=?,descricao=?,preco=?,data=?,horario=? WHERE id=?");

$consulta->execute([$nome, $descricao, $preco, $data, $horario, $id]);

header("Location: listar_servicos.php");
exit;
?>
