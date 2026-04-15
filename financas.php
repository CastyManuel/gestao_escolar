<?php
 $pdo = new PDO(
       "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Arrays para armazenar valores por mês
$meses = [
    'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
    'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
];
$entradasPorMes = [];
$saidasPorMes = [];
$receitaPorMes = [];

// Preencher os arrays
for ($mes = 1; $mes <= 12; $mes++) {
    // Entradas
    $entradas_despesas = $pdo->prepare("SELECT SUM(valor) FROM despesas WHERE tipo_despesa = 'entrada' AND MONTH(data_saida) = ? AND YEAR(data_saida) = YEAR(CURDATE())");
    $entradas_despesas->execute([$mes]);
    $valor1 = $entradas_despesas->fetchColumn() ?: 0;

    $entradas_relatorio = $pdo->prepare("SELECT SUM(total_entradas) FROM relatorios WHERE MONTH(data_relatorio) = ? AND YEAR(data_relatorio) = YEAR(CURDATE())");
    $entradas_relatorio->execute([$mes]);
    $valor2 = $entradas_relatorio->fetchColumn() ?: 0;

    // Pagamentos
    $pagamentos = $pdo->prepare("SELECT tipo FROM pagamentos WHERE MONTH(data_pagamento) = ? AND YEAR(data_pagamento) = YEAR(CURDATE())");
    $pagamentos->execute([$mes]);
    $valor3 = 0;
    foreach ($pagamentos->fetchAll(PDO::FETCH_COLUMN) as $tipo) {
        if ($tipo === 'inscricao') $valor3 += 500;
        elseif ($tipo === 'camiseta') $valor3 += 700;
    }

    // Mensalidades
    $mensalidades = $pdo->prepare("SELECT SUM(valor) FROM mensalidades WHERE MONTH(data_pagamento) = ? AND YEAR(data_pagamento) = YEAR(CURDATE())");
    $mensalidades->execute([$mes]);
    $valor4 = $mensalidades->fetchColumn() ?: 0;

    $entradasTotais = $valor1 + $valor2 + $valor3 + $valor4;

    // Saídas
    $saidas_despesas = $pdo->prepare("SELECT SUM(valor) FROM despesas WHERE tipo_despesa = 'saida' AND MONTH(data_saida) = ? AND YEAR(data_saida) = YEAR(CURDATE())");
    $saidas_despesas->execute([$mes]);
    $valor5 = $saidas_despesas->fetchColumn() ?: 0;

    $saidas_relatorio = $pdo->prepare("SELECT SUM(total_despesas) FROM relatorios WHERE MONTH(data_relatorio) = ? AND YEAR(data_relatorio) = YEAR(CURDATE())");
    $saidas_relatorio->execute([$mes]);
    $valor6 = $saidas_relatorio->fetchColumn() ?: 0;

    $saidasTotais = $valor5 + $valor6;

    // Receita
    $receita = $entradasTotais - $saidasTotais;

    // Armazenar nos arrays
    $entradasPorMes[] = round($entradasTotais, 2);
    $saidasPorMes[] = round($saidasTotais, 2);
    $receitaPorMes[] = round($receita, 2);
}

// === BLOCO ADICIONAL INTEGRADO SEM ALTERAR O ORIGINAL === //

// Total de alunos
$stmtTotal = $pdo->query("SELECT COUNT(*) FROM alunos");
$totalAlunos = $stmtTotal->fetchColumn();

// Quantos já pagaram este mês
$stmtPagos = $pdo->query("
    SELECT COUNT(DISTINCT aluno_id) 
    FROM mensalidades 
    WHERE MONTH(data_pagamento) = MONTH(CURDATE()) 
      AND YEAR(data_pagamento) = YEAR(CURDATE())
");
$pagos = $stmtPagos->fetchColumn();

// Cálculo da percentagem
$percentagem = ($totalAlunos > 0) ? round(($pagos / $totalAlunos) * 100) : 0;

// Cálculo do offset (circunferência do círculo: 2πr ≈ 314 para r=50)
$circunferencia = 2 * pi() * 50;
$offset = $circunferencia * (1 - ($percentagem / 100));

// Entradas gerais
$entradas_despesas_total = $pdo->query("SELECT SUM(valor) FROM despesas WHERE tipo_despesa = 'entrada'")->fetchColumn() ?: 0;
$entradas_relatorio_total = $pdo->query("SELECT SUM(total_entradas) FROM relatorios")->fetchColumn() ?: 0;
$entradas = $entradas_despesas_total + $entradas_relatorio_total;

// Saídas gerais
$saidas_despesas_total = $pdo->query("SELECT SUM(valor) FROM despesas WHERE tipo_despesa = 'saida'")->fetchColumn() ?: 0;
$saidas_relatorio_total = $pdo->query("SELECT SUM(total_despesas) FROM relatorios")->fetchColumn() ?: 0;
$saidas = $saidas_despesas_total + $saidas_relatorio_total;

// Saldo total
$saldo_total = $entradas - $saidas;

// Total de transações (apenas da tabela despesas)
$total_transacoes = $pdo->query("SELECT COUNT(*) FROM despesas")->fetchColumn();


$stmtInscricao = $pdo->query("
    SELECT COUNT(DISTINCT aluno_id)
    FROM pagamentos
    WHERE tipo = 'inscricao'
");
$pagaramInscricao = $stmtInscricao->fetchColumn();
$percentagemInscricao = ($totalAlunos > 0) ? round(($pagaramInscricao / $totalAlunos) * 100) : 0;
$offsetInscricao = $circunferencia * (1 - ($percentagemInscricao / 100));

// Camiseta
$stmtCamiseta = $pdo->query("
    SELECT COUNT(DISTINCT aluno_id)
    FROM pagamentos
    WHERE tipo = 'camiseta'
");
$pagaramCamiseta = $stmtCamiseta->fetchColumn();
$percentagemCamiseta = ($totalAlunos > 0) ? round(($pagaramCamiseta / $totalAlunos) * 100) : 0;
$offsetCamiseta = $circunferencia * (1 - ($percentagemCamiseta / 100));


?>

<style>
    :root {
  --poppins: "Poppins", sans-serif;
  --lato: "Poppins", sans-serif;

  --light: #f9f9f9;
  --blue: #0c2b48;
  --light-blue: #cfe8ff;
  --grey: #eee;
  --dark-grey: #aaaaaa;
  --dark: #342e37;
  --red: #db504a;
  --yellow: #ffce26;
  --light-yellow: #fff2c6;
  --orange: #f86008;
  --light-orange: #ffe0d3;
  --card: #f9f9f9;
}

body.dark {
  --light: #0c0c1e;
  --grey: #060714;
  --dark: #fbfbfb;
  --blue: #f86008;
  --orange: #0c2b48;
  --card: #0c2b48;
}




.main-content {
  flex: 1;
  padding: 30px;
}

.card-section {
  display: flex;
  gap: 20px;
  margin-bottom: 40px;
}

.card-summary {
  flex: 1;
  background: var(--card);
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
  transition: transform 0.3s ease;
}

.card-summary:hover {
  transform: translateY(-5px);
}

.card-summary h4 {
  font-family: var(--lato);
  margin-bottom: 10px;
}

.charts {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
}

.chart-container {
  flex: 1 1 300px;
  background: var(--card);
  padding: 20px;
  border-radius: 15px;
}


.grafico_circulo{
      display: flex;
    justify-content: space-between; /* Espaço entre os círculos */
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    width: 100%;
    max-width: 100%;
}
.chart {
    flex: 1; /* Cada SVG ocupa o mesmo espaço */
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .chart svg {
    width: 100%;
    max-width: 120px; /* Controla o tamanho máximo */
    height: auto;
  }

  .chart h4 {
    text-align: center;
    margin: 0.5rem 0;
  }




.financeForm{
  
}
#financeForm {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    justify-content: space-between;
     margin-top: -40px;
    padding: 10px;
}

#financeForm > div {
    flex: 1;
    min-width: 180px;
}

#financeForm input,
#financeForm select,
#financeForm button {
    width: 100%;
     height: 40px;
   padding: 10px;
   border-radius: 10px;
    border: none;
    outline: none;
}

#financeForm button{
   background-color:green;
   color: white;
}

</style>


  <div class="main-content">
  <section class="card-section">
<div class="card-summary" style="font-weight: bold; border-left: 5px solid green;">
  <h4>
    <i class="fas fa-arrow-down" style="color: green; margin-right: 8px;"></i> Entradas Total
  </h4>
  <p style="color: green;">+<?= number_format($entradas, 2) ?></p>
</div>

<div class="card-summary" style="font-weight: bold; border-left: 5px solid red;">
  <h4>
    <i class="fas fa-arrow-up" style="color: red; margin-right: 8px;"></i> Total Saídas
  </h4>
  <p style="color: red;">-<?= number_format($saidas, 2) ?></p>
</div>

<div class="card-summary" style="font-weight: bold; border-left: 5px solid blue;">
  <h4>
    <i class="fas fa-exchange-alt" style="color: blue; margin-right: 8px;"></i> Transações
  </h4>
  <p><?= $total_transacoes ?></p>
</div>

<div class="card-summary" style="font-weight: bold; border-left: 5px solid green;">
  <h4>
    <i class="fas fa-wallet" style="color: <?= $saldo_total >= 0 ? 'green' : 'red' ?>; margin-right: 8px;"></i> Saldo Total
  </h4>
  <p style="color: <?= $saldo_total >= 0 ? 'green' : 'red' ?>;">
    <?= ($saldo_total >= 0 ? '+' : '-') . number_format(abs($saldo_total), 2) ?>
  </p>
</div>
  </section>
</div>
    <!-- Formulário -->
   

     
    <form id="financeForm" class="row g-3 mb-4">
        <div class="col-md-5">
            <input type="text" name="descricao" class="form-control" placeholder="Descrição" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="valor" class="form-control" step="0.01" placeholder="Valor" required>
        </div>
        <div class="col-md-2">
            <select name="tipo" class="form-control" required>
                <option value="entrada">Entrada</option>
                <option value="saida">Saída</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Adicionar</button>
        </div>
    </form>

      </section>

      <section class="charts">

 
<div class="chart-container">
   <h4>Percentagem de Pagamentos</h4>
   <div class="grafico_circulo">
  <div class="chart">
  <svg viewBox="0 0 120 120">
    <circle cx="60" cy="60" r="50" stroke="#e6e6e6" stroke-width="10" fill="none"/>
    <circle cx="60" cy="60" r="50" stroke="#4caf50"
      stroke-width="10" fill="none" stroke-linecap="round"
      stroke-dasharray="314" stroke-dashoffset="<?= $offset ?>"
      transform="rotate(-90 60 60)"/>
    <text x="60" y="65" text-anchor="middle" font-size="20" fill="#333"><?= $percentagem ?>%</text>
  </svg>
  <h4>Mensalidades</h4>
</div>

  <div class="chart">
  <svg viewBox="0 0 120 120">
    <circle cx="60" cy="60" r="50" stroke="#e6e6e6" stroke-width="10" fill="none"/>
    <circle cx="60" cy="60" r="50" stroke="#2196f3"
      stroke-width="10" fill="none" stroke-linecap="round"
      stroke-dasharray="314" stroke-dashoffset="<?= $offsetInscricao ?>"
      transform="rotate(-90 60 60)"/>
    <text x="60" y="65" text-anchor="middle" font-size="20" fill="#333"><?= $percentagemInscricao ?>%</text>
  </svg>
  <h4>Inscrições</h4>
</div>

<div class="chart">
  <svg viewBox="0 0 120 120">
    <circle cx="60" cy="60" r="50" stroke="#e6e6e6" stroke-width="10" fill="none"/>
    <circle cx="60" cy="60" r="50" stroke="#ff9800"
      stroke-width="10" fill="none" stroke-linecap="round"
      stroke-dasharray="314" stroke-dashoffset="<?= $offsetCamiseta ?>"
      transform="rotate(-90 60 60)"/>
    <text x="60" y="65" text-anchor="middle" font-size="20" fill="#333"><?= $percentagemCamiseta ?>%</text>
  </svg>
  <h4>Camisetas</h4>
</div>

  </div>
</div>
<div id="balance-data"
     data-meses='<?= json_encode($meses) ?>'
     data-entradas='<?= json_encode($entradasPorMes) ?>'
     data-saidas='<?= json_encode($saidasPorMes) ?>'
     data-receita='<?= json_encode($receitaPorMes) ?>'></div>

<div class="chart-container">
  <h4>Balanço Mensal</h4>
  <canvas id="balanceChart"></canvas>
</div>
     
     <div class="chart-container">
    <h4>Totas despesas e entradas</h4>

    <?php
    $stmt = $pdo->prepare("
        SELECT *, MONTH(data_saida) AS mes, YEAR(data_saida) AS ano
        FROM despesas 
        WHERE codigo_extensao = 'admin' 
        ORDER BY data_saida DESC
    ");
    $stmt->execute();
    $despesas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $agrupadoPorMes = [];

    foreach ($despesas as $despesa) {
        $mesAno = date('F Y', strtotime($despesa['data_saida'])); // exemplo: April 2025
        $agrupadoPorMes[$mesAno][] = $despesa;
    }

    foreach ($agrupadoPorMes as $mes => $transacoes) {
        echo "<h5 style='margin-top: 30px;'>$mes</h5>";
        echo "<table style='width: 100%; border-collapse: collapse;'>";
        echo "<thead>
                <tr style='background-color: #f2f2f2; text-align: left;'>
                    <th style='padding: 8px;'>Data</th>
                    <th style='padding: 8px;'>Descrição</th>
                    <th style='padding: 8px;'>Valor</th>
                    <th style='padding: 8px;'>Tipo</th>
                </tr>
              </thead>";
        echo "<tbody>";

        foreach ($transacoes as $item) {
            $valor = number_format($item['valor'], 2, ',', '.');
            $tipo = $item['tipo_despesa'];
            $data = date('d/m/Y', strtotime($item['data_saida']));
            $descricao = htmlspecialchars($item['descricao']);

            if ($tipo === 'entrada') {
                $icone = "<i class='fas fa-arrow-down' style='color: green;'></i>";
                $tipo_texto = "<span style='color: green;'>Entrada</span>";
            } else {
                $icone = "<i class='fas fa-arrow-up' style='color: red;'></i>";
                $tipo_texto = "<span style='color: red;'>Saída</span>";
            }

            echo "<tr>
                  <td style='padding: 8px;'>$data</td>
                    <td style='padding: 8px;'>$descricao</td>
                    <td style='padding: 8px;'>$valor MZN</td>
                    
                      <td style='padding: 8px;'>$icone $tipo_texto</td>
                  </tr>";
        }

        echo "</tbody></table>";
    }
    ?>

    <!-- Botão para Ver Todas as Despesas -->
    <div style="margin-top: 30px;">
        <form method="get" action="todas_despesas.php">
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Ver todas as despesas
            </button>
        </form>
    </div>
</div>

      </section>
 </div>
  </div>

 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



</body>
</html>
