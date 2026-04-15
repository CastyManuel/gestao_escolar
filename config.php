<?php
$host = "localhost"; 
$dbname = "SEU_USUARIO_nome_do_banco";
$user = "SEU_USUARIO_nome_do_usuario";
$pass = "SUA_SENHA";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    // echo "Conexão OK!";
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
}
?>
