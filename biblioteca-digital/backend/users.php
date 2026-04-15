<?php
/**
 * API de Usuários - Admin CRUD
 */
require_once __DIR__ . '/config.php';
setCorsHeaders();

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        requireAdmin();
        $db = getDB();
        $stmt = $db->query('
            SELECT u.id, u.nome, u.email, u.tipo, u.ativo, u.created_at,
                   p.nome as plan_nome, p.slug as plan_slug
            FROM users u
            JOIN plans p ON u.plan_id = p.id
            ORDER BY u.created_at DESC
        ');
        jsonResponse(['success' => true, 'users' => $stmt->fetchAll()]);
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
        if (isset($data['tipo'])) { $sets[] = 'tipo = ?'; $params[] = $data['tipo'] === 'admin' ? 'admin' : 'user'; }
        if (isset($data['plan_id'])) { $sets[] = 'plan_id = ?'; $params[] = (int)$data['plan_id']; }
        if (isset($data['ativo'])) { $sets[] = 'ativo = ?'; $params[] = (int)$data['ativo']; }
        
        if (empty($sets)) jsonResponse(['error' => 'Nada para atualizar'], 400);
        
        $params[] = $id;
        $stmt = $db->prepare('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?');
        $stmt->execute($params);
        
        jsonResponse(['success' => true, 'message' => 'Usuário atualizado!']);
        break;

    case 'delete':
        requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) jsonResponse(['error' => 'ID inválido'], 400);
        
        $db = getDB();
        // Não permitir excluir a si mesmo
        if ($id === (int)$_SESSION['user_id']) {
            jsonResponse(['error' => 'Não é possível excluir sua própria conta'], 400);
        }
        $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        jsonResponse(['success' => true, 'message' => 'Usuário excluído!']);
        break;

    default:
        jsonResponse(['error' => 'Ação não encontrada'], 404);
}
