<?php
header('Content-Type: application/json');

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "alunosanna";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

$resposta_json = ['status' => 'falha', 'mensagem' => 'Erro ao processar.'];

if ($conexao->connect_error) {
    $resposta_json['mensagem'] = 'Erro de conexão: ' . $conexao->connect_error;
    echo json_encode($resposta_json);
    die();
}

$json_recebido = file_get_contents('php://input');
$dados = json_decode($json_recebido, true);

if ($dados) {
    $matricula = $dados['matricula'];
    $nome = $dados['nome'];
    $email = $dados['email'];

    $sql = $conexao->prepare("INSERT INTO Alunos (matricula, nome, email) VALUES (?, ?, ?)");
    $sql->bind_param("sss", $matricula, $nome, $email);

    if ($sql->execute()) {
        $resposta_json['status'] = 'sucesso';
        $resposta_json['mensagem'] = 'Aluno cadastrado com sucesso!';
    } else {
        $resposta_json['mensagem'] = 'Erro ao cadastrar: ' . $conexao->error;
    }
}
$sql->close();
$conexao->close();
echo json_encode($resposta_json);

?>