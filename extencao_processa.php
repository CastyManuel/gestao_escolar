<?php
include 'conexao.php';





if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = $_POST['nome'] ?? '';
  $codigo = $_POST['codigo'] ?? '';
  $localizacao = $_POST['localizacao'] ?? '';
  $cursos = $_POST['cursos'] ?? [];

  try {
    $stmt = $pdo->prepare("INSERT INTO extencoes (nome, codigo_extencao, localizacao) VALUES (?, ?, ?)");
    $stmt->execute([$nome, $codigo, $localizacao]);
    $extencao_id = $pdo->lastInsertId();

    foreach ($cursos as $curso_id) {
        $pdo->prepare("INSERT INTO extensao_cursos (codigo_extensao, codigo_curso) VALUES (?, ?)")
            ->execute([$extencao_id, $curso_id]);
    }

    echo "sucesso";
  } catch (PDOException $e) {
    http_response_code(500);
    echo "Erro: " . $e->getMessage();
  }
}
?>
