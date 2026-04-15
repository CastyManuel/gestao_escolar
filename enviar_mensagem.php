<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $remetente_id = $_POST['remetente_id'];
    $destinatario_id = $_POST['destinatario_id'];
    $mensagem = $_POST['mensagem'];

    try {
     $pdo = new PDO(  "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "INSERT INTO mensagens (remetente_id, destinatario_id, conteudo, data_envio)
                VALUES (?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$remetente_id, $destinatario_id, $mensagem]);

        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        die("Erro: " . $e->getMessage());
    }
}
?>
