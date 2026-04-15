<?php
include 'conexao.php';

$id_extensao = $_GET['id_extensao'];

$todos_cursos = $pdo->query("SELECT * FROM cursos")->fetchAll(PDO::FETCH_ASSOC);
$cursos_da_extensao = $pdo->query("SELECT curso_id FROM curso_extensao WHERE extensao_id = $id_extensao")->fetchAll(PDO::FETCH_COLUMN);

$resultado = [];
foreach ($todos_cursos as $curso) {
  $curso['atribuido'] = in_array($curso['id'], $cursos_da_extensao);
  $resultado[] = $curso;
}

echo json_encode(['cursos' => $resultado]);
