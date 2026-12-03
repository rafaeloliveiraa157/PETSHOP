<?php
include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro_funcionario.html");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

$consulta = $conexao->prepare("SELECT id FROM funcionarios WHERE email = ?");

$consulta->execute([$email]);

if ($consulta->rowCount() > 0) {
    die("E-mail já cadastrado. <a href='cadastro_funcionario.html'>Voltar</a>");
}

$hash = password_hash($senha, PASSWORD_DEFAULT);

$consulta = $conexao->prepare("INSERT INTO funcionarios (nome,email,senha) VALUES (?,?,?)");

if ($consulta->execute([$nome, $email, $hash])) {
    echo "Funcionário cadastrado. <a href='login.html'>Entrar</a>";
} else {
    echo "Erro ao cadastrar funcionário.";
}
?>