<?php
include '../conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $cargo = $_POST['cargo'];
    $conn->query("INSERT INTO tb_usuarios (nome, email, cargo) VALUES ('$nome', '$email', '$cargo')");
    header("Location: listar.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Novo Usuário</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Novo Usuário</h2>
<form method="post">
  <input type="text" name="nome" class="form-control mb-2" placeholder="Nome" required>
  <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
  <input type="text" name="cargo" class="form-control mb-2" placeholder="Cargo">
  <button class="btn btn-success">Salvar</button>
  <a href="listar.php" class="btn btn-secondary">Voltar</a>
</form>
</body>
</html>
