<?php
/**
 * API de Estatísticas - Dashboard Admin
 */
require_once __DIR__ . '/config.php';
setCorsHeaders();

requireAdmin();

$db = getDB();

// Total de livros
$totalBooks = (int)$db->query('SELECT COUNT(*) FROM books WHERE ativo = 1')->fetchColumn();

// Total de usuários
$totalUsers = (int)$db->query('SELECT COUNT(*) FROM users WHERE ativo = 1')->fetchColumn();

// Total de visualizações
$totalViews = (int)$db->query('SELECT COUNT(*) FROM views')->fetchColumn();

// Total de documentos
$totalDocs = (int)$db->query('SELECT COUNT(*) FROM documents WHERE ativo = 1')->fetchColumn();

// Total de downloads
$totalDownloads = (int)$db->query('SELECT COUNT(*) FROM downloads')->fetchColumn();

// Livros mais acessados
$topBooks = $db->query('SELECT id, titulo, autor, acessos FROM books ORDER BY acessos DESC LIMIT 10')->fetchAll();

// Usuários por plano
$usersByPlan = $db->query('
    SELECT p.nome as plano, COUNT(u.id) as total
    FROM plans p
    LEFT JOIN users u ON u.plan_id = p.id AND u.ativo = 1
    GROUP BY p.id, p.nome
    ORDER BY p.preco ASC
')->fetchAll();

// Visualizações últimos 7 dias
$viewsWeek = $db->query("
    SELECT DATE(created_at) as dia, COUNT(*) as total
    FROM views
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY dia ASC
")->fetchAll();

// Novos usuários últimos 7 dias
$newUsersWeek = (int)$db->query("
    SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
")->fetchColumn();

jsonResponse([
    'success' => true,
    'stats' => [
        'total_books' => $totalBooks,
        'total_users' => $totalUsers,
        'total_views' => $totalViews,
        'total_documents' => $totalDocs,
        'total_downloads' => $totalDownloads,
        'new_users_week' => $newUsersWeek,
        'top_books' => $topBooks,
        'users_by_plan' => $usersByPlan,
        'views_week' => $viewsWeek
    ]
]);
