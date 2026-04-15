<?php
/**
 * API de Documentos - CRUD e download
 */
require_once __DIR__ . '/config.php';
setCorsHeaders();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $db = getDB();
        $stmt = $db->query('SELECT id, nome, descricao, tipo_arquivo, tamanho, plano_minimo, downloads, created_at FROM documents WHERE ativo = 1 ORDER BY created_at DESC');
        jsonResponse(['success' => true, 'documents' => $stmt->fetchAll()]);
        break;

    case 'download':
        $user = requireAuth();
        $docId = (int)($_GET['id'] ?? 0);
        if ($docId <= 0) jsonResponse(['error' => 'ID inválido'], 400);
        
        $db = getDB();
        $stmt = $db->prepare('SELECT * FROM documents WHERE id = ? AND ativo = 1');
        $stmt->execute([$docId]);
        $doc = $stmt->fetch();
        
        if (!$doc) jsonResponse(['error' => 'Documento não encontrado'], 404);
        
        if (!checkPlanAccess($doc['plano_minimo'], $user['plan_slug'])) {
            jsonResponse([
                'error' => 'Seu plano não permite baixar este documento',
                'upgrade_required' => true,
                'plano_minimo' => $doc['plano_minimo']
            ], 403);
        }
        
        $filePath = UPLOAD_DIR . 'documentos/' . $doc['arquivo'];
        if (!file_exists($filePath)) jsonResponse(['error' => 'Arquivo não encontrado no servidor'], 404);
        
        // Registrar download
        $stmt = $db->prepare('INSERT INTO downloads (user_id, document_id) VALUES (?, ?)');
        $stmt->execute([$user['id'], $docId]);
        $stmt = $db->prepare('UPDATE documents SET downloads = downloads + 1 WHERE id = ?');
        $stmt->execute([$docId]);
        
        // Servir arquivo
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($doc['nome']) . '.' . pathinfo($doc['arquivo'], PATHINFO_EXTENSION) . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
        break;

    case 'create':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Método não permitido'], 405);
        
        $nome = sanitize($_POST['nome'] ?? '');
        $descricao = sanitize($_POST['descricao'] ?? '');
        $planoMinimo = $_POST['plano_minimo'] ?? 'pro';
        
        if (empty($nome)) jsonResponse(['error' => 'Nome obrigatório'], 400);
        if (!isset($_FILES['arquivo'])) jsonResponse(['error' => 'Arquivo obrigatório'], 400);
        
        $arquivo = $_FILES['arquivo'];
        if ($arquivo['size'] > MAX_UPLOAD_SIZE) jsonResponse(['error' => 'Arquivo muito grande'], 400);
        
        $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'txt', 'zip'];
        if (!in_array($ext, $allowed)) jsonResponse(['error' => 'Tipo de arquivo não permitido'], 400);
        
        $nomeArquivo = uniqid('doc_') . '.' . $ext;
        move_uploaded_file($arquivo['tmp_name'], UPLOAD_DIR . 'documentos/' . $nomeArquivo);
        
        $db = getDB();
        $stmt = $db->prepare('INSERT INTO documents (nome, descricao, arquivo, tipo_arquivo, tamanho, plano_minimo) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nome, $descricao, $nomeArquivo, $ext, $arquivo['size'], $planoMinimo]);
        
        jsonResponse(['success' => true, 'message' => 'Documento adicionado!', 'id' => (int)$db->lastInsertId()], 201);
        break;

    case 'delete':
        requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $db = getDB();
        $stmt = $db->prepare('SELECT arquivo FROM documents WHERE id = ?');
        $stmt->execute([$id]);
        $doc = $stmt->fetch();
        if ($doc) {
            $path = UPLOAD_DIR . 'documentos/' . $doc['arquivo'];
            if (file_exists($path)) unlink($path);
            $stmt = $db->prepare('DELETE FROM documents WHERE id = ?');
            $stmt->execute([$id]);
        }
        jsonResponse(['success' => true, 'message' => 'Documento excluído!']);
        break;

    default:
        jsonResponse(['error' => 'Ação não encontrada'], 404);
}
