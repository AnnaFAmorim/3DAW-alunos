<?php
header('Content-Type: application/json');

function salvarAluno($conexao, $dados) {
    if (!$dados || !isset($dados['matricula'])) {
        return ['status' => 'erro', 'mensagem' => 'JSON inválido ou matrícula não informada.'];
    }

    $matricula = $dados['matricula'];
    $nome = $dados['nome'];
    $email = $dados['email'];

    $sql = $conexao->prepare("UPDATE alunos SET nome = ?, email = ? WHERE matricula = ?");
    $sql->bind_param("sss", $nome, $email, $matricula);

    if ($sql->execute()) {
        if ($sql->affected_rows > 0) {
            return ['status' => 'tudo certo', 'mensagem' => 'Aluno atualizado com sucesso!'];
        } else {
            return ['status' => 'falha', 'mensagem' => 'Nenhum dado foi alterado. (Aluno não encontrado ou dados iguais)'];
        }
    } else {
        return ['status' => 'falha', 'mensagem' => 'Erro ao salvar: ' . $sql->error];
    }

    $sql->close();
}

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "alunosanna";
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die(json_encode(['status' => 'falha', 'mensagem' => 'Erro de conexão: ' . $conexao->connect_error]));
}

$json_recebido = file_get_contents('php://input');
$dados = json_decode($json_recebido, true);

$resultado_salvar = salvarAluno($conexao, $dados);

$conexao->close();
echo json_encode($resultado_salvar);
?>