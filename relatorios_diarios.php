<?php
// Conectar ao banco de dados
try {
 $pdo = new PDO(
        "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco: " . $e->getMessage());
}

// Data de hoje
$data_hoje = date('Y-m-d');

// Buscar relatório de hoje
$stmt_hoje = $pdo->prepare("
    SELECT data_relatorio, total_entradas, total_despesas, total_plataforma, nome_extensao, nome_secretaria
    FROM relatorios
    WHERE data_relatorio = :data_hoje
    ORDER BY data_relatorio DESC
");
$stmt_hoje->execute(['data_hoje' => $data_hoje]);
$relatorio_hoje = $stmt_hoje->fetch();

// Calcular depósito caixa de hoje, se existir
if ($relatorio_hoje) {
    $relatorio_hoje['deposito_caixa'] = $relatorio_hoje['total_entradas'] - $relatorio_hoje['total_despesas'];
}

// Buscar os últimos 10 relatórios anteriores a hoje
$stmt_anteriores = $pdo->prepare("
    SELECT data_relatorio, total_entradas, total_despesas, total_plataforma, nome_extensao, nome_secretaria
    FROM relatorios
    WHERE data_relatorio < :data_hoje
    ORDER BY data_relatorio DESC
    LIMIT 10
");
$stmt_anteriores->execute(['data_hoje' => $data_hoje]);
$relatorios_anteriores = $stmt_anteriores->fetchAll();

// Calcular depósito caixa para os relatórios anteriores
foreach ($relatorios_anteriores as &$rel) {
    $rel['deposito_caixa'] = $rel['total_entradas'] - $rel['total_despesas'];
}
unset($rel);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatórios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1, h2 {
            color: #007bff;
            text-align: center;
        }
        .relatorio-container {
            max-width: 1000px;
            margin: auto;
            margin-bottom: 40px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(210, 214, 218, 0.34);
            margin-top: 10px;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .entrada {
            color: green;
            font-weight: bold;
        }
        .saida {
            color: red;
            font-weight: bold;
        }
        .extensao {
            font-style: italic;
            color: #555;
        }
    </style>
</head>
<body>

<div class="relatorio-container">
    <h1>Relatório de Hoje</h1>
    <?php if ($relatorio_hoje): ?>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Entradas</th>
                    <th>Saídas</th>
                    <th>Total Plataforma</th>
                    <th>Depósito Caixa</th>
                    <th>Extensão</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= date('d/m/Y', strtotime($relatorio_hoje['data_relatorio'])) ?></td>
                    <td class="entrada">+<?= number_format($relatorio_hoje['total_entradas'], 2, ',', '.') ?> MZN</td>
                    <td class="saida">-<?= number_format($relatorio_hoje['total_despesas'], 2, ',', '.') ?> MZN</td>
                    <td><?= number_format($relatorio_hoje['total_plataforma'], 2, ',', '.') ?> MZN</td>
                    <td><strong><?= number_format($relatorio_hoje['deposito_caixa'], 2, ',', '.') ?> MZN</strong></td>
                    <td class="extensao"><?= htmlspecialchars($relatorio_hoje['nome_extensao']) ?></td>
                </tr>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;">Nenhum relatório cadastrado para hoje.</p>
    <?php endif; ?>
</div>

<div class="relatorio-container">
    <h2>Últimos Relatórios Anteriores</h2>
    <?php if (!empty($relatorios_anteriores)): ?>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Entradas</th>
                    <th>Saídas</th>
                    <th>Total Plataforma</th>
                    <th>Depósito Caixa</th>
                    <th>Extensão</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($relatorios_anteriores as $r): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($r['data_relatorio'])) ?></td>
                        <td class="entrada">+<?= number_format($r['total_entradas'], 2, ',', '.') ?> MZN</td>
                        <td class="saida">-<?= number_format($r['total_despesas'], 2, ',', '.') ?> MZN</td>
                        <td><?= number_format($r['total_plataforma'], 2, ',', '.') ?> MZN</td>
                        <td><strong><?= number_format($r['deposito_caixa'], 2, ',', '.') ?> MZN</strong></td>
                        <td class="extensao"><?= htmlspecialchars($r['nome_extensao']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;">Nenhum relatório anterior encontrado.</p>
    <?php endif; ?>
</div>

</body>
</html>
