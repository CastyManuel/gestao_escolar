<?php 
require_once 'conexao.php';

// Totais
$totalPagamentos = $pdo->query("SELECT COUNT(*) FROM mensalidades WHERE status_pagamento = 'Pago'")->fetchColumn();
$totalAlunos = $pdo->query("SELECT COUNT(*) FROM alunos")->fetchColumn();
$totalInadimplentes = $pdo->query("SELECT COUNT(*) FROM mensalidades WHERE status_pagamento = ''")->fetchColumn();

// Alunos por mês
$alunosPorMes = $pdo->query("
    SELECT MONTH(inicio_curso) as mes, COUNT(*) as total
    FROM alunos
    GROUP BY mes
    ORDER BY mes
")->fetchAll(PDO::FETCH_ASSOC);

// Pagamentos por mês
$pagamentosPorMes = $pdo->query("
    SELECT MONTH(data_pagamento) as mes,
           SUM(CASE WHEN status_pagamento = 'Pago' THEN 1 ELSE 0 END) as pagos,
           COUNT(*) as total
    FROM mensalidades
    GROUP BY mes
    ORDER BY mes
")->fetchAll(PDO::FETCH_ASSOC);

// Financeiro fictício por mês
$entradas = [1 => 5000, 2 => 6000, 3 => 7000, 4 => 7500, 5 => 6800];
$saidas = [1 => 3000, 2 => 3200, 3 => 3500, 4 => 3300, 5 => 3600];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Analytics</title>
  <link rel="stylesheet" href="css/analytics.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

  <section class="analytics-section">
    <h2>Estatísticas do Sistema</h2>

    <div class="cards-container">
      <div class="stat-card green">
        <h3>Total de Pagamentos</h3>
        <p><?= $totalPagamentos ?></p>
      </div>
      <div class="stat-card blue">
        <h3>Alunos Ativos</h3>
        <p><?= $totalAlunos ?></p>
      </div>
      <div class="stat-card red">
        <h3>Inadimplentes</h3>
        <p><?= $totalInadimplentes ?></p>
      </div>
    </div>

    <div class="charts-wrapper">
      <div class="chart-duo">
        <canvas id="alunosChart"></canvas>
        <canvas id="pagamentosChart"></canvas>
      </div>
      <div class="chart-full">
        <canvas id="financeiroChart"></canvas>
      </div>
    </div>
  </section>

<script>
const alunosData = <?= json_encode($alunosPorMes) ?>;
const pagamentosData = <?= json_encode($pagamentosPorMes) ?>;
const entradasData = <?= json_encode(array_values($entradas)) ?>;
const saidasData = <?= json_encode(array_values($saidas)) ?>;
const mesesLabels = <?= json_encode(['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']) ?>;

// Alunos por Mês
new Chart(document.getElementById('alunosChart'), {
  type: 'bar',
  data: {
    labels: alunosData.map(d => 'M' + d.mes),
    datasets: [{
      label: 'Alunos',
      data: alunosData.map(d => d.total),
      backgroundColor: '#3c91e6'
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false }},
    scales: {
      y: { beginAtZero: true, title: { display: true, text: 'Qtd Alunos' } },
      x: { title: { display: true, text: 'Mês' } }
    }
  }
});

// Pagamentos por mês em %
new Chart(document.getElementById('pagamentosChart'), {
  type: 'bar',
  data: {
    labels: pagamentosData.map(d => 'M' + d.mes),
    datasets: [{
      label: '% Pagamentos',
      data: pagamentosData.map(d => Math.round((d.pagos / d.total) * 100)),
      backgroundColor: '#28a745'
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false }},
    scales: {
      y: { beginAtZero: true, max: 100, title: { display: true, text: '%' } },
      x: { title: { display: true, text: 'Mês' } }
    }
  }
});

// Financeiro - Linhas de Entradas e Saídas
new Chart(document.getElementById('financeiroChart'), {
  type: 'line',
  data: {
    labels: Object.keys(entradasData).map(i => mesesLabels[i-1]),
    datasets: [
      {
        label: 'Entradas (MZN)',
        data: entradasData,
        borderColor: '#3c91e6',
        backgroundColor: 'rgba(60,145,230,0.1)',
        fill: true,
        tension: 0.4
      },
      {
        label: 'Saídas (MZN)',
        data: saidasData,
        borderColor: '#fd7238',
        backgroundColor: 'rgba(253,114,56,0.1)',
        fill: true,
        tension: 0.4
      }
    ]
  },
  options: {
    responsive: true,
    scales: {
      y: { beginAtZero: true, title: { display: true, text: 'Meticais' } },
      x: { title: { display: true, text: 'Mês' } }
    }
  }
});
</script>
</body>
</html>
