<?php
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id_extensao']) && isset($_POST['curso_id'])) {
        $id_extensao = $_POST['id_extensao'];
        $curso_id = $_POST['curso_id'];

        try {
            $stmt = $pdo->prepare("INSERT INTO extensao_cursos (codigo_extensao, curso_id) VALUES (?, ?)");
            $stmt->execute([$id_extensao, $curso_id]);
            header("Location: cursos_extensao.php");
            exit();
        } catch (PDOException $e) {
            echo "Erro ao atribuir curso: " . $e->getMessage();
        }
    } else {
        echo "Campos obrigatórios não enviados.";
    }
}
?>
