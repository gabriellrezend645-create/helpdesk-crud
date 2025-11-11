<?php
include '../conexao.php';
$id = $_GET['id'];

// Buscar dados do chamado
$c = $conn->query("SELECT * FROM tb_chamados WHERE id=$id")->fetch_assoc();

// Buscar listas de usuários e departamentos
$usuarios = $conn->query("SELECT * FROM tb_usuarios");
$departamentos = $conn->query("SELECT * FROM tb_departamentos");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $usuario_id = $_POST['usuario_id'];
    $departamento_id = $_POST['departamento_id'];
    $status = $_POST['status'];

    $sql = "UPDATE tb_chamados 
            SET titulo='$titulo', descricao='$descricao', usuario_id='$usuario_id',
                departamento_id='$departamento_id', status='$status'
            WHERE id=$id";

    $conn->query($sql);
    header("Location: listar.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Chamado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Editar Chamado</h2>
<form method="post">
  <input type="text" name="titulo" value="<?= $c['titulo'] ?>" class="form-control mb-2" required>
  <textarea name="descricao" class="form-control mb-2"><?= $c['descricao'] ?></textarea>

  <label class="form-label">Usuário:</label>
  <select name="usuario_id" class="form-select mb-2">
    <?php while($u = $usuarios->fetch_assoc()): ?>
      <option value="<?= $u['id'] ?>" <?= $u['id'] == $c['usuario_id'] ? 'selected' : '' ?>>
        <?= $u['nome'] ?>
      </option>
    <?php endwhile; ?>
  </select>

  <label class="form-label">Departamento:</label>
  <select name="departamento_id" class="form-select mb-2">
    <?php while($d = $departamentos->fetch_assoc()): ?>
      <option value="<?= $d['id'] ?>" <?= $d['id'] == $c['departamento_id'] ? 'selected' : '' ?>>
        <?= $d['nome'] ?>
      </option>
    <?php endwhile; ?>
  </select>

  <label class="form-label">Status:</label>
  <select name="status" class="form-select mb-3">
    <option <?= $c['status'] == 'Aberto' ? 'selected' : '' ?>>Aberto</option>
    <option <?= $c['status'] == 'Em andamento' ? 'selected' : '' ?>>Em andamento</option>
    <option <?= $c['status'] == 'Fechado' ? 'selected' : '' ?>>Fechado</option>
  </select>

  <button class="btn btn-success">Salvar</button>
  <a href="listar.php" class="btn btn-secondary">Cancelar</a>
  <a href="listar.php" class="btn btn-secondary">Voltar</a>
</form>
</body>
</html>