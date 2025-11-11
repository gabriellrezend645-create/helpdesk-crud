<?php
include '../conexao.php';
$id = $_GET['id'];
$conn->query("DELETE FROM tb_usuarios WHERE id=$id");
header("Location: listar.php");
