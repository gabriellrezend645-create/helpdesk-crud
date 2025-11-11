<?php
include '../conexao.php';
$id = $_GET['id'];
$conn->query("DELETE FROM tb_departamentos WHERE id=$id");
header("Location: listar.php");
