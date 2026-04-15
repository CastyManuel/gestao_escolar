<?php
/**
 * Autenticação - Login, Registro, Logout
 */
require_once __DIR__ . '/config.php';
setCorsHeaders();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        if ($method !== 'POST') jsonResponse(['error' => 'Método não permitido'], 405);
        
        $data = json_decode(file_get_contents('php://input'), true);
        $nome = sanitize($data['nome'] ?? '');
        $email = sanitize($data['email'] ?? '');
        $senha = $data['senha'] ?? '';
        
        // Validações
        if (empty($nome) || strlen($nome) < 3 || strlen($nome) > 100) {
            jsonResponse(['error' => 'Nome deve ter entre 3 e 100 caracteres'], 400);
        }
        if (!validEmail($email) || strlen($email) > 255) {
            jsonResponse(['error' => 'Email inválido'], 400);
        }
        if (strlen($senha) < 6 || strlen($senha) > 100) {
            jsonResponse(['error' => 'Senha deve ter no mínimo 6 caracteres'], 400);
        }
        
        $db = getDB();
        
        // Verificar se email já existe
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            jsonResponse(['error' => 'Este email já está cadastrado'], 409);
        }
        
        // Criar usuário
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $db->prepare('INSERT INTO users (nome, email, senha, tipo, plan_id) VALUES (?, ?, ?, "user", 1)');
        $stmt->execute([$nome, $email, $hash]);
        
        $userId = $db->lastInsertId();
        
        // Auto login
        $_SESSION['user_id'] = (int)$userId;
        $_SESSION['user_tipo'] = 'user';
        $_SESSION['user_plan'] = 'normal';
        $_SESSION['user_nome'] = $nome;
        
        jsonResponse([
            'success' => true,
            'message' => 'Conta criada com sucesso!',
            'user' => [
                'id' => (int)$userId,
                'nome' => $nome,
                'email' => $email,
                'tipo' => 'user',
                'plano' => 'normal'
            ]
        ], 201);
        break;

    case 'login':
        if ($method !== 'POST') jsonResponse(['error' => 'Método não permitido'], 405);
        
        $data = json_decode(file_get_contents('php://input'), true);
        $email = sanitize($data['email'] ?? '');
        $senha = $data['senha'] ?? '';
        
        if (!validEmail($email)) {
            jsonResponse(['error' => 'Email inválido'], 400);
        }
        if (empty($senha)) {
            jsonResponse(['error' => 'Senha obrigatória'], 400);
        }
        
        $db = getDB();
        $stmt = $db->prepare('
            SELECT u.*, p.slug as plan_slug, p.nome as plan_nome
            FROM users u
            JOIN plans p ON u.plan_id = p.id
            WHERE u.email = ? AND u.ativo = 1
        ');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($senha, $user['senha'])) {
            jsonResponse(['error' => 'Email ou senha incorretos'], 401);
        }
        
        // Definir sessão
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_tipo'] = $user['tipo'];
        $_SESSION['user_plan'] = $user['plan_slug'];
        $_SESSION['user_nome'] = $user['nome'];
        
        jsonResponse([
            'success' => true,
            'message' => 'Login realizado com sucesso!',
            'user' => [
                'id' => (int)$user['id'],
                'nome' => $user['nome'],
                'email' => $user['email'],
                'tipo' => $user['tipo'],
                'plano' => $user['plan_slug'],
                'plano_nome' => $user['plan_nome']
            ]
        ]);
        break;

    case 'logout':
        session_destroy();
        jsonResponse(['success' => true, 'message' => 'Sessão encerrada']);
        break;

    case 'me':
        $user = requireAuth();
        $db = getDB();
        $stmt = $db->prepare('
            SELECT u.id, u.nome, u.email, u.tipo, u.avatar, u.created_at,
                   p.slug as plan_slug, p.nome as plan_nome,
                   p.limite_livros, p.download_permitido
            FROM users u
            JOIN plans p ON u.plan_id = p.id
            WHERE u.id = ?
        ');
        $stmt->execute([$user['id']]);
        $userData = $stmt->fetch();
        
        jsonResponse(['success' => true, 'user' => $userData]);
        break;

    default:
        jsonResponse(['error' => 'Ação não encontrada'], 404);
}
