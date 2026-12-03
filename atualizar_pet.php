<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: listar_pets.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: listar_pets.php");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$dono = trim($_POST["dono"] ?? "");
$especie = $_POST["especie"] ?? "";
$raca = trim($_POST["raca"] ?? "");
$sexo = $_POST["sexo"] ?? "";
$idade = filter_input(INPUT_POST, "idade", FILTER_VALIDATE_INT);
$foto = $_POST["foto_atual"] ?? null;

$especies = ["Cachorro", "Gato", "Ave", "Roedor", "Outro"];
$sexos = ["Macho", "Fêmea"];

if (!in_array($especie, $especies, true) || !in_array($sexo, $sexos, true) || $idade === false || $idade === null || $idade < 0) {
    die("Dados inválidos.");
}

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
        die("Falha no envio da foto.");
    }

    $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

    if (!in_array($extensao, ["jpg", "jpeg", "png", "webp", "gif"], true) || $_FILES["foto"]["size"] > 2 * 1024 * 1024) {
        die("Foto inválida (JPG, PNG, WEBP ou GIF até 2 MB).");
    }

    $foto = uniqid("pet_", true) . "." . $extensao;

    if (!move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/" . $foto)) {
        die("Erro ao salvar a foto.");
    }
}

$consulta = $conexao->prepare("UPDATE pets SET nome=?,dono=?,especie=?,raca=?,sexo=?,idade=?,foto=? WHERE id=?");

$consulta->execute([$nome, $dono, $especie, $raca, $sexo, $idade, $foto, $id]);

header("Location: listar_pets.php");
exit;
?>