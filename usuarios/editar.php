<?php
include '../conexao.php';
$id = $_GET['id'];
$u = $conn->query("SELECT * FROM tb_usuarios WHERE id=$id")->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $cargo = $_POST['cargo'];
    $conn->query("UPDATE tb_usuarios SET nome='$nome', email='$email', cargo='$cargo' WHERE id=$id");
    header("Location: listar.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Usuário</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Editar Usuário</h2>
<form method="post">
  <input type="text" name="nome" value="<?= $u['nome'] ?>" class="form-control mb-2">
  <input type="email" name="email" value="<?= $u['email'] ?>" class="form-control mb-2">
  <input type="text" name="cargo" value="<?= $u['cargo'] ?>" class="form-control mb-2">
  <button class="btn btn-success">Salvar</button>
   <a href="listar.php" class="btn btn-secondary">Voltar</a>
</form>
</body>
</html>
