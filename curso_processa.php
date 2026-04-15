<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// conexão
try {
    // use "localhost" se o banco e o PHP estão na mesma hospedagem da Hostinger
    // ou substitua por "srvXXX.main-hosting.eu" conforme aparece no hPanel
    $host = "localhost";  
    $db   = "u411708895_mca_academy"; 
    $user = "u411708895_mca_academy"; 
    $pass = "MCAAcademy010498";     
 
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    //echo "Conexão bem-sucedida!";
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}


// Página ativa (para navegação)
$pagina = $_GET['pagina'] ?? 'cursos';

$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome     = trim($_POST['nome'] ?? '');
    $duracao  = trim($_POST['duracao'] ?? '');
    $descricao= trim($_POST['descricao'] ?? '');
    $preco    = floatval($_POST['preco'] ?? 0);
    $peso     = trim($_POST['peso'] ?? '');

    $caminhoImagem = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $extensao    = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nomeImagem  = uniqid('curso_') . '.' . $extensao;
        $destino     = __DIR__ . '/uploads/' . $nomeImagem;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
            $caminhoImagem = 'uploads/' . $nomeImagem;
        }
    }

    if (!empty($nome) && !empty($duracao) && !empty($descricao) && $caminhoImagem && !empty($peso)) {
        // Gerar as iniciais
        $palavras = explode(" ", $nome);
        $iniciais = "";
        foreach ($palavras as $p) {
            $iniciais .= strtoupper(substr($p, 0, 1));
        }

        // Buscar último código com essas iniciais
        $stmt = $pdo->prepare("SELECT codigo FROM cursos WHERE codigo LIKE ? ORDER BY codigo DESC LIMIT 1");
        $stmt->execute([$iniciais . '%']);
        $ultimoCodigo = $stmt->fetchColumn();

        $numero = 1;
        if ($ultimoCodigo) {
            $numero = intval(substr($ultimoCodigo, strlen($iniciais))) + 1;
        }

        $codigo = $iniciais . str_pad($numero, 3, '0', STR_PAD_LEFT);

        // Inserir no banco
        $sql = "INSERT INTO cursos (nome, codigo, duracao, descricao, preco, imagem, credito) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$nome, $codigo, $duracao, $descricao, $preco, $caminhoImagem, $peso])) {
            $mensagem = "✅ Curso <strong>$nome</strong> cadastrado com código <strong>$codigo</strong>!";
        } else {
            $mensagem = "❌ Erro ao cadastrar o curso.";
        }   
    } else {
        $mensagem = "⚠️ Preencha todos os campos e selecione uma imagem válida.";
    }

    echo "<div><strong>$mensagem</strong></div>";
    exit;
}
?>
