<?php
include 'conexao.php';

$extensao_id = $_GET['extensao_id'] ?? 0;

$sql = "
  SELECT * FROM cursos WHERE id NOT IN (
    SELECT codigo_curso FROM extensao_cursos WHERE codigo_extensao = ?
  )
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$extensao_id]);
$cursos = $stmt->fetchAll();

foreach ($cursos as $curso) {
  $id = $curso['id'];
  $nome = $curso['nome'];
  $codigo = $curso['codigo'];

  echo "
    <label class='curso-checkbox'>
      <input type='checkbox' name='cursos[]' value='{$id}'>
      <span>{$nome} ({$codigo})</span>
    </label>
  ";
}
?>