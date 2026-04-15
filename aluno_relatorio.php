<?php 
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Conexão com o banco de dados
 $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$hoje = new DateTime();

// Obter número de alunos que entraram nos últimos 7 dias
$dataLimiteEntrada = (new DateTime())->modify('-7 days')->format('Y-m-d');
$stmtNovos = $pdo->prepare("SELECT COUNT(*) AS total FROM alunos WHERE data_inicio >= ?");
$stmtNovos->execute([$dataLimiteEntrada]);
$novosAlunos = $stmtNovos->fetch(PDO::FETCH_ASSOC)['total'];

// ** NOVA CONSULTA PARA TOTAL ALUNOS E PAGANTES POR EXTENSÃO **
$sqlExtensoes = "
    SELECT 
        codigo_extensao, 
        COUNT(*) AS total_alunos,
        SUM(CASE WHEN EXISTS (
            SELECT 1 FROM mensalidades m 
            WHERE m.aluno_id = a.id AND m.status_pagamento = 'Pago'
        ) THEN 1 ELSE 0 END) AS total_pagos
    FROM alunos a
    GROUP BY codigo_extensao
";

$stmtExt = $pdo->query($sqlExtensoes);
$extensoes = $stmtExt->fetchAll(PDO::FETCH_ASSOC);





// seu código continua aqui...


// Construir o HTML

$html = '
<style>
    body { font-family: DejaVu Sans, sans-serif; }
    h1 { text-align: center; color: #333; }
    p { text-align: center; font-size: 16px; margin: 0; padding: 0; }

    /* Estilo para as divs das extensões */
    .extensao-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        margin: 20px 0;
    }
    .extensao-box {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        border-radius: 12px;
        padding: 20px;
        width: 220px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .extensao-info {
        flex: 1;
    }
    .extensao-info h2 {
        margin: 0 0 10px 0;
        font-size: 22px;
        font-weight: 700;
    }
    .extensao-info p {
        margin: 5px 0;
        font-size: 16px;
    }

    .extensao-box {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: white;
    border-radius: 12px;
    padding: 15px;
    width: 280px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

.extensao-box {
    flex-direction: row; /* ou column, se quiser vertical */
    justify-content: space-between;
}


    /* Tabela */
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #aaa; padding: 8px; text-align: center; }
    th { background-color: #f4f4f4; }
    .red { color: red; }
    .bloqueado { border: 2px solid red; background-color: #ffe6e6; }
</style>

<h2>Relatório de Alunos com Mensalidades em Atraso</h2>
<p><strong>Alunos inscritos nos últimos 7 dias:</strong> ' . $novosAlunos . '</p>

<div class="extensao-container">';



$html .= '</div>';

// O resto do seu código permanece igual (mostrar tabela, etc)...

// Buscar detalhes dos alunos que entraram nos últimos 7 dias
$stmtDetalhes = $pdo->prepare("SELECT nome, codigo_extensao, data_inicio FROM alunos WHERE data_inicio >= ? ORDER BY data_inicio DESC");
$stmtDetalhes->execute([$dataLimiteEntrada]);
$novosDetalhes = $stmtDetalhes->fetchAll(PDO::FETCH_ASSOC);

if (!empty($novosDetalhes)) {
    $html .= '
    <h3>Detalhes dos Alunos Inscritos Recentemente</h3>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Extensão</th>
                <th>Data de Inscrição</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($novosDetalhes as $alunoNovo) {
        $html .= '<tr>
            <td>' . htmlspecialchars($alunoNovo['nome']) . '</td>
            <td>' . htmlspecialchars($alunoNovo['codigo_extensao']) . '</td>
            <td>' . (new DateTime($alunoNovo['data_inicio']))->format('d/m/Y') . '</td>
        </tr>';
    }

    $html .= '</tbody></table>';
}

// Tabela de mensalidades
$html .= '
<h3 style="color:red;">Alunos com Mensalidade atrasado</h3>
<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Extensão</th>
            <th>Meses em Dívida</th>
            <th>Total Multas (MZN)</th>
            <th>Total a Pagar (MZN)</th>
        </tr>
    </thead>
    <tbody>';

$stmt = $pdo->query("SELECT a.*, c.nome AS curso_nome, c.duracao, c.preco 
                     FROM alunos a 
                     JOIN cursos c ON a.curso_id = c.id");

while ($aluno = $stmt->fetch(PDO::FETCH_ASSOC)) {
    if (!$aluno['data_inicio']) continue;

    $inicioCurso = new DateTime($aluno['data_inicio']);
    $mensalidades = [];
    $bloqueado = false;

    for ($mes = 1; $mes <= $aluno['duracao']; $mes++) {
        $stmtMens = $pdo->prepare("SELECT * FROM mensalidades WHERE aluno_id = ? AND mes_referencia = ?");
        $stmtMens->execute([$aluno['id'], $mes]);
        $mensalidade = $stmtMens->fetch(PDO::FETCH_ASSOC);

        if (!$mensalidade || $mensalidade['status_pagamento'] !== 'Pago') {
            $inicioMes = clone $inicioCurso;
            $inicioMes->modify('+' . ($mes - 1) . ' months');
            $dataLimite = clone $inicioMes;
            $dataLimite->modify('+30 days');

            if ($hoje > $dataLimite) {
                $diasAtraso = $dataLimite->diff($hoje)->days;
                $semanas = floor($diasAtraso / 7);

                if ($semanas >= 3) {
                    $percentual = 100;
                    $bloqueado = true;
                } elseif ($semanas == 2) {
                    $percentual = 50;
                } elseif ($semanas == 1) {
                    $percentual = 20;
                } else {
                    $percentual = 0;
                }

                $multa = $aluno['preco'] * $percentual / 100;
                $total = $aluno['preco'] + $multa;

                $mensalidades[] = [
                    'mes' => $mes,
                    'multa' => $multa,
                    'total' => $total
                ];
            }
        }
    }

    if (!empty($mensalidades)) {
        $totalMultas = array_sum(array_column($mensalidades, 'multa'));
        $totalPagar = array_sum(array_column($mensalidades, 'total'));

        $linhaClass = $bloqueado ? ' class="bloqueado"' : '';

        $html .= '<tr' . $linhaClass . '>
            <td>' . htmlspecialchars($aluno['nome']) . '</td>
            <td>' . htmlspecialchars($aluno['codigo_extensao']) . '</td>
            <td>' . count($mensalidades) . '</td>
            <td class="red">' . number_format($totalMultas, 2, ',', '.') . '</td>
            <td class="red">' . number_format($totalPagar, 2, ',', '.') . '</td>
        </tr>';
    }
}

$html .= '</tbody></table>';

// Geração do PDF
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("relatorio_mensalidades_atrasadas.pdf", ["Attachment" => true]);
exit;
?>
