<?php
header('Content-Type: application/json');
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "alunosanna";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die(json_encode(['falha' => 'Falhou na conexão: ' . $conexao->connect_error]));
}

$sql = "SELECT * FROM Alunos";
$alunos = $conexao->query($sql);

$lista_alunos = [];
if ($alunos) { 
    $lista_alunos = $alunos->fetch_all(MYSQLI_ASSOC);
}

$conexao->close();
echo json_encode($lista_alunos);
?>