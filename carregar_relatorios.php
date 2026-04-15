<?php
 $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$tipo = $_GET['tipo'] ?? 'diario';

switch ($tipo) {
    case 'semanal':
        $groupBy = "YEAR(data_relatorio), WEEK(data_relatorio)";
        break;
    case 'mensal':
        $groupBy = "YEAR(data_relatorio), MONTH(data_relatorio)";
        break;
    case 'anual':
        $groupBy = "YEAR(data_relatorio)";
        break;
    default:
        $groupBy = "data_relatorio";
}

$sql = "
    SELECT MIN(data_relatorio) as data_relatorio, nome_extensao
    FROM relatoris
    WHERE tipo_relatorio = ?
    GROUP BY $groupBy, nome_extensao
    ORDER BY data_relatorio DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$tipo]);
$relatorios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if (empty($relatorios)): ?>
  <p style="text-align:center;">❌ Nenhum relatório encontrado.</p>
<?php else: ?>
  <?php foreach ($relatorios as $relatorio): ?>
    <div class="item-dia">
      <span><strong>📆 <?= htmlspecialchars($relatorio['data_relatorio']) ?></strong></span>
      <span class="label">Extensão: <span>🏫 <?= htmlspecialchars($relatorio['nome_extensao']) ?></span></span>

      <form method="post" action="detalhes_relatorio.php">
        <input type="hidden" name="dia" value="<?= htmlspecialchars($relatorio['data_relatorio']) ?>">
        <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipo) ?>">
        <button type="submit">🔍 Ver Detalhes</button>
      </form>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
