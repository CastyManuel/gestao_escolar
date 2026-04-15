<?php
if (!isset($_GET['id'])) exit;

$id = $_GET['id'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498");
    $stmt = $pdo->prepare("UPDATE mensagens SET lida = 1 WHERE id = ?");
    $stmt->execute([$id]);
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
