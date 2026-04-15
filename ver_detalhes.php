<?php
 $pdo = new PDO(
         "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$tipo = $_GET['tipo'];
$id = (int)$_GET['id'];

if ($tipo == 'prof') {
    $stmt = $pdo->prepare("SELECT * FROM professores WHERE id = ?");
} else {
    $stmt = $pdo->prepare("SELECT * FROM secretarias WHERE id = ?");
}

$stmt->execute([$id]);
$pessoa = $stmt->fetch(PDO::FETCH_ASSOC);

if ($pessoa):
?>
    <h2><?= $pessoa['nome'] ?></h2>
    <img src="<?= $pessoa['foto'] ?>" width="120" style="border-radius: 60px;">
    <p>Email: <?= $pessoa['email'] ?></p>
    <p>Morada: <?= $pessoa['morada'] ?></p>
    <p>Contacto: <?= $pessoa['contacto'] ?></p>
    <p>Data de Nascimento: <?= $pessoa['data_nasc'] ?></p>
<?php
endif;
?>
