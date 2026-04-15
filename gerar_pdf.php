<?php
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$pdo = new PDO(
    "mysql:host=localhost;dbname=u411708895_mca_academy",
    "u411708895_mca_academy",
    "MCAAcademy010498",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$stmt = $pdo->prepare("
    SELECT d.*, e.nome 
    FROM despesas d 
    LEFT JOIN extencoes e ON d.codigo_extensao = e.codigo_extencao 
    ORDER BY d.data_saida DESC
");
$stmt->execute();
$despesas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Caminho absoluto da imagem de marca d'água
$marcaAgua = __DIR__ . '/marca_agua.png';  // coloque sua imagem na mesma pasta que este arquivo

$html = '
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; background-color: #f5f7fa; padding: 20px; }

    .watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        width: 300px;
        height: auto;
        opacity: 0.1;
        transform: translate(-50%, -50%) rotate(-30deg);
        z-index: -1000;
    }

    .header { text-align: center; margin-bottom: 20px; }
    .header h2 { margin: 0; font-size: 26px; color: #333; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; font-size: 12px; }
    th { background-color: #007bff; color: white; }
    tr:nth-child(even) { background-color: #f2f2f2; }
    .entrada { color: green; font-weight: bold; }
    .saida { color: red; font-weight: bold; }
</style>
</head>
<body>
    <!-- Marca d\'água usando caminho absoluto -->
    <img src="file://' . $marcaAgua . '" class="watermark" />

    <div class="header">
        <h2>MCA Academy - Histórico de Fluxo de Caixa</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Descrição</th>
                <th>Valor (MT)</th>
                <th>Data</th>
                <th>Extensão</th>
            </tr>
        </thead>
        <tbody>';

// Preenchendo a tabela
foreach ($despesas as $item) {
    $tipoClasse = $item['tipo_despesa'] === 'entrada' ? 'entrada' : 'saida';
    $tipoTexto = $item['tipo_despesa'] === 'entrada' ? 'Entrada' : 'Saída';
    $descricao = htmlspecialchars($item['descricao']);
    $valor = number_format($item['valor'], 2, ',', '.');
    $data = date('d/m/Y', strtotime($item['data_saida']));
    $nomeExtensao = strtolower($item['codigo_extensao']) === 'admin' ? 'Administrador' : $item['nome'];

    $html .= "
        <tr>
            <td class='{$tipoClasse}'>{$tipoTexto}</td>
            <td>{$descricao}</td>
            <td>{$valor}</td>
            <td>{$data}</td>
            <td>{$nomeExtensao}</td>
        </tr>";
}

$html .= '
        </tbody>
    </table>
</body>
</html>';

// Gerar o PDF
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('historico_despesas.pdf', ['Attachment' => 1]);
