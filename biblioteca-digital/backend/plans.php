<?php
/**
 * API de Planos
 */
require_once __DIR__ . '/config.php';
setCorsHeaders();

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $db = getDB();
        $stmt = $db->query('SELECT * FROM plans ORDER BY preco ASC');
        jsonResponse(['success' => true, 'plans' => $stmt->fetchAll()]);
        break;

    case 'update':
        requireAdmin();
        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) jsonResponse(['error' => 'ID inválido'], 400);
        
        $db = getDB();
        $sets = [];
        $params = [];
        
        if (isset($data['nome'])) { $sets[] = 'nome = ?'; $params[] = sanitize($data['nome']); }
        if (isset($data['limite_livros'])) { $sets[] = 'limite_livros = ?'; $params[] = (int)$data['limite_livros']; }
        if (isset($data['download_permitido'])) { $sets[] = 'download_permitido = ?'; $params[] = (int)$data['download_permitido']; }
        if (isset($data['preco'])) { $sets[] = 'preco = ?'; $params[] = (float)$data['preco']; }
        
        if (empty($sets)) jsonResponse(['error' => 'Nada para atualizar'], 400);
        
        $params[] = $id;
        $stmt = $db->prepare('UPDATE plans SET ' . implode(', ', $sets) . ' WHERE id = ?');
        $stmt->execute($params);
        
        jsonResponse(['success' => true, 'message' => 'Plano atualizado!']);
        break;

    default:
        jsonResponse(['error' => 'Ação não encontrada'], 404);
}
