<?php
date_default_timezone_set('America/Sao_Paulo');

// Conexão com o banco
$conn = new mysqli('localhost', 'root', '', 'matriculas');
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Pegando os dados do formulário
$nome = $_POST['nome'];
$data_nasc = $_POST['data_nasc'];
$sexo = $_POST['sexo'];

$nome_resp = $_POST['nome_resp'];
$fone_resp = $_POST['fone_resp'];
$email_resp = $_POST['email_resp'];

// Endereço
$rua = $_POST['rua'];
$numero = $_POST['numero'];
$cidade_id = $_POST['cidade_id']; // Aqui, se for nome da cidade, precisaria converter pra id real

// Matrícula / opções
$study_previously = $_POST['study-previously'] ?? 'Não';
$modality = $_POST['modality'] ?? 1;

// Datas disponíveis do aluno (está vindo do checkbox study-shift)
$study_shift = $_POST['study-shift'] ?? [];
if (!is_array($study_shift)) {
    $study_shift = [$study_shift]; // transforma em array se for string
}
$observacao = "Disponibilidade: " . implode(", ", $study_shift);


// Outras informações fixas ou default
$tipo_cliente_id = 1;
$categoria_cliente_id = 2;
$combo_resp = 'N';
$tipo_cliente_id_resp = 0;
$documento = 'DOC000000';  // Pode gerar dinamicamente se precisar
$documento_resp = 'DOCRESP000000';
$created_at = date('Y-m-d H:i:s');

// Inserindo na tabela pessoa
$stmt = $conn->prepare("
    INSERT INTO pessoa 
    (tipo_cliente_id, categoria_cliente_id, nome, documento, data_nasc, sexo, combo_resp, nome_resp, tipo_cliente_id_resp, documento_resp, email_resp, fone_resp, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("iisssssisisss", 
    $tipo_cliente_id, $categoria_cliente_id, $nome, $documento, $data_nasc, $sexo, $combo_resp, $nome_resp, $tipo_cliente_id_resp, $documento_resp, $email_resp, $fone_resp, $created_at
);

if($stmt->execute()) {
    $pessoa_id = $stmt->insert_id; // pega o id da pessoa inserida

    // Inserindo endereço
    $stmt_end = $conn->prepare("
        INSERT INTO pessoa_endereco 
        (pessoa_id, cidade_id, rua, numero, created_at)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt_end->bind_param("iisss", $pessoa_id, $cidade_id, $rua, $numero, $created_at);
    $stmt_end->execute();

    // Criando negociação
    $vendedor_id = 1; // ajuste conforme necessário
    $origem_contato_id = 1;
    $etapa_negociacao_id = 1;
    $data_inicio = date('Y-m-d H:i:s');
    $valor_total = 0;
    $mes = date('m');
    $ano = date('Y');

    $stmt_neg = $conn->prepare("
        INSERT INTO negociacao
        (cliente_id, vendedor_id, origem_contato_id, etapa_negociacao_id, data_inicio, valor_total, mes, ano, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt_neg->bind_param("iiiisiiis", $pessoa_id, $vendedor_id, $origem_contato_id, $etapa_negociacao_id, $data_inicio, $valor_total, $mes, $ano, $created_at);
    $stmt_neg->execute();

    $negociacao_id = $stmt_neg->insert_id;

    // Inserindo observação da negociação
    $dt_observacao = date('Y-m-d H:i:s');
    $stmt_obs = $conn->prepare("
        INSERT INTO negociacao_observacao
        (negociacao_id, observacao, dt_observacao)
        VALUES (?, ?, ?)
    ");
    $stmt_obs->bind_param("iss", $negociacao_id, $observacao, $dt_observacao);
    $stmt_obs->execute();

    echo "Cadastro e negociação criados com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
