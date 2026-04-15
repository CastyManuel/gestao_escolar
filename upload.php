<?php
try {
    $pdo = new PDO(
       "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    ,[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo "erro";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['arquivo'])) {
    $descricao = $_POST['descricao'] ?? '';
    $arquivo = $_FILES['arquivo'];

    $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $tipo = mime_content_type($arquivo['tmp_name']);
    $novo_nome = uniqid() . '.' . $extensao;
    $caminho = 'uploads/' . $novo_nome;

    if (move_uploaded_file($arquivo['tmp_name'], $caminho)) {
        $stmt = $pdo->prepare("INSERT INTO arquivos (nome, descricao, caminho, tipo) VALUES (:nome, :descricao, :caminho, :tipo)");
        $stmt->execute([
            ':nome' => $arquivo['name'],
            ':descricao' => $descricao,
            ':caminho' => $caminho,
            ':tipo' => $tipo
        ]);
        echo "ok";
        exit;
    }
}

http_response_code(400);
echo "erro";
