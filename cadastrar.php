<?php
// cadastrar.php

// 1️⃣ Conexão com o banco
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "matriculas";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// 2️⃣ Pega os dados do formulário
$nome = $_POST['nome'] ?? '';
$data_nasc = $_POST['data_nasc'] ?? null;
$sexo = $_POST['sexo'] ?? null;

$nome_resp = $_POST['nome_resp'] ?? '';
$fone_resp = $_POST['fone_resp'] ?? '';
$email_resp = $_POST['email_resp'] ?? '';

// Para simplificar, valores padrão para campos obrigatórios restantes
$tipo_cliente_id = 1;  // Exemplo, muda se necessário
$combo_resp = 'N';      // Exemplo
$tipo_cliente_id_resp = 1;  // Exemplo
$documento = 'DOC000000';   // Coloca um número aleatório ou fixo
$documento_resp = 'DOCRESP000000'; // Mesma coisa
$created_at = date("Y-m-d H:i:s");

// 3️⃣ Inserindo na tabela pessoa
$sqlPessoa = "INSERT INTO pessoa (
    tipo_cliente_id, nome, documento, combo_resp, nome_resp, tipo_cliente_id_resp, documento_resp, fone_resp, email_resp, data_nasc, sexo, created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmtPessoa = $conn->prepare($sqlPessoa);
$stmtPessoa->bind_param(
    "isssssssssss",
    $tipo_cliente_id, $nome, $documento, $combo_resp, $nome_resp, $tipo_cliente_id_resp, $documento_resp, $fone_resp, $email_resp, $data_nasc, $sexo, $created_at
);

if ($stmtPessoa->execute()) {
    // Pega o ID da pessoa recém inserida
    $pessoa_id = $conn->insert_id;

    // 4️⃣ Inserindo endereço na tabela pessoa_endereco
    $cidade_id = 1; // Exemplo, muda conforme cidade
    $rua = $_POST['rua'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $cep = $_POST['cep'] ?? null; // Se não tiver, deixa null
    $bairro = $_POST['bairro'] ?? null;
    $estado = $_POST['estado'] ?? null;
    $created_at_endereco = date("Y-m-d H:i:s");

    $sqlEndereco = "INSERT INTO pessoa_endereco (
        pessoa_id, cidade_id, rua, numero, cep, bairro, created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmtEndereco = $conn->prepare($sqlEndereco);
    $stmtEndereco->bind_param(
        "iisssss",
        $pessoa_id, $cidade_id, $rua, $numero, $cep, $bairro, $created_at_endereco
    );

    if ($stmtEndereco->execute()) {
        echo "Cadastro realizado com sucesso! 🎉";
    } else {
        echo "Erro ao cadastrar endereço: " . $stmtEndereco->error;
    }

} else {
    echo "Erro ao cadastrar pessoa: " . $stmtPessoa->error;
}

$conn->close();
?>
