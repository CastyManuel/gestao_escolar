<?php

 $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dia'])) {
    $dia = $_POST['dia'];

    $stmt = $pdo->prepare("SELECT * FROM relatorios WHERE data_relatorio = ?");
    $stmt->execute([$dia]);
    $relatorio = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Detalhes do Relatório</title>
  <style>
 
    .container {
      max-width: 700px;
      margin: auto;
      background: white;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h2 {
      text-align: center;
      color: #007bff;
      margin-bottom: 20px;
    }
    .linha {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      border-bottom: 1px solid #eee;
    }
    .linha:last-child {
      border: none;
    }
    .label {
      font-weight: bold;
      color: #333;
    }
    .voltar-btn {
      display: block;
      margin: 30px auto 0;
      padding: 10px 20px;
      background: #007bff;
      color: white;
      text-align: center;
      border: none;
      border-radius: 5px;
      text-decoration: none;
    }
    .voltar-btn:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>📄 Relatório de <?= htmlspecialchars($dia) ?></h2>

    <?php if ($relatorio): ?>
      <div class="linha"><span class="label">Extensão:</span> <span><?= htmlspecialchars($relatorio['nome_extensao']) ?></span></div>
      <div class="linha"><span class="label">Secretaria:</span> <span><?= htmlspecialchars($relatorio['nome_secretaria']) ?></span></div>
      <div class="linha"><span class="label">Total de Entradas:</span> <span><?= number_format($relatorio['total_entradas'], 2, ',', '.') ?> MZN</span></div>
      <div class="linha"><span class="label">Total de Despesas:</span> <span><?= number_format($relatorio['total_despesas'], 2, ',', '.') ?> MZN</span></div>
      <div class="linha"><span class="label">Total na Plataforma:</span> <span><?= number_format($relatorio['total_plataforma'], 2, ',', '.') ?> MZN</span></div>
      <div class="linha"><span class="label">Mensalidades:</span> <span><?= number_format($relatorio['total_mensalidades'], 2, ',', '.') ?> MZN</span></div>
      <div class="linha"><span class="label">Inscrições:</span> <span><?= number_format($relatorio['total_inscricoes'], 2, ',', '.') ?> MZN (<?= $relatorio['quantidade_inscricoes'] ?>)</span></div>
      <div class="linha"><span class="label">Diversos:</span> <span><?= number_format($relatorio['total_diversos'], 2, ',', '.') ?> MZN (<?= $relatorio['quantidade_diversos'] ?>)</span></div>
    <?php else: ?>
      <p style="color: red; text-align: center;">⚠️ Nenhum relatório encontrado para este dia.</p>
    <?php endif; ?>

   <a class="voltar-btn" href="javascript:history.back()">← Voltar</a>

  </div>

</body>
</html>
