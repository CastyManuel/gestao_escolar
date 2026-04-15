<?php
session_start();

$usuario_id = 1; // Id do usuário logado

if (!isset($_GET['id'])) {
    die("ID de mensagem não especificado.");
}

$id_mensagem = $_GET['id'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Busca os detalhes da mensagem
    $sql = "SELECT * FROM mensagens WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_mensagem]);
    $mensagem = $stmt->fetch();

    if (!$mensagem) {
        die("Mensagem não encontrada.");
    }
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Detalhes da Mensagem</title>
</head>
<body>
    <h2>Detalhes da Mensagem</h2>
    <div>
        <strong>Remetente:</strong> <?= $mensagem['remetente_id'] ?><br>
        <strong>Data de envio:</strong> <?= date('d/m/Y H:i', strtotime($mensagem['data_envio'])) ?><br>
        <strong>Mensagem:</strong><br>
        <p><?= nl2br(htmlspecialchars($mensagem['conteudo'])) ?></p>
    </div>

    <!-- Formulário para responder -->
    <form action="enviar_mensagem.php" method="POST">
        <input type="hidden" name="remetente_id" value="<?= $usuario_id ?>">
        <input type="hidden" name="destinatario_id" value="<?= $mensagem['remetente_id'] ?>">
        <input type="hidden" name="mensagem_id" value="<?= $mensagem['id'] ?>">

        <label>Mensagem de Resposta:</label>
        <textarea name="mensagem" required></textarea><br>

        <button type="submit">Responder</button>
    </form>

</body>
</html>
