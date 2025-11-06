<?php
header('Content-Type: application/json');

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "alunosanna";

$conexao_db = new mysqli($servidor, $usuario, $senha, $banco);

$json_resposta = [
    'status' => 'falha',
    'mensagem' => 'Ocorreu um erro ao processar.'
];

$json_recebido = file_get_contents('php://input');
$dados_aluno = json_decode($json_recebido, true);

if ($dados_aluno && isset($dados_aluno['matricula'])) {
    
    $mat_para_excluir = $dados_aluno['matricula'];
    
    $sql_comando = $conexao_db->prepare("DELETE FROM Alunos WHERE matricula = ?");
    $sql_comando->bind_param("s", $mat_para_excluir);
    

    if ($sql_comando->execute()) {
        if ($sql_comando->affected_rows > 0) {
            $json_resposta['status'] = 'tudo certo';
            $json_resposta['mensagem'] = 'Aluno matrícula ' . $mat_para_excluir . ' foi excluído!';
        } else {
            $json_resposta['mensagem'] = 'Nenhum aluno encontrado com a matrícula ' . $mat_para_excluir . '.';
        }
    } else {
        $json_resposta['mensagem'] = 'Erro no SQL: ' . $conexao_db->error;
    }

    $sql_comando->close();

} else {
    $json_resposta['mensagem'] = 'JSON inválido ou matrícula não informada.';
}

$conexao_db->close();
echo json_encode($json_resposta);
?>