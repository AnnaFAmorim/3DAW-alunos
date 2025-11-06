<?php
header('Content-Type: application/json');

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "alunosanna";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die(json_encode(['falha' => 'Falha na conexao']));
}
$matricula_aluno = $_GET['matricula'];
$sql = $conexao->prepare("SELECT * FROM Alunos WHERE matricula = ?");
$sql->bind_param("s", $matricula_aluno);
$sql->execute();

$resultado = $sql->get_result();

if ($resultado->num_rows > 0) {
    $aluno = $resultado->fetch_assoc();
    echo json_encode($aluno);
} else {
    echo json_encode(['falha' => 'aluno não existe']);
}

$sql->close();
$conexao->close();
?>