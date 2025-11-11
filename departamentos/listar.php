<?php
include '../conexao.php';
$result = $conn->query("SELECT * FROM tb_departamentos");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Departamentos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Departamentos</h2>
<a href="adicionar.php" class="btn btn-primary mb-3">Adicionar</a>
<a href="../index.php" class="btn btn-secondary">Voltar</a>
<table class="table table-striped">
<thead><tr><th>ID</th><th>Nome</th><th>Ações</th></tr></thead>
<tbody>
<?php while($d = $result->fetch_assoc()): ?>
<tr>
  <td><?= $d['id'] ?></td>
  <td><?= $d['nome'] ?></td>
  <td>
    <a href="editar.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
    <a href="excluir.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-danger">Excluir</a>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</body>
</html>
