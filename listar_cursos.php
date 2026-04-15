<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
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

    $sql = "SELECT id, nome, preco, duracao, imagem FROM cursos ORDER BY id DESC";
    $stmt = $pdo->query($sql);

    $cursos = [];
    while ($row = $stmt->fetch()) {
        // Monta URL completa da imagem
        $row['imagem'] = "https://eltonptc.com/admin/" . $row['imagem'];
        $cursos[] = $row;
    }

    echo json_encode([
        "success" => true,
        "cursos" => $cursos
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>
