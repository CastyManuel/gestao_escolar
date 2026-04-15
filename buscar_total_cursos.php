<?php
include 'conexao.php';

$codigo = $_GET['codigo'] ?? '';

if (!$codigo) {
  exit("Código inválido");
}

// IDs dos cursos já atribuídos
$ids = $pdo->prepare("SELECT curso_id FROM extensao_cursos WHERE codigo_extensao = ?");
$ids->execute([$codigo]);
$atribuido = $ids->fetchAll(PDO::FETCH_COLUMN);

// Busca cursos NÃO atribuídos
if (count($atribuido)) {
  $placeholders = implode(',', array_fill(0, count($atribuido), '?'));
  $sql = "SELECT * FROM cursos WHERE id NOT IN ($placeholders)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($atribuido);
} else {
  $stmt = $pdo->query("SELECT * FROM cursos");
}

$cursos_disponiveis = $stmt->fetchAll();

foreach ($cursos_disponiveis as $curso) {
  echo "<label><input type='checkbox' name='cursos[]' value='{$curso['id']}'> {$curso['nome']}</label><br>";
}
