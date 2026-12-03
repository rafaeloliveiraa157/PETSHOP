<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastrar_pet.html");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$dono = trim($_POST["dono"] ?? "");
$especie = $_POST["especie"] ?? "";
$raca = trim($_POST["raca"] ?? "");
$sexo = $_POST["sexo"] ?? "";
$idade = filter_input(INPUT_POST, "idade", FILTER_VALIDATE_INT);
$foto = null;

$especies = ["Cachorro", "Gato", "Ave", "Roedor", "Outro"];
$sexos = ["Macho", "Fêmea"];

if (!in_array($especie, $especies, true) || !in_array($sexo, $sexos, true) || $idade === false || $idade === null || $idade < 0) {
    die("Dados inválidos. <a href='cadastrar_pet.html'>Voltar</a>");
}

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
        die("Falha no envio da foto.");
    }

    $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

    if (!in_array($extensao, ["jpg", "jpeg", "png", "webp", "gif"], true)) {
        die("Formato inválido.");
    }

    if ($_FILES["foto"]["size"] > 2 * 1024 * 1024) {
        die("A foto deve ter até 2 MB.");
    }

    $foto = uniqid("pet_", true) . "." . $extensao;

    if (!move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/" . $foto)) {
        die("Erro ao salvar a foto.");
    }
}

$consulta = $conexao->prepare("INSERT INTO pets (nome,dono,especie,raca,sexo,idade,foto) VALUES (?,?,?,?,?,?,?)");

$consulta->execute([$nome, $dono, $especie, $raca, $sexo, $idade, $foto]);

header("Location: listar_pets.php");
exit;
?>