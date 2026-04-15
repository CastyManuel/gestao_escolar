<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
 $pdo = new PDO(
         "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// Função para inserir nova notificação, evitando duplicatas
function inserirNotificacao($pdo, $titulo, $mensagem, $tipo = 'info') {
    $verifica = $pdo->prepare("SELECT COUNT(*) FROM notificacoes WHERE titulo = ? AND mensagem = ? AND destino = 'admin'");
    $verifica->execute([$titulo, $mensagem]);
    if ($verifica->fetchColumn() == 0) {
        $inserir = $pdo->prepare("INSERT INTO notificacoes (titulo, mensagem, tipo, destino) VALUES (?, ?, ?, 'admin')");
        $inserir->execute([$titulo, $mensagem, $tipo]);
    }
}

// --- Geração de notificações com base no banco ---

$alunos = $pdo->query("SELECT COUNT(*) FROM alunos WHERE data_inicio >= NOW() - INTERVAL 1 DAY")->fetchColumn();
if ($alunos > 0) {
    inserirNotificacao($pdo, "Novos alunos", "$alunos novo(s) aluno(s) cadastrado(s).");
}

$msgs = $pdo->query("SELECT COUNT(*) FROM mensagens WHERE lida = 0")->fetchColumn();
if ($msgs >= 10) {
    inserirNotificacao($pdo, "Mensagens não lidas", "$msgs mensagens novas não lidas.", "alerta");
}

$pagamentos = $pdo->query("SELECT COUNT(*) FROM mensalidades WHERE data_pagamento >= NOW() - INTERVAL 1 DAY")->fetchColumn();
if ($pagamentos > 0 && $pagamentos % 50 === 0) {
    inserirNotificacao($pdo, "Pagamentos recebidos", "Foram registrados $pagamentos pagamentos recentemente.", "sucesso");
}

$bloqueios = $pdo->query("SELECT COUNT(*) FROM alunos WHERE estado = 'bloqueado'")->fetchColumn();
if ($bloqueios > 0) {
    inserirNotificacao($pdo, "Alunos bloqueados", "$bloqueios aluno(s) bloqueado(s).", "erro");
}

$notas = $pdo->query("
    SELECT 
        SUM(CASE WHEN resultado = 'Aprovado' THEN 1 ELSE 0 END) AS aprovados,
        SUM(CASE WHEN resultado = 'Reprovado' THEN 1 ELSE 0 END) AS reprovados FROM notas
")->fetch();

if ($notas['aprovados'] >= 10) {
    inserirNotificacao($pdo, "Aprovações", "{$notas['aprovados']} aluno(s) aprovados.", "sucesso");
}
if ($notas['reprovados'] >= 10) {
    inserirNotificacao($pdo, "Reprovações", "{$notas['reprovados']} aluno(s) reprovados.", "alerta");
}

// --- Listagem de notificações não lidas do banco para exibição ---

$stmt = $pdo->prepare("SELECT id, titulo, mensagem FROM notificacoes WHERE destino = 'admin' AND lida = 0 ORDER BY data_criacao DESC");
$stmt->execute();
$notificacoes = $stmt->fetchAll();

echo json_encode($notificacoes);
