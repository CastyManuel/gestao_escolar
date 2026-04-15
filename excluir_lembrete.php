<?php
$id = $_GET['id'];
 $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498");
$pdo->prepare("DELETE FROM lembretes WHERE id = ?")->execute([$id]);
