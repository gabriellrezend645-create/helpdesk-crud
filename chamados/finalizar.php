<?php
include '../conexao.php';
$id = $_GET['id'];

$sql = "UPDATE tb_chamados SET status='Fechado' WHERE id=$id";
$conn->query($sql);

echo "<script>
    alert('✅ Chamado finalizado com sucesso!');
    window.location.href = 'listar.php';
</script>";
?>
