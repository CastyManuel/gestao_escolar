<?php
header('Content-Type: application/json');

require 'conexao.php';

$codigo_extensao = "admin";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $codigo_extensao) {
    $descricao = $_POST['descricao'] ?? '';
    $valor = floatval($_POST['valor'] ?? 0);
    $tipo = $_POST['tipo'] ?? '';

    if ($descricao && $valor > 0 && in_array($tipo, ['entrada', 'saida'])) {
        $stmt = $pdo->prepare("INSERT INTO despesas (descricao, valor, tipo_despesa, codigo_extensao, data_saida) VALUES (?, ?, ?, ?, NOW())");
        $ok = $stmt->execute([$descricao, $valor, $tipo, $codigo_extensao]);

        echo json_encode([
            'status' => $ok ? 'sucesso' : 'erro',
            'mensagem' => $ok ? 'Registrado com sucesso!' : 'Erro ao registrar'
        ]);
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Dados inválidos']);
    }
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Requisição inválida']);
}
