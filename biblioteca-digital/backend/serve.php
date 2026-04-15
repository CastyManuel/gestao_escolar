<?php
/**
 * Servir arquivos de livros (sem permitir download direto)
 */
require_once __DIR__ . '/config.php';

// Verificar autenticação
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo 'Não autorizado';
    exit;
}

$type = $_GET['type'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($type !== 'book' || $id <= 0) {
    http_response_code(400);
    echo 'Requisição inválida';
    exit;
}

$db = getDB();
$stmt = $db->prepare('SELECT arquivo, plano_minimo FROM books WHERE id = ? AND ativo = 1');
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    http_response_code(404);
    echo 'Livro não encontrado';
    exit;
}

// Verificar plano
$userPlan = $_SESSION['user_plan'] ?? 'normal';
if (!checkPlanAccess($book['plano_minimo'], $userPlan)) {
    http_response_code(403);
    echo 'Acesso negado pelo seu plano';
    exit;
}

$filePath = UPLOAD_DIR . 'livros/' . $book['arquivo'];
if (!file_exists($filePath)) {
    http_response_code(404);
    echo 'Arquivo não encontrado';
    exit;
}

// Servir PDF inline (sem download)
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="viewer.pdf"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');
readfile($filePath);
