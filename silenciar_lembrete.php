<?php
$id = $_GET['id'];
 $pdo = new PDO(
        "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    );
$pdo->prepare("UPDATE lembretes SET silenciado = 1 WHERE id = ?")->execute([$id]);
