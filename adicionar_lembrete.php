<?php
header('Content-Type: application/json');

try {
    // Verifica se o campo está preenchido
    if (!empty($_POST['lembrete'])) {
        $lembrete = $_POST['lembrete'];

       
        // // Conexão com o banco de dados
        $pdo = new PDO(
        "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepara e executa a inserção
        $stmt = $pdo->prepare("INSERT INTO lembretes (texto, silenciado) VALUES (?, 0)");
        $stmt->execute([$lembrete]);

        echo json_encode(['status' => 'sucesso']);
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Campo vazio']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro: ' . $e->getMessage()]);
}

