<?php
header('Content-Type: application/json');

 $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498");
$stmt = $pdo->query("SELECT * FROM lembretes ORDER BY id DESC");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>