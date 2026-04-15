<?php
 $pdo = new PDO(
     "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    );

if (isset($_POST['id'])) {
  $stmt = $pdo->prepare("DELETE FROM mensagens WHERE id = ?");
  $stmt->execute([$_POST['id']]);
}

header("Location: mensagens.php");
exit;
?>


