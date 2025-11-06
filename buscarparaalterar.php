<?php
header('Content-Type: application/json');

function buscarAlunoPorMatricula($conexao, $matricula) {
    $sql = $conexao->prepare("SELECT * FROM alunos WHERE matricula = ?");
    $sql->bind_param("s", $matricula);
    $sql->execute();

    $resultado = $sql->get_result();

    if ($resultado->num_rows > 0) {
        return $resultado->fetch_row();
    } else {
        return ['falha' => 'Aluno não existe.'];
    }

    $sql->close();
}

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "alunosanna";
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die(json_encode(['falha' => 'Falha na conexão']));
}

$matricula_busca = $_GET['matricula'];
$dados_aluno = buscarAlunoPorMatricula($conexao, $matricula_busca);

$conexao->close();
echo json_encode($dados_aluno);
?>