<?php
 $pdo = new PDO(
        "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$sql = "
SELECT 
  a.id, 
  a.nome, 
  a.data_inicio, 
  a.curso_id,
  a.turma_id,
  c.nome AS curso, 
  c.duracao,
  DATE_ADD(a.data_inicio, INTERVAL CAST(SUBSTRING_INDEX(c.duracao, ' ', 1) AS UNSIGNED) MONTH) AS data_fim
FROM alunos a
JOIN pauta p ON a.id = p.aluno_id
JOIN cursos c ON c.id = a.curso_id
WHERE p.resultado_final = 'Aprovado'
  AND a.pagamento_confirmado = 1

";

$stmt = $pdo->query($sql);
$alunos = $stmt->fetchAll();
?>



<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Alunos com Certificado Liberado</title>
  <style>
  

    h1 {
      color: #2c3e50;
    }

    .aluno {
      background: white;
      padding: 10px 20px;
      margin-bottom: 10px;
      border-left: 5px solid #3498db;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .aluno a {
      text-decoration: none;
      color: #2980b9;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <h1>Alunos com Certificado Liberado</h1>

  <?php foreach($alunos as $aluno): ?>
    <div class="aluno">
      <?= htmlspecialchars($aluno['nome']) ?> - <?= htmlspecialchars($aluno['curso']) ?>
      <br>
      <a href="certificado.php?id=<?= $aluno['id'] ?>" target="_blank">🔗 Gerar Certificado</a>
    </div>
  <?php endforeach; ?>


  <?php
if (empty($alunos)) {
  echo "<p><strong>Nenhum aluno elegível foi encontrado.</strong></p>";
} else {
  echo "<p><strong>Total encontrados:</strong> " . count($alunos) . "</p>";
}
?>

</body>
</html>
