<?php
     $host = "localhost";  
    $db   = "u411708895_mca_academy"; 
    $user = "u411708895_mca_academy"; 
    $pass = "MCAAcademy010498";  

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    // Ativar erros PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>

