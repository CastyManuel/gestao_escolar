<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
 $pdo = new PDO("mysql:host=sql308.infinityfree.com;dbname=if0_39327484_XXX", "if0_39327484", "elton250498");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "DELETE FROM mensagens WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header("Location: mensagens.php");
        exit;
    } catch (PDOException $e) {
        die("Erro: " . $e->getMessage());
    }
}
?>
