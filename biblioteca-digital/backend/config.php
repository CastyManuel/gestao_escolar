<?php
/**
 * Configuração do Banco de Dados e Sessão
 * Biblioteca Digital
 */

// Iniciar sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configurações do banco
define('DB_HOST', 'localhost');
define('DB_NAME', 'teste');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configurações do sistema
define('SITE_URL', 'http://localhost/biblioteca-digital');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024); // 50MB

// Conexão PDO
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erro de conexão com o banco de dados']);
            exit;
        }
    }
    return $pdo;
}

// Headers CORS e JSON
function setCorsHeaders(): void {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

// Resposta JSON padronizada
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Verificar se usuário está logado
function requireAuth(): array {
    if (!isset($_SESSION['user_id'])) {
        jsonResponse(['error' => 'Não autorizado. Faça login.'], 401);
    }
    return [
        'id' => $_SESSION['user_id'],
        'tipo' => $_SESSION['user_tipo'],
        'plan_slug' => $_SESSION['user_plan'] ?? 'normal'
    ];
}

// Verificar se é admin
function requireAdmin(): array {
    $user = requireAuth();
    if ($user['tipo'] !== 'admin') {
        jsonResponse(['error' => 'Acesso negado. Apenas administradores.'], 403);
    }
    return $user;
}

// Verificar nível do plano
function checkPlanAccess(string $planoMinimo, string $planoUsuario): bool {
    $niveis = ['normal' => 1, 'pro' => 2, 'pro_max' => 3];
    return ($niveis[$planoUsuario] ?? 0) >= ($niveis[$planoMinimo] ?? 0);
}

// Sanitizar input
function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Validar email
function validEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
