<?php
include '../conexao.php';

$sql = "SELECT c.id, c.titulo, c.status, c.data_abertura,
               u.nome AS usuario, d.nome AS departamento
        FROM tb_chamados c
        JOIN tb_usuarios u ON c.usuario_id = u.id
        JOIN tb_departamentos d ON c.departamento_id = d.id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Chamados</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

<div class="container">
  <h2 class="mb-4"> Chamados</h2>

  <div class="mb-3">
    <a href="adicionar.php" class="btn btn-primary">Novo Chamado</a>
    <a href="../index.php" class="btn btn-secondary">Voltar</a>
  </div>

  <table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Usuário</th>
        <th>Departamento</th>
        <th>Status</th>
        <th>Data</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
    <?php while($c = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['titulo']) ?></td>
        <td><?= htmlspecialchars($c['usuario']) ?></td>
        <td><?= htmlspecialchars($c['departamento']) ?></td>
        <td>
          <?php
          if ($c['status'] == 'Aberto') {
              echo "<span class='badge bg-primary'>Aberto</span>";
          } elseif ($c['status'] == 'Em andamento') {
              echo "<span class='badge bg-warning text-dark'>Em andamento</span>";
          } else {
              echo "<span class='badge bg-success'>Fechado</span>";
          }
          ?>
        </td>
        <td><?= $c['data_abertura'] ?></td>
        <td>
          <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="excluir.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Tem certeza que deseja excluir este chamado?')">Excluir</a>

          <?php if ($c['status'] != 'Fechado'): ?>
            <a href="finalizar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-success"
               onclick="return confirm('Deseja realmente finalizar este chamado?')">Finalizar</a>
          <?php else: ?>
            <span class="badge bg-secondary">Encerrado</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
