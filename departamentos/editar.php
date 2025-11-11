<?php
include '../conexao.php';
$id = $_GET['id'];
$d = $conn->query("SELECT * FROM tb_departamentos WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $conn->query("UPDATE tb_departamentos SET nome='$nome' WHERE id=$id");
    header("Location: listar.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Departamento</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Editar Departamento</h2>
<form method="post">
  <input type="text" name="nome" value="<?= $d['nome'] ?>" class="form-control mb-2" required>
  <button class="btn btn-success">Salvar</button>
  <a href="listar.php" class="btn btn-secondary">Cancelar</a>
  <a href="listar.php" class="btn btn-secondary">Voltar</a>
</form>
</body
