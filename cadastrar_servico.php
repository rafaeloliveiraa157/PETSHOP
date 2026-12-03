<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastrar_servico.html");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");
$preco = $_POST["preco"] ?? "";
$data = $_POST["data"] ?? "";
$horario = $_POST["horario"] ?? "";

$consulta = $conexao->prepare("INSERT INTO servicos (nome,descricao,preco,data,horario) VALUES (?,?,?,?,?)");

if ($consulta->execute([$nome, $descricao, $preco, $data, $horario])) {
    header("Location: listar_servicos.php");
    exit;
}

echo "Erro ao cadastrar serviço.";
?>