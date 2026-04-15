<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo_extensao'])) {
  $codigo_extensao = $_POST['codigo_extensao'];
  $cursos = $_POST['cursos'] ?? [];

  $pdo->prepare("DELETE FROM extensao_cursos WHERE codigo_extensao = ?")->execute([$codigo_extensao]);

  foreach ($cursos as $curso_id) {
    $pdo->prepare("INSERT INTO extensao_cursos (codigo_extensao, codigo_curso) VALUES (?, ?)")->execute([$codigo_extensao, $curso_id]);
  }

  header('Location: extencao.php?sucesso=1');
  exit;
}
?>
