<?php
session_start(); include "config/conexao.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: login.html"); exit; }
$email = trim($_POST["email"] ?? ""); $senha = $_POST["senha"] ?? "";
$consulta = $conexao->prepare("SELECT * FROM funcionarios WHERE email = ?"); $consulta->execute([$email]); $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
if ($resultado && password_verify($senha, $resultado["senha"])) { session_regenerate_id(true); $_SESSION["usuario"] = $resultado["nome"]; header("Location: index.php"); exit; }
echo "E-mail ou senha incorretos. <a href='login.html'>Tentar novamente</a>";
?>
