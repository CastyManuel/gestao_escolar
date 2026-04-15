<?php
session_start();
$usuario_id = 'ADM001';

try {
 $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498");
} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}

$tipo = $_GET['tipo'] ?? 'recebidas';

if ($tipo == 'recebidas') {
    $sql = "SELECT * FROM mensagens WHERE destinatario_id = ? ORDER BY data_envio DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id]);
} else {
    $sql = "SELECT * FROM mensagens WHERE remetente_id = ? ORDER BY data_envio DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id]);
}

$mensagens = $stmt->fetchAll();

if (count($mensagens) === 0) {
    echo "<li class='sem-mensagens'>📭 Nenhuma mensagem encontrada.</li>";
    exit;
}

foreach ($mensagens as $msg) {
    echo "<li class='mensagem-item' data-id='{$msg['id']}'>
        <div class='remetente-info'>
            <span><strong>" . ($tipo == 'recebidas' ? "De" : "Para") . " #{$msg[$tipo == 'recebidas' ? 'remetente_id' : 'destinatario_id']}</strong></span>
            <span>" . date('d/m/Y H:i', strtotime($msg['data_envio'])) . "</span>
        </div>
        <div class='mensagem-conteudo'>" . nl2br(htmlspecialchars($msg['conteudo'])) . "</div>
        <div class='botoes'>
            <button class='btn-excluir' data-id='{$msg['id']}'>🗑️</button>
        </div>
    </li>";
}
