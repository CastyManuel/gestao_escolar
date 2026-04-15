<?php
 $pdo = new PDO(
        "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    );
$id = intval($_POST['id']);
$stmt = $pdo->prepare("UPDATE notificacoes SET lida = 1 WHERE id = ?");
$stmt->execute([$id]);
