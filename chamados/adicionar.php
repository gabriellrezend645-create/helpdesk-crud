<?php
include '../conexao.php';
$usuarios = $conn->query("SELECT * FROM tb_usuarios");
$departamentos = $conn->query("SELECT * FROM tb_departamentos");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $usuario_id = $_POST['usuario_id'];
    $departamento_id = $_POST['departamento_id'];
    $conn->query("INSERT INTO tb_chamados (titulo, descricao, usuario_id, departamento_id)
                  VALUES ('$titulo', '$descricao', '$usuario_id', '$departamento_id')");
    header("Location: listar.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Novo Chamado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Novo Chamado</h2>
<form method="post">
  <input type="text" name="titulo" class="form-control mb-2" placeholder="Título" required>
  <textarea name="descricao" class="form-control mb-2" placeholder="Descrição"></textarea>
  <select name="usuario_id" class="form-select mb-2">
    <?php while($u = $usuarios->fetch_assoc()): ?>
      <option value="<?= $u['id'] ?>"><?= $u['nome'] ?></option>
    <?php endwhile; ?>
  </select>
  <select name="departamento_id" class="form-select mb-2">
    <?php while($d = $departamentos->fetch_assoc()): ?>
      <option value="<?= $d['id'] ?>"><?= $d['nome'] ?></option>
    <?php endwhile; ?>
  </select>
  <button class="btn btn-success">Salvar</button>
  <a href="listar.php" class="btn btn-secondary">Voltar</a>
</form>
</body>
</html>
