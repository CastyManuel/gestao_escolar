<?php
/**
 * API de Livros - CRUD e visualização
 */
require_once __DIR__ . '/config.php';
setCorsHeaders();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

switch ($action) {
    // ---- Listar livros (público, com filtro de plano) ----
    case 'list':
        $db = getDB();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = min(50, max(1, (int)($_GET['limit'] ?? 12)));
        $offset = ($page - 1) * $limit;
        $search = sanitize($_GET['search'] ?? '');
        $category = (int)($_GET['category'] ?? 0);
        
        $where = 'WHERE b.ativo = 1';
        $params = [];
        
        if (!empty($search)) {
            $where .= ' AND (b.titulo LIKE ? OR b.autor LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($category > 0) {
            $where .= ' AND b.category_id = ?';
            $params[] = $category;
        }
        
        // Total
        $stmt = $db->prepare("SELECT COUNT(*) FROM books b $where");
        $stmt->execute($params);
        $total = (int)$stmt->fetchColumn();
        
        // Livros
        $stmt = $db->prepare("
            SELECT b.id, b.titulo, b.autor, b.descricao, b.capa, b.plano_minimo,
                   b.acessos, b.created_at, c.nome as categoria
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            $where
            ORDER BY b.created_at DESC
            LIMIT $limit OFFSET $offset
        ");
        $stmt->execute($params);
        $books = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'books' => $books,
            'total' => $total,
            'page' => $page,
            'pages' => ceil($total / $limit)
        ]);
        break;

    // ---- Ver livro (com controle de plano) ----
    case 'view':
        $user = requireAuth();
        $bookId = (int)($_GET['id'] ?? 0);
        if ($bookId <= 0) jsonResponse(['error' => 'ID inválido'], 400);
        
        $db = getDB();
        $stmt = $db->prepare('SELECT * FROM books WHERE id = ? AND ativo = 1');
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();
        
        if (!$book) jsonResponse(['error' => 'Livro não encontrado'], 404);
        
        // Verificar plano
        if (!checkPlanAccess($book['plano_minimo'], $user['plan_slug'])) {
            jsonResponse([
                'error' => 'Seu plano não permite acessar este conteúdo',
                'upgrade_required' => true,
                'plano_minimo' => $book['plano_minimo']
            ], 403);
        }
        
        // Verificar limite de livros do plano
        $stmt = $db->prepare('SELECT p.limite_livros FROM plans p JOIN users u ON u.plan_id = p.id WHERE u.id = ?');
        $stmt->execute([$user['id']]);
        $plan = $stmt->fetch();
        
        if ($plan['limite_livros'] > 0) {
            $stmt = $db->prepare('SELECT COUNT(DISTINCT book_id) FROM views WHERE user_id = ?');
            $stmt->execute([$user['id']]);
            $viewed = (int)$stmt->fetchColumn();
            
            // Verificar se já viu este livro antes
            $stmt = $db->prepare('SELECT id FROM views WHERE user_id = ? AND book_id = ?');
            $stmt->execute([$user['id'], $bookId]);
            $alreadyViewed = $stmt->fetch();
            
            if (!$alreadyViewed && $viewed >= $plan['limite_livros']) {
                jsonResponse([
                    'error' => "Você atingiu o limite de {$plan['limite_livros']} livros do seu plano",
                    'upgrade_required' => true
                ], 403);
            }
        }
        
        // Registrar visualização
        $stmt = $db->prepare('INSERT INTO views (user_id, book_id) VALUES (?, ?)');
        $stmt->execute([$user['id'], $bookId]);
        
        // Incrementar acessos
        $stmt = $db->prepare('UPDATE books SET acessos = acessos + 1 WHERE id = ?');
        $stmt->execute([$bookId]);
        
        // Retornar caminho do arquivo para viewer (sem permitir download direto)
        jsonResponse([
            'success' => true,
            'book' => [
                'id' => $book['id'],
                'titulo' => $book['titulo'],
                'autor' => $book['autor'],
                'descricao' => $book['descricao'],
                'arquivo_url' => SITE_URL . '/backend/serve.php?type=book&id=' . $book['id'],
                'acessos' => $book['acessos'] + 1
            ]
        ]);
        break;

    // ---- CRUD Admin ----
    case 'create':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Método não permitido'], 405);
        
        $titulo = sanitize($_POST['titulo'] ?? '');
        $autor = sanitize($_POST['autor'] ?? '');
        $descricao = sanitize($_POST['descricao'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $planoMinimo = $_POST['plano_minimo'] ?? 'normal';
        
        if (empty($titulo) || strlen($titulo) > 255) jsonResponse(['error' => 'Título inválido'], 400);
        if (empty($autor) || strlen($autor) > 255) jsonResponse(['error' => 'Autor inválido'], 400);
        if (!in_array($planoMinimo, ['normal', 'pro', 'pro_max'])) jsonResponse(['error' => 'Plano inválido'], 400);
        
        // Upload do arquivo
        if (!isset($_FILES['arquivo'])) jsonResponse(['error' => 'Arquivo obrigatório'], 400);
        $arquivo = $_FILES['arquivo'];
        if ($arquivo['size'] > MAX_UPLOAD_SIZE) jsonResponse(['error' => 'Arquivo muito grande (max 50MB)'], 400);
        
        $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['pdf'])) jsonResponse(['error' => 'Apenas PDF permitido para livros'], 400);
        
        $nomeArquivo = uniqid('book_') . '.' . $ext;
        $destino = UPLOAD_DIR . 'livros/' . $nomeArquivo;
        if (!move_uploaded_file($arquivo['tmp_name'], $destino)) {
            jsonResponse(['error' => 'Erro ao fazer upload do arquivo'], 500);
        }
        
        // Upload da capa (opcional)
        $nomeCapa = null;
        if (isset($_FILES['capa']) && $_FILES['capa']['error'] === UPLOAD_ERR_OK) {
            $capa = $_FILES['capa'];
            $extCapa = strtolower(pathinfo($capa['name'], PATHINFO_EXTENSION));
            if (in_array($extCapa, ['jpg', 'jpeg', 'png', 'webp'])) {
                $nomeCapa = uniqid('cover_') . '.' . $extCapa;
                move_uploaded_file($capa['tmp_name'], UPLOAD_DIR . 'livros/' . $nomeCapa);
            }
        }
        
        $db = getDB();
        $stmt = $db->prepare('
            INSERT INTO books (titulo, autor, descricao, capa, arquivo, category_id, plano_minimo)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([$titulo, $autor, $descricao, $nomeCapa, $nomeArquivo, $categoryId ?: null, $planoMinimo]);
        
        jsonResponse(['success' => true, 'message' => 'Livro adicionado!', 'id' => (int)$db->lastInsertId()], 201);
        break;

    case 'update':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Método não permitido'], 405);
        
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) jsonResponse(['error' => 'ID inválido'], 400);
        
        $titulo = sanitize($_POST['titulo'] ?? '');
        $autor = sanitize($_POST['autor'] ?? '');
        $descricao = sanitize($_POST['descricao'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $planoMinimo = $_POST['plano_minimo'] ?? 'normal';
        $ativo = (int)($_POST['ativo'] ?? 1);
        
        $db = getDB();
        
        // Verificar se existe
        $stmt = $db->prepare('SELECT * FROM books WHERE id = ?');
        $stmt->execute([$id]);
        $book = $stmt->fetch();
        if (!$book) jsonResponse(['error' => 'Livro não encontrado'], 404);
        
        $sets = ['titulo = ?', 'autor = ?', 'descricao = ?', 'category_id = ?', 'plano_minimo = ?', 'ativo = ?'];
        $params = [$titulo, $autor, $descricao, $categoryId ?: null, $planoMinimo, $ativo];
        
        // Upload nova capa
        if (isset($_FILES['capa']) && $_FILES['capa']['error'] === UPLOAD_ERR_OK) {
            $capa = $_FILES['capa'];
            $extCapa = strtolower(pathinfo($capa['name'], PATHINFO_EXTENSION));
            if (in_array($extCapa, ['jpg', 'jpeg', 'png', 'webp'])) {
                $nomeCapa = uniqid('cover_') . '.' . $extCapa;
                move_uploaded_file($capa['tmp_name'], UPLOAD_DIR . 'livros/' . $nomeCapa);
                $sets[] = 'capa = ?';
                $params[] = $nomeCapa;
                // Remover capa antiga
                if ($book['capa'] && file_exists(UPLOAD_DIR . 'livros/' . $book['capa'])) {
                    unlink(UPLOAD_DIR . 'livros/' . $book['capa']);
                }
            }
        }
        
        // Upload novo arquivo
        if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === UPLOAD_ERR_OK) {
            $arquivo = $_FILES['arquivo'];
            $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
            if ($ext === 'pdf') {
                $nomeArquivo = uniqid('book_') . '.' . $ext;
                move_uploaded_file($arquivo['tmp_name'], UPLOAD_DIR . 'livros/' . $nomeArquivo);
                $sets[] = 'arquivo = ?';
                $params[] = $nomeArquivo;
                if (file_exists(UPLOAD_DIR . 'livros/' . $book['arquivo'])) {
                    unlink(UPLOAD_DIR . 'livros/' . $book['arquivo']);
                }
            }
        }
        
        $params[] = $id;
        $sql = 'UPDATE books SET ' . implode(', ', $sets) . ' WHERE id = ?';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        jsonResponse(['success' => true, 'message' => 'Livro atualizado!']);
        break;

    case 'delete':
        requireAdmin();
        if ($method !== 'DELETE' && $method !== 'POST') jsonResponse(['error' => 'Método não permitido'], 405);
        
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) jsonResponse(['error' => 'ID inválido'], 400);
        
        $db = getDB();
        $stmt = $db->prepare('SELECT arquivo, capa FROM books WHERE id = ?');
        $stmt->execute([$id]);
        $book = $stmt->fetch();
        
        if ($book) {
            if ($book['arquivo'] && file_exists(UPLOAD_DIR . 'livros/' . $book['arquivo'])) {
                unlink(UPLOAD_DIR . 'livros/' . $book['arquivo']);
            }
            if ($book['capa'] && file_exists(UPLOAD_DIR . 'livros/' . $book['capa'])) {
                unlink(UPLOAD_DIR . 'livros/' . $book['capa']);
            }
            $stmt = $db->prepare('DELETE FROM books WHERE id = ?');
            $stmt->execute([$id]);
        }
        
        jsonResponse(['success' => true, 'message' => 'Livro excluído!']);
        break;

    default:
        jsonResponse(['error' => 'Ação não encontrada'], 404);
}
